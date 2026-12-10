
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
if (empty($_SESSION['csrf_nova_publicacao'])) {
    $_SESSION['csrf_nova_publicacao'] = bin2hex(random_bytes(32));
}

$erro = '';
$sucesso = isset($_GET['sucesso']) && $_GET['sucesso'] === '1';

$titulo = '';
$categoria = '';
$descricao = '';
$conteudo = '';
$autor = $_SESSION['admin_nome'] ?? '';
$status = 'rascunho';

// GERA UM SLUG A PARTIR DO TÍTULO
function gerarSlug($texto) {
    $texto = trim($texto);
    $texto = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    return trim($texto, '-');
}

// VERIFICA SE O SLUG JÁ EXISTE
function gerarSlugUnico($pdo, $titulo) {
    $slugBase = gerarSlug($titulo);

    if ($slugBase === '') {
        $slugBase = 'artigo';
    }

    $slug = $slugBase;
    $contador = 1;

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM artigos WHERE slug = :slug");

    while (true) {
        $stmt->execute(['slug' => $slug]);

        if ((int) $stmt->fetchColumn() === 0) {
            return $slug;
        }

        $slug = $slugBase . '-' . $contador;
        $contador++;
    }
}

// PROCESSAMENTO DO FORMULÁRIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    $titulo = trim($_POST['titulo'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $conteudo = trim($_POST['conteudo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $status = $_POST['status'] ?? 'rascunho';

    $imagemSalva = null;

    if (
        !hash_equals($_SESSION['csrf_nova_publicacao'], $token)
    ) {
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
            // TRATAMENTO DA IMAGEM
            if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {

                if ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
                    throw new RuntimeException('Ocorreu um erro ao enviar a imagem.');
                }

                $arquivo = $_FILES['imagem'];

                // Limite de 5 MB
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

                if (!isset($tiposPermitidos[$tipoMime]) || !getimagesize($arquivo['tmp_name'])) {
                    throw new RuntimeException('Formato inválido. Envie uma imagem JPG, PNG ou WEBP.');
                }

                $pastaUploads = __DIR__ . '/../uploads/artigos/';

                if (!is_dir($pastaUploads)) {
                    if (!mkdir($pastaUploads, 0755, true) && !is_dir($pastaUploads)) {
                        throw new RuntimeException('Não foi possível preparar a pasta de imagens.');
                    }
                }

                $nomeArquivo = bin2hex(random_bytes(16)) . '.' . $tiposPermitidos[$tipoMime];

                $destino = $pastaUploads . $nomeArquivo;

                if (!move_uploaded_file($arquivo['tmp_name'], $destino)) {
                    throw new RuntimeException('Não foi possível salvar a imagem enviada.');
                }

                // Caminho que será armazenado no banco
                $imagemSalva = 'uploads/artigos/' . $nomeArquivo;
            }

            // GERA SLUG ÚNICO
            $slug = gerarSlugUnico($pdo, $titulo);

            // DATA DE PUBLICAÇÃO
            $dataPublicacao = $status === 'publicado'
                ? date('Y-m-d H:i:s')
                : null;

            // SALVA NO BANCO
            $sql = "INSERT INTO artigos
                    (titulo, slug, descricao, conteudo, imagem, categoria,
                     autor, data_publicacao, status)
                    VALUES
                    (:titulo, :slug, :descricao, :conteudo, :imagem, :categoria,
                     :autor, :data_publicacao, :status)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'titulo' => $titulo,
                'slug' => $slug,
                'descricao' => $descricao !== '' ? $descricao : null,
                'conteudo' => $conteudo,
                'imagem' => $imagemSalva,
                'categoria' => $categoria !== '' ? $categoria : null,
                'autor' => $autor !== '' ? $autor : null,
                'data_publicacao' => $dataPublicacao,
                'status' => $status
            ]);

            // Redireciona para evitar cadastro duplicado ao atualizar a página
            header('Location: nova-publicacao.php?sucesso=1');
            exit;

        } catch (RuntimeException $e) {
            $erro = $e->getMessage();

            // Remove a imagem caso ela tenha sido enviada, mas o cadastro falhe
            if ($imagemSalva !== null && isset($destino) && is_file($destino)) {
                unlink($destino);
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erro = 'Não foi possível salvar o artigo. Verifique os dados e tente novamente.';

            if ($imagemSalva !== null && isset($destino) && is_file($destino)) {
                unlink($destino);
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

    <title>Nova publicação | RedeBrazil</title>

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

            <a href="publicacoes.php" class="sidebar-link">
                <i class="fa-regular fa-newspaper"></i>
                <span>Publicações</span>
            </a>

            <a href="nova-publicacao.php" class="sidebar-link active">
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
                <strong>Nova publicação</strong>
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

                    <h1>Nova publicação</h1>

                    <p>
                        Crie um novo artigo para o Blog da RedeBrazil.
                    </p>
                </div>

                <a href="publicacoes.php" class="secondary-button">
                    <i class="fa-solid fa-arrow-left"></i>
                    Voltar às publicações
                </a>

            </section>


            <?php if ($sucesso): ?>
                <div class="admin-message sucesso">
                    <i class="fa-solid fa-circle-check"></i>
                    Artigo cadastrado com sucesso!
                    <a href="publicacoes.php">Ver publicações</a>
                </div>
            <?php endif; ?>

            <?php if ($erro): ?>
                <div class="admin-message erro">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= escapar($erro) ?>
                </div>
            <?php endif; ?>


            <form
                action="nova-publicacao.php"
                method="POST"
                enctype="multipart/form-data"
                class="publication-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= escapar($_SESSION['csrf_nova_publicacao']) ?>"
                >


                <!-- COLUNA PRINCIPAL -->
                <div class="publication-main-column">

                    <section class="form-card">

                        <div class="form-card-heading">
                            <div class="form-heading-icon">
                                <i class="fa-regular fa-file-lines"></i>
                            </div>

                            <div>
                                <h2>Conteúdo do artigo</h2>
                                <p>Preencha as informações principais da publicação.</p>
                            </div>
                        </div>


                        <div class="form-field">
                            <label for="titulo">Título do artigo <span>*</span></label>

                            <input
                                type="text"
                                id="titulo"
                                name="titulo"
                                maxlength="255"
                                placeholder="Ex.: Como abrir uma empresa no Brasil"
                                value="<?= escapar($titulo) ?>"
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
                                placeholder="Ex.: Empreendedorismo"
                                value="<?= escapar($categoria) ?>"
                            >
                        </div>


                        <div class="form-field">
                            <label for="descricao">Descrição / resumo</label>

                            <textarea
                                id="descricao"
                                name="descricao"
                                rows="3"
                                placeholder="Escreva um breve resumo para apresentar o artigo ao leitor..."
                            ><?= escapar($descricao) ?></textarea>

                            <small>Um resumo claro ajuda o leitor a entender o assunto do artigo.</small>
                        </div>


                        <div class="form-field">
                            <label for="conteudo">Conteúdo completo <span>*</span></label>

                            <textarea
                                id="conteudo"
                                name="conteudo"
                                rows="16"
                                placeholder="Escreva aqui o conteúdo completo do artigo..."
                                required
                            ><?= escapar($conteudo) ?></textarea>

                            <small>
                                Nesta primeira versão, o conteúdo será salvo como texto simples.
                                Depois podemos adicionar um editor visual com formatação.
                            </small>
                        </div>

                    </section>

                </div>


                <!-- COLUNA LATERAL -->
                <div class="publication-side-column">

                    <section class="form-card">

                        <div class="form-card-heading">
                            <div class="form-heading-icon">
                                <i class="fa-solid fa-sliders"></i>
                            </div>

                            <div>
                                <h2>Publicação</h2>
                                <p>Defina como o artigo será salvo.</p>
                            </div>
                        </div>


                        <div class="form-field">
                            <label for="status">Status da publicação</label>

                            <select id="status" name="status">
                                <option value="rascunho" <?= $status === 'rascunho' ? 'selected' : '' ?>>
                                    Salvar como rascunho
                                </option>

                                <option value="publicado" <?= $status === 'publicado' ? 'selected' : '' ?>>
                                    Publicar artigo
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
                                placeholder="Nome do autor"
                                value="<?= escapar($autor) ?>"
                            >
                        </div>

                    </section>


                    <section class="form-card">

                        <div class="form-card-heading">
                            <div class="form-heading-icon">
                                <i class="fa-regular fa-image"></i>
                            </div>

                            <div>
                                <h2>Imagem de capa</h2>
                                <p>Escolha a imagem principal do artigo.</p>
                            </div>
                        </div>


                        <label for="imagem" class="image-upload-area">

                            <div class="image-upload-icon">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>

                            <strong>Adicionar imagem</strong>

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

                        <div class="image-preview" id="imagePreview" hidden>
                            <img src="" alt="Pré-visualização da imagem">

                            <button type="button" id="removeImage">
                                <i class="fa-solid fa-xmark"></i>
                                Remover imagem
                            </button>
                        </div>

                    </section>


                    <div class="form-actions">

                        <button
                            type="submit"
                            name="status"
                            value="rascunho"
                            class="secondary-button save-draft-button"
                            onclick="document.getElementById('status').value='rascunho';"
                        >
                            <i class="fa-regular fa-floppy-disk"></i>
                            Salvar rascunho
                        </button>

                        <button
                            type="submit"
                            name="status"
                            value="publicado"
                            class="primary-button publish-button"
                            onclick="document.getElementById('status').value='publicado';"
                        >
                            <i class="fa-solid fa-paper-plane"></i>
                            Publicar artigo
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


    // PRÉ-VISUALIZAÇÃO DA IMAGEM
    const inputImagem = document.getElementById('imagem');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = imagePreview.querySelector('img');
    const removeImage = document.getElementById('removeImage');

    let imagemTemporaria = null;

    inputImagem.addEventListener('change', function () {
        const arquivo = this.files[0];

        if (!arquivo) {
            return;
        }

        if (imagemTemporaria) {
            URL.revokeObjectURL(imagemTemporaria);
        }

        imagemTemporaria = URL.createObjectURL(arquivo);
        previewImg.src = imagemTemporaria;
        imagePreview.hidden = false;
    });

    removeImage.addEventListener('click', function () {
        inputImagem.value = '';
        previewImg.src = '';
        imagePreview.hidden = true;

        if (imagemTemporaria) {
            URL.revokeObjectURL(imagemTemporaria);
            imagemTemporaria = null;
        }
    });
</script>

</body>
</html>
