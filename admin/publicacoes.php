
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

// Token de segurança para operações de exclusão
if (empty($_SESSION['csrf_publicacoes'])) {
    $_SESSION['csrf_publicacoes'] = bin2hex(random_bytes(32));
}

$mensagem = '';
$tipoMensagem = '';

// EXCLUIR PUBLICAÇÃO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excluir_id'])) {

    $token = $_POST['csrf_token'] ?? '';
    $id = filter_var($_POST['excluir_id'], FILTER_VALIDATE_INT);

    if (
        !hash_equals($_SESSION['csrf_publicacoes'], $token) ||
        !$id
    ) {
        $mensagem = 'Não foi possível validar a solicitação.';
        $tipoMensagem = 'erro';

    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM artigos WHERE id = :id");
            $stmt->execute(['id' => $id]);

            if ($stmt->rowCount() > 0) {
                $mensagem = 'Publicação excluída com sucesso.';
                $tipoMensagem = 'sucesso';
            } else {
                $mensagem = 'A publicação não foi encontrada.';
                $tipoMensagem = 'erro';
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $mensagem = 'Não foi possível excluir a publicação.';
            $tipoMensagem = 'erro';
        }
    }
}

// FILTROS
$busca = trim($_GET['busca'] ?? '');
$status = $_GET['status'] ?? '';

if (!in_array($status, ['', 'publicado', 'rascunho'], true)) {
    $status = '';
}

try {
    $sql = "SELECT id, titulo, categoria, autor, status,
                   data_criacao, data_publicacao
            FROM artigos
            WHERE 1 = 1";

    $params = [];

    if ($busca !== '') {
        $sql .= " AND (titulo LIKE :busca OR categoria LIKE :busca OR autor LIKE :busca)";
        $params['busca'] = '%' . $busca . '%';
    }

    if ($status !== '') {
        $sql .= " AND status = :status";
        $params['status'] = $status;
    }

    $sql .= " ORDER BY data_criacao DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $artigos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalArtigos = (int) $pdo->query(
        "SELECT COUNT(*) FROM artigos"
    )->fetchColumn();

    $totalPublicados = (int) $pdo->query(
        "SELECT COUNT(*) FROM artigos WHERE status = 'publicado'"
    )->fetchColumn();

    $totalRascunhos = (int) $pdo->query(
        "SELECT COUNT(*) FROM artigos WHERE status = 'rascunho'"
    )->fetchColumn();

} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Não foi possível carregar as publicações.');
}

function dataFormatada($data) {
    if (!$data) {
        return '—';
    }

    return date('d/m/Y', strtotime($data));
}

