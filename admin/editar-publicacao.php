
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/conexao.php';

function escapar($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// TOKEN DE SEGURANÇA
if (empty($_SESSION['csrf_editar_publicacao'])) {
    $_SESSION['csrf_editar_publicacao'] = bin2hex(random_bytes(32));
}

// VERIFICA O ID RECEBIDO
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: publicacoes.php');
    exit;
}

// BUSCA O ARTIGO
$stmt = $pdo->prepare("SELECT * FROM artigos WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$artigo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$artigo) {
    header('Location: publicacoes.php');
    exit;
}

$erro = '';
$sucesso = false;

// FUNÇÃO PARA GERAR SLUG
function gerarSlug($texto) {
    $texto = trim($texto);
    $texto = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);

    return trim($texto, '-');
}

// GERA UM SLUG ÚNICO, IGNORANDO O PRÓPRIO ARTIGO
function gerarSlugUnico($pdo, $titulo, $id) {
    $slugBase = gerarSlug($titulo);

    if ($slugBase === '') {
        $slugBase = 'artigo';
    }

    $slug = $slugBase;
    $contador = 1;

    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM artigos WHERE slug = :slug AND id != :id"
    );

    while (true) {
        $stmt->execute([
            'slug' => $slug,
            'id' => $id
        ]);

        if ((int) $stmt->fetchColumn() === 0) {
            return $slug;
        }

        $slug = $slugBase . '-' . $contador;
        $contador++;
    }
}

// REMOVE UMA IMAGEM ANTIGA SOMENTE SE ESTIVER NA PASTA DE UPLOADS
function removerImagemAntiga($caminho) {
    $pastaUploads = realpath(__DIR__ . '/../uploads/artigos');

    if (!$pastaUploads || !$caminho) {
        return;
    }

    $nomeArquivo = basename($caminho);
    $arquivo = $pastaUploads . DIRECTORY_SEPARATOR . $nomeArquivo;

    if (
        str_starts_with($caminho, 'uploads/artigos/') &&
        is_file($arquivo)
    ) {
        unlink($arquivo);
    }
}

