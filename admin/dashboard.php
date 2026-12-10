
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/conexao.php';

$nomeAdmin = $_SESSION['admin_nome'] ?? 'Administrador';

try {
    // Total de artigos
    $totalArtigos = (int) $pdo
        ->query("SELECT COUNT(*) FROM artigos")
        ->fetchColumn();

    // Artigos publicados
    $totalPublicados = (int) $pdo
        ->query("SELECT COUNT(*) FROM artigos WHERE status = 'publicado'")
        ->fetchColumn();

    // Rascunhos
    $totalRascunhos = (int) $pdo
        ->query("SELECT COUNT(*) FROM artigos WHERE status = 'rascunho'")
        ->fetchColumn();

    // Publicações recentes
    $stmt = $pdo->query("
        SELECT id, titulo, categoria, status, data_criacao
        FROM artigos
        ORDER BY data_criacao DESC
        LIMIT 6
    ");

    $artigosRecentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Não foi possível carregar os dados do painel.');
}

function escapar($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function dataFormatada($data) {
    if (!$data) {
        return 'Data não disponível';
    }

    return date('d/m/Y', strtotime($data));
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | RedeBrazil</title>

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

            <a href="dashboard.php" class="sidebar-link active">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="publicacoes.php" class="sidebar-link">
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

            <div class="sidebar-link disabled" title="Vamos implementar esta função depois">
                <i class="fa-solid fa-folder"></i>
                <span>Categorias</span>
                <small>Em breve</small>
            </div>

            <div class="sidebar-link disabled" title="Vamos implementar esta função depois">
                <i class="fa-regular fa-image"></i>
                <span>Mídia</span>
                <small>Em breve</small>
            </div>

            <div class="sidebar-link disabled" title="Vamos implementar esta função depois">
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

        <!-- BARRA SUPERIOR -->
        <header class="topbar">

            <button class="mobile-menu-button" id="mobileMenuButton" aria-label="Abrir menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="topbar-breadcrumb">
                <span>Painel</span>
                <i class="fa-solid fa-chevron-right"></i>
                <strong>Dashboard</strong>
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


        <!-- ÁREA DO DASHBOARD -->
        <div class="dashboard-content">

            <section class="welcome-section">

                <div>
                    <span class="section-eyebrow">VISÃO GERAL</span>

                    <h1>Olá, <?= escapar($nomeAdmin) ?>!</h1>

                    <p>
                        Acompanhe e gerencie o conteúdo do Blog da RedeBrazil.
                    </p>
                </div>

                <a href="nova-publicacao.php" class="primary-button">
                    <i class="fa-solid fa-plus"></i>
                    Nova publicação
                </a>

            </section>


            <!-- INDICADORES -->
            <section class="stats-grid">

                <article class="stat-card">
                    <div class="stat-card-top">
                        <span>Total de artigos</span>

                        <div class="stat-icon blue">
                            <i class="fa-regular fa-newspaper"></i>
                        </div>
                    </div>

                    <strong class="stat-number"><?= $totalArtigos ?></strong>
                    <small>Publicações cadastradas</small>
                </article>


                <article class="stat-card">
                    <div class="stat-card-top">
                        <span>Publicados</span>

                        <div class="stat-icon green">
                            <i class="fa-solid fa-check"></i>
                        </div>
                    </div>

                    <strong class="stat-number"><?= $totalPublicados ?></strong>
                    <small>Artigos disponíveis no Blog</small>
                </article>


                <article class="stat-card">
                    <div class="stat-card-top">
                        <span>Rascunhos</span>

                        <div class="stat-icon orange">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </div>
                    </div>

                    <strong class="stat-number"><?= $totalRascunhos ?></strong>
                    <small>Artigos ainda não publicados</small>
                </article>


                <article class="stat-card">
                    <div class="stat-card-top">
                        <span>Conteúdo publicado</span>

                        <div class="stat-icon purple">
                            <i class="fa-solid fa-chart-simple"></i>
                        </div>
                    </div>

                    <strong class="stat-number">
                        <?= $totalArtigos > 0
                            ? round(($totalPublicados / $totalArtigos) * 100)
                            : 0 ?>%
                    </strong>

                    <small>Percentual de artigos publicados</small>
                </article>

            </section>


            <!-- PUBLICAÇÕES RECENTES -->
            <section class="content-card">

                <div class="card-header">

                    <div>
                        <h2>Publicações recentes</h2>
                        <p>Acompanhe os últimos artigos cadastrados.</p>
                    </div>

                    <a href="publicacoes.php" class="text-link">
                        Ver todas
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>


                <div class="table-search">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="search"
                        id="articleSearch"
                        placeholder="Pesquisar publicação..."
                        aria-label="Pesquisar publicação"
                    >
                </div>


                <div class="table-container">

                    <table class="articles-table">

                        <thead>
                            <tr>
                                <th>Publicação</th>
                                <th>Categoria</th>
                                <th>Data de cadastro</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody id="articlesTableBody">

                            <?php if (count($artigosRecentes) > 0): ?>

                                <?php foreach ($artigosRecentes as $artigo): ?>

                                    <tr class="article-row">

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

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="4" class="empty-table">
                                        <i class="fa-regular fa-folder-open"></i>
                                        <strong>Nenhuma publicação cadastrada</strong>
                                        <span>Seus artigos aparecerão aqui.</span>
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                    <p class="search-empty" id="searchEmpty" hidden>
                        Nenhuma publicação encontrada.
                    </p>

                </div>

            </section>


            <!-- ATALHOS -->
            <section class="quick-actions-section">

                <div class="quick-actions-heading">
                    <h2>Acesso rápido</h2>
                    <p>As principais ferramentas para administrar seu Blog.</p>
                </div>

                <div class="quick-actions-grid">

                    <a href="nova-publicacao.php" class="quick-action-card">
                        <div class="quick-action-icon blue">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </div>

                        <div>
                            <strong>Escrever artigo</strong>
                            <span>Crie uma nova publicação para o Blog.</span>
                        </div>

                        <i class="fa-solid fa-arrow-up-right-from-square action-arrow"></i>
                    </a>


                    <a href="publicacoes.php" class="quick-action-card">
                        <div class="quick-action-icon green">
                            <i class="fa-solid fa-list"></i>
                        </div>

                        <div>
                            <strong>Gerenciar artigos</strong>
                            <span>Consulte e organize suas publicações.</span>
                        </div>

                        <i class="fa-solid fa-arrow-up-right-from-square action-arrow"></i>
                    </a>

                </div>

            </section>

            <footer class="dashboard-footer">
                RedeBrazil © <?= date('Y') ?> · Painel administrativo
            </footer>

        </div>

    </main>

</div>


<!-- CAMADA PARA O MENU MOBILE -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>


<script>
    // Abrir e fechar menu no celular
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


    // Pesquisa nas publicações recentes
    const articleSearch = document.getElementById('articleSearch');
    const articleRows = document.querySelectorAll('.article-row');
    const searchEmpty = document.getElementById('searchEmpty');

    articleSearch.addEventListener('input', function () {
        const termo = this.value.toLowerCase().trim();
        let encontrados = 0;

        articleRows.forEach(function (linha) {
            const corresponde = linha.textContent.toLowerCase().includes(termo);

            linha.style.display = corresponde ? '' : 'none';

            if (corresponde) {
                encontrados++;
            }
        });

        searchEmpty.hidden = encontrados !== 0 || articleRows.length === 0;
    });
</script>

</body>
</html>