$nomeAdmin = $_SESSION['admin_nome'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Publicações | RedeBrazil</title>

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
                <strong>Publicações</strong>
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

            <!-- CABEÇALHO -->
            <section class="welcome-section">

                <div>
                    <span class="section-eyebrow">CONTEÚDO DO BLOG</span>

                    <h1>Publicações</h1>

                    <p>
                        Consulte, pesquise e gerencie os artigos da RedeBrazil.
                    </p>
                </div>

                <a href="nova-publicacao.php" class="primary-button">
                    <i class="fa-solid fa-plus"></i>
                    Nova publicação
                </a>

            </section>


            <!-- MENSAGEM DE RETORNO -->
            <?php if ($mensagem): ?>
                <div class="admin-message <?= escapar($tipoMensagem) ?>">
                    <i class="fa-solid <?= $tipoMensagem === 'sucesso' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
                    <?= escapar($mensagem) ?>
                </div>
            <?php endif; ?>


            <!-- INDICADORES -->
            <section class="stats-grid stats-grid-publications">

                <article class="stat-card">
                    <div class="stat-card-top">
                        <span>Todos os artigos</span>
                        <div class="stat-icon blue">
                            <i class="fa-regular fa-newspaper"></i>
                        </div>
                    </div>

                    <strong class="stat-number"><?= $totalArtigos ?></strong>
                    <small>Total cadastrado</small>
                </article>

                <article class="stat-card">
                    <div class="stat-card-top">
                        <span>Publicados</span>
                        <div class="stat-icon green">
                            <i class="fa-solid fa-check"></i>
                        </div>
                    </div>

                    <strong class="stat-number"><?= $totalPublicados ?></strong>
                    <small>Visíveis no Blog</small>
                </article>

                <article class="stat-card">
                    <div class="stat-card-top">
                        <span>Rascunhos</span>
                        <div class="stat-icon orange">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </div>
                    </div>

                    <strong class="stat-number"><?= $totalRascunhos ?></strong>
                    <small>Aguardando publicação</small>
                </article>

            </section>


            <!-- LISTA DE PUBLICAÇÕES -->
            <section class="content-card">

                <div class="card-header">
                    <div>
                        <h2>Todos os artigos</h2>
                        <p>
                            <?= count($artigos) ?>
                            <?= count($artigos) === 1 ? 'resultado encontrado' : 'resultados encontrados' ?>
                        </p>
                    </div>
                </div>


                <!-- FILTROS -->
                <form method="GET" class="publication-filters">

                    <div class="table-search">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="search"
                            name="busca"
                            value="<?= escapar($busca) ?>"
                            placeholder="Buscar por título, categoria ou autor..."
                        >
                    </div>

                    <select name="status" class="filter-select">
                        <option value="">Todos os status</option>

                        <option value="publicado" <?= $status === 'publicado' ? 'selected' : '' ?>>
                            Publicados
                        </option>

                        <option value="rascunho" <?= $status === 'rascunho' ? 'selected' : '' ?>>
                            Rascunhos
                        </option>
                    </select>

                    <button type="submit" class="filter-button">
                        <i class="fa-solid fa-filter"></i>
                        Filtrar
                    </button>

                    <?php if ($busca !== '' || $status !== ''): ?>
                        <a href="publicacoes.php" class="clear-filter">
                            Limpar filtros
                        </a>
                    <?php endif; ?>

                </form>


                <div class="table-container">

                    <table class="articles-table">

                        <thead>
                            <tr>
                                <th>Artigo</th>
                                <th>Categoria</th>
                                <th>Autor</th>
                                <th>Cadastro</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($artigos) > 0): ?>

                                <?php foreach ($artigos as $artigo): ?>

                                    <tr>

                                        <td>
                                            <div class="article-title-cell">
                                                <div class="article-file-icon">
                                                    <i class="fa-regular fa-file-lines"></i>
                                                </div>

                                                <strong>
                                                    <?= escapar($artigo['titulo']) ?>
                                                </strong>
                                            </div>
                                        </td>

                                        <td>
                                            <?= escapar($artigo['categoria'] ?: 'Sem categoria') ?>
                                        </td>

                                        <td>
                                            <?= escapar($artigo['autor'] ?: '—') ?>
                                        </td>

                                        <td>
                                            <?= dataFormatada($artigo['data_criacao']) ?>
                                        </td>

                                        <td>
                                            <?php if ($artigo['status'] === 'publicado'): ?>

                                                <span class="status-badge published">
                                                    <span></span>
                                                    Publicado
                                                </span>

                                            <?php else: ?>

                                                <span class="status-badge draft">
                                                    <span></span>
                                                    Rascunho
                                                </span>

                                            <?php endif; ?>
                                        </td>

                                        
                                        <td>
                                            <div class="article-actions">

                                                <!-- BOTÃO EDITAR -->
                                                <a
                                                    href="editar-publicacao.php?id=<?= (int) $artigo['id'] ?>"
                                                    class="action-button edit-button"
                                                    title="Editar publicação"
                                                    aria-label="Editar publicação"
                                                >
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                </a>

                                                <!-- BOTÃO EXCLUIR -->
                                                <form
                                                    method="POST"
                                                    class="delete-form"
                                                    onsubmit="return confirm('Tem certeza de que deseja excluir esta publicação? Essa ação não poderá ser desfeita.');"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= escapar($_SESSION['csrf_publicacoes']) ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="excluir_id"
                                                        value="<?= (int) $artigo['id'] ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="action-button delete-button"
                                                        title="Excluir publicação"
                                                        aria-label="Excluir publicação"
                                                    >
                                                        <i class="fa-regular fa-trash-can"></i>
                                                    </button>

                                                </form>

                                            </div>
                                        </td>


                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6" class="empty-table">
                                        <i class="fa-regular fa-folder-open"></i>

                                        <strong>
                                            <?= $busca !== '' || $status !== ''
                                                ? 'Nenhuma publicação encontrada'
                                                : 'Você ainda não possui publicações' ?>
                                        </strong>

                                        <span>
                                            <?= $busca !== '' || $status !== ''
                                                ? 'Tente alterar os filtros da pesquisa.'
                                                : 'Cadastre seu primeiro artigo para começar.' ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>

            <footer class="dashboard-footer">
                RedeBrazil © <?= date('Y') ?> · Painel administrativo
            </footer>

        </div>

    </main>

</div>


<div class="sidebar-overlay" id="sidebarOverlay"></div>


<script>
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
</script>

</body>
</html>