// PROCESSA O FORMULÁRIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    $titulo = trim($_POST['titulo'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $conteudo = trim($_POST['conteudo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $status = $_POST['status'] ?? 'rascunho';

    $imagemNova = null;
    $destinoImagemNova = null;

    if (!hash_equals($_SESSION['csrf_editar_publicacao'], $token)) {
        $erro = 'Não foi possível validar o formulário. Atualize a página e tente novamente.';

    } elseif ($titulo === '' || $conteudo === '') {
        $erro = 'Preencha pelo menos o título e o conteúdo do artigo.';

    } elseif (mb_strlen($titulo) > 255) {
        $erro = 'O título deve ter no máximo 255 caracteres.';

    } elseif (mb_strlen($categoria) > 100) {
        $erro = 'A categoria deve ter no máximo 100 caracteres.';

    } elseif (mb_strlen($autor) > 150) {
        $erro = 'O nome do autor deve ter no máximo 150 caracteres.';

    } elseif (!in_array($status, ['rascunho', 'publicado'], true)) {
        $erro = 'Selecione um status válido.';

    } else {

        try {
            // MANTÉM A IMAGEM ATUAL SE NENHUMA NOVA FOR ENVIADA
            $imagemFinal = $artigo['imagem'];

            // VERIFICA SE FOI ENVIADA UMA NOVA IMAGEM
            if (
                isset($_FILES['imagem']) &&
                $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                if ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
                    throw new RuntimeException('Ocorreu um erro ao enviar a imagem.');
                }

                $arquivo = $_FILES['imagem'];

                if ($arquivo['size'] > 5 * 1024 * 1024) {
                    throw new RuntimeException('A imagem deve ter no máximo 5 MB.');
                }

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $tipoMime = $finfo->file($arquivo['tmp_name']);

                $tiposPermitidos = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if (
                    !isset($tiposPermitidos[$tipoMime]) ||
                    !getimagesize($arquivo['tmp_name'])
                ) {
                    throw new RuntimeException('Formato inválido. Envie JPG, PNG ou WEBP.');
                }

                $pastaUploads = __DIR__ . '/../uploads/artigos/';

                if (!is_dir($pastaUploads)) {
                    if (!mkdir($pastaUploads, 0755, true) && !is_dir($pastaUploads)) {
                        throw new RuntimeException('Não foi possível preparar a pasta de imagens.');
                    }
                }

                $nomeArquivo = bin2hex(random_bytes(16)) . '.' . $tiposPermitidos[$tipoMime];

                $destinoImagemNova = $pastaUploads . $nomeArquivo;

                if (!move_uploaded_file($arquivo['tmp_name'], $destinoImagemNova)) {
                    throw new RuntimeException('Não foi possível salvar a nova imagem.');
                }

                $imagemNova = 'uploads/artigos/' . $nomeArquivo;
                $imagemFinal = $imagemNova;
            }

            // GERA SLUG
            $slug = gerarSlugUnico($pdo, $titulo, $id);

            // PRESERVA A DATA ORIGINAL SE JÁ ESTAVA PUBLICADO
            if ($status === 'publicado') {
                $dataPublicacao = $artigo['data_publicacao'] ?: date('Y-m-d H:i:s');
            } else {
                $dataPublicacao = null;
            }

            // ATUALIZA O ARTIGO
            $sql = "UPDATE artigos SET
                        titulo = :titulo,
                        slug = :slug,
                        descricao = :descricao,
                        conteudo = :conteudo,
                        imagem = :imagem,
                        categoria = :categoria,
                        autor = :autor,
                        data_publicacao = :data_publicacao,
                        status = :status
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'titulo' => $titulo,
                'slug' => $slug,
                'descricao' => $descricao !== '' ? $descricao : null,
                'conteudo' => $conteudo,
                'imagem' => $imagemFinal,
                'categoria' => $categoria !== '' ? $categoria : null,
                'autor' => $autor !== '' ? $autor : null,
                'data_publicacao' => $dataPublicacao,
                'status' => $status,
                'id' => $id
            ]);

            // APAGA A IMAGEM ANTIGA SOMENTE DEPOIS DE SALVAR A NOVA
            if ($imagemNova !== null && $artigo['imagem']) {
                removerImagemAntiga($artigo['imagem']);
            }

            // ATUALIZA OS DADOS MOSTRADOS NO FORMULÁRIO
            $stmt = $pdo->prepare("SELECT * FROM artigos WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $artigo = $stmt->fetch(PDO::FETCH_ASSOC);

            $sucesso = true;

        } catch (RuntimeException $e) {
            $erro = $e->getMessage();

            if ($destinoImagemNova && is_file($destinoImagemNova)) {
                unlink($destinoImagemNova);
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erro = 'Não foi possível atualizar o artigo. Tente novamente.';

            if ($destinoImagemNova && is_file($destinoImagemNova)) {
                unlink($destinoImagemNova);
            }
        }
    }
}

$nomeAdmin = $_SESSION['admin_nome'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar publicação | RedeBrazil</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="../style/admin.css">
</head>

<body>

<div class="admin-layout">

    <!-- MENU LATERAL -->
    <aside class="sidebar" id="sidebar">

        <a href="dashboard.php" class="sidebar-brand">
            <span class="brand-icon">
                <i class="fa-solid fa-layer-group"></i>
            </span>

            <span class="brand-text">
                <strong>REDEBRAZIL</strong>
                <small>PAINEL ADMINISTRATIVO</small>
            </span>
        </a>

        <div class="sidebar-section-label">MENU PRINCIPAL</div>

        <nav class="sidebar-nav">

            <a href="dashboard.php" class="sidebar-link">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="publicacoes.php" class="sidebar-link active">
                <i class="fa-regular fa-newspaper"></i>
                <span>Publicações</span>
            </a>

            <a href="nova-publicacao.php" class="sidebar-link">
                <i class="fa-solid fa-plus"></i>
                <span>Nova publicação</span>
            </a>

        </nav>

        <div class="sidebar-section-label">OUTRAS OPÇÕES</div>

        <nav class="sidebar-nav">

            <div class="sidebar-link disabled">
                <i class="fa-solid fa-folder"></i>
                <span>Categorias</span>
                <small>Em breve</small>
            </div>

            <div class="sidebar-link disabled">
                <i class="fa-regular fa-image"></i>
                <span>Mídia</span>
                <small>Em breve</small>
            </div>

            <div class="sidebar-link disabled">
                <i class="fa-solid fa-gear"></i>
                <span>Configurações</span>
                <small>Em breve</small>
            </div>

        </nav>

        <div class="sidebar-bottom">

            <div class="sidebar-admin">
                <div class="admin-avatar">
                    <?= strtoupper(substr($nomeAdmin, 0, 1)) ?>
                </div>

                <div class="admin-info">
                    <strong><?= escapar($nomeAdmin) ?></strong>
                    <small>Administrador</small>
                </div>
            </div>

            <a href="sair.php" class="sidebar-logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Sair do painel</span>
            </a>

        </div>

    </aside>


    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <header class="topbar">

            <button class="mobile-menu-button" id="mobileMenuButton" aria-label="Abrir menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="topbar-breadcrumb">
                <span>Painel</span>
                <i class="fa-solid fa-chevron-right"></i>
                <a href="publicacoes.php">Publicações</a>
                <i class="fa-solid fa-chevron-right"></i>
                <strong>Editar artigo</strong>
            </div>

            <div class="topbar-right">

                <div class="topbar-date">
                    <i class="fa-regular fa-calendar"></i>
                    <?= date('d/m/Y') ?>
                </div>

                <div class="topbar-user">
                    <div class="admin-avatar">
                        <?= strtoupper(substr($nomeAdmin, 0, 1)) ?>
                    </div>

                    <div>
                        <strong><?= escapar($nomeAdmin) ?></strong>
                        <small>Administrador</small>
                    </div>
                </div>

            </div>

        </header>


        <div class="dashboard-content">

            <section class="welcome-section">

                <div>
                    <span class="section-eyebrow">CONTEÚDO DO BLOG</span>

                    <h1>Editar publicação</h1>

                    <p>Atualize as informações do artigo selecionado.</p>
                </div>

                <a href="publicacoes.php" class="secondary-button">
                    <i class="fa-solid fa-arrow-left"></i>
                    Voltar às publicações
                </a>

            </section>


            <?php if ($sucesso): ?>
                <div class="admin-message sucesso">
                    <i class="fa-solid fa-circle-check"></i>
                    Alterações salvas com sucesso!
                </div>
            <?php endif; ?>

            <?php if ($erro): ?>
                <div class="admin-message erro">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= escapar($erro) ?>
                </div>
            <?php endif; ?>


            <form
                action="editar-publicacao.php?id=<?= (int) $id ?>"
                method="POST"
                enctype="multipart/form-data"
                class="publication-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= escapar($_SESSION['csrf_editar_publicacao']) ?>"
                >


                <!-- CONTEÚDO DO ARTIGO -->
                <div class="publication-main-column">

                    <section class="form-card">

                        <div class="form-card-heading">
                            <div class="form-heading-icon">
                                <i class="fa-regular fa-file-lines"></i>
                            </div>

                            <div>
                                <h2>Conteúdo do artigo</h2>
                                <p>Edite as informações principais da publicação.</p>
                            </div>
                        </div>


                        <div class="form-field">
                            <label for="titulo">Título do artigo <span>*</span></label>

                            <input
                                type="text"
                                id="titulo"
                                name="titulo"
                                maxlength="255"
                                value="<?= escapar($artigo['titulo']) ?>"
                                required
                            >
                        </div>


                        <div class="form-field">
                            <label for="categoria">Categoria</label>

                            <input
                                type="text"
                                id="categoria"
                                name="categoria"
                                maxlength="100"
                                value="<?= escapar($artigo['categoria']) ?>"
                            >
                        </div>


                        <div class="form-field">
                            <label for="descricao">Descrição / resumo</label>

                            <textarea
                                id="descricao"
                                name="descricao"
                                rows="3"
                                placeholder="Escreva um breve resumo..."
                            ><?= escapar($artigo['descricao']) ?></textarea>
                        </div>


                        <div class="form-field">
                            <label for="conteudo">Conteúdo completo <span>*</span></label>

                            <textarea
                                id="conteudo"
                                name="conteudo"
                                rows="16"
                                required
                            ><?= escapar($artigo['conteudo']) ?></textarea>
                        </div>

                    </section>

                </div>


                <!-- CONFIGURAÇÕES -->
                <div class="publication-side-column">

                    <section class="form-card">

                        <div class="form-card-heading">
                            <div class="form-heading-icon">
                                <i class="fa-solid fa-sliders"></i>
                            </div>

                            <div>
                                <h2>Publicação</h2>
                                <p>Configure o status e o autor.</p>
                            </div>
                        </div>


                        <div class="form-field">
                            <label for="status">Status da publicação</label>

                            <select id="status" name="status">

                                <option value="rascunho" <?= $artigo['status'] === 'rascunho' ? 'selected' : '' ?>>
                                    Salvar como rascunho
                                </option>

                                <option value="publicado" <?= $artigo['status'] === 'publicado' ? 'selected' : '' ?>>
                                    Publicado
                                </option>

                            </select>
                        </div>


                        <div class="form-field">
                            <label for="autor">Nome do autor</label>

                            <input
                                type="text"
                                id="autor"
                                name="autor"
                                maxlength="150"
                                value="<?= escapar($artigo['autor']) ?>"
                            >
                        </div>

                    </section>


                    <!-- IMAGEM -->
                    <section class="form-card">

                        <div class="form-card-heading">
                            <div class="form-heading-icon">
                                <i class="fa-regular fa-image"></i>
                            </div>

                            <div>
                                <h2>Imagem de capa</h2>
                                <p>Imagem atual do artigo.</p>
                            </div>
                        </div>


                        <div class="image-preview current-image-preview" id="imagePreview">

                            <?php if (!empty($artigo['imagem'])): ?>

                                <img
                                    src="../<?= escapar($artigo['imagem']) ?>"
                                    alt="Imagem atual do artigo"
                                    id="previewImage"
                                >

                            <?php else: ?>

                                <div class="no-image-preview" id="noImagePreview">
                                    <i class="fa-regular fa-image"></i>
                                    <span>Nenhuma imagem cadastrada</span>
                                </div>

                                <img
                                    src=""
                                    alt="Pré-visualização da nova imagem"
                                    id="previewImage"
                                    hidden
                                >

                            <?php endif; ?>

                        </div>


                        <label for="imagem" class="image-upload-area edit-upload-area">

                            <div class="image-upload-icon">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>

                            <strong>Escolher nova imagem</strong>
                            <span>JPG, PNG ou WEBP</span>
                            <small>Máximo de 5 MB</small>

                        </label>

                        <input
                            type="file"
                            id="imagem"
                            name="imagem"
                            accept="image/jpeg,image/png,image/webp"
                            hidden
                        >

                        <button
                            type="button"
                            id="cancelNewImage"
                            class="cancel-image-button"
                            hidden
                        >
                            <i class="fa-solid fa-rotate-left"></i>
                            Cancelar nova imagem
                        </button>

                    </section>


                    <div class="form-actions">

                        <button type="submit" class="primary-button publish-button">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Salvar alterações
                        </button>

                    </div>

                </div>

            </form>


            <footer class="dashboard-footer">
                RedeBrazil © <?= date('Y') ?> · Painel administrativo
            </footer>

        </div>

    </main>

</div>


<div class="sidebar-overlay" id="sidebarOverlay"></div>


<script>
    // MENU MOBILE
    const sidebar = document.getElementById('sidebar');
    const menuButton = document.getElementById('mobileMenuButton');
    const overlay = document.getElementById('sidebarOverlay');

    function abrirMenu() {
        sidebar.classList.add('sidebar-open');
        overlay.classList.add('overlay-visible');
        document.body.classList.add('menu-open');
    }

    function fecharMenu() {
        sidebar.classList.remove('sidebar-open');
        overlay.classList.remove('overlay-visible');
        document.body.classList.remove('menu-open');
    }

    menuButton.addEventListener('click', abrirMenu);
    overlay.addEventListener('click', fecharMenu);


    // PRÉ-VISUALIZAÇÃO DA NOVA IMAGEM
    const inputImagem = document.getElementById('imagem');
    const previewImage = document.getElementById('previewImage');
    const noImagePreview = document.getElementById('noImagePreview');
    const cancelNewImage = document.getElementById('cancelNewImage');

    let imagemTemporaria = null;
    let imagemOriginal = previewImage.src;

    inputImagem.addEventListener('change', function () {
        const arquivo = this.files[0];

        if (!arquivo) {
            return;
        }

        if (imagemTemporaria) {
            URL.revokeObjectURL(imagemTemporaria);
        }

        imagemTemporaria = URL.createObjectURL(arquivo);

        previewImage.src = imagemTemporaria;
        previewImage.hidden = false;

        if (noImagePreview) {
            noImagePreview.hidden = true;
        }

        cancelNewImage.hidden = false;
    });

    cancelNewImage.addEventListener('click', function () {
        inputImagem.value = '';

        if (imagemTemporaria) {
            URL.revokeObjectURL(imagemTemporaria);
            imagemTemporaria = null;
        }

        if (imagemOriginal) {
            previewImage.src = imagemOriginal;
            previewImage.hidden = false;
        } else {
            previewImage.src = '';
            previewImage.hidden = true;

            if (noImagePreview) {
                noImagePreview.hidden = false;
            }
        }

        cancelNewImage.hidden = true;
    });
</script>

</body>
</html>
