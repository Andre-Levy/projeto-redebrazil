<?php
// Conexão com o banco de dados
require_once __DIR__ . '/../config/conexao.php';

// Escapa os valores antes de exibi-los no HTML
function escapar($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Transforma o nome da categoria em um identificador usado pelos filtros
function slugCategoria($texto) {
    $texto = trim((string) $texto);
    $texto = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    return trim($texto, '-');
}

// Formata a data com abreviações em português
function dataPortugues($data) {
    if (empty($data)) {
        return '';
    }

    $meses = [
        1 => 'jan.', 2 => 'fev.', 3 => 'mar.', 4 => 'abr.',
        5 => 'mai.', 6 => 'jun.', 7 => 'jul.', 8 => 'ago.',
        9 => 'set.', 10 => 'out.', 11 => 'nov.', 12 => 'dez.'
    ];

    $timestamp = strtotime($data);
    if (!$timestamp) {
        return '';
    }

    return date('d', $timestamp) . ' ' . $meses[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}

// As imagens são salvas no banco com caminho relativo à pasta principal do projeto.
// Como esta página utiliza caminhos ../ para acessar os arquivos do projeto, aplicamos o mesmo prefixo.
function caminhoImagem($imagem) {
    if (empty($imagem)) {
        return '';
    }

    return '../' . ltrim($imagem, '/');
}

try {
    // Busca somente artigos publicados. Rascunhos nunca aparecem no site público.
    $stmt = $pdo->prepare(
        "SELECT id, titulo, slug, descricao, conteudo, imagem, categoria, autor, data_publicacao
         FROM artigos
         WHERE status = :status
         ORDER BY data_publicacao DESC, id DESC"
    );
    $stmt->execute(['status' => 'publicado']);
    $artigos = $stmt->fetchAll();

} catch (PDOException $erro) {
    error_log($erro->getMessage());
    $artigos = [];
    $erroCarregamento = true;
}

// O artigo mais recente será exibido na área de destaque.
$artigoDestaque = $artigos[0] ?? null;

// Monta a lista de categorias a partir das categorias realmente cadastradas.
$categorias = [];
foreach ($artigos as $artigo) {
    $nomeCategoria = trim((string) ($artigo['categoria'] ?? ''));
    if ($nomeCategoria !== '') {
        $slug = slugCategoria($nomeCategoria);
        if ($slug !== '') {
            $categorias[$slug] = $nomeCategoria;
        }
    }
}
ksort($categorias, SORT_NATURAL | SORT_FLAG_CASE);
?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Conteúdos e Dicas | RedeBrazil</title>

    <meta
        name="description"
        content="Confira artigos, dicas e conteúdos sobre endereço fiscal, endereço comercial, escritório virtual e formalização de empresas."
    >

    <!-- CSS PRINCIPAL DO SITE -->
    <link rel="stylesheet" href="../style/style.css">

    <!-- CSS EXCLUSIVO DO BLOG -->
    <link rel="stylesheet" href="../style/blog.css">

    <!-- FONTAWESOME -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    >

</head>

<body>

    <!-- ========================================
         CABEÇALHO - REDEBRAZIL
    ======================================== -->

    <header class="site-header">

        <div class="nav">

            <!-- LOGO -->
            <a href="../index.php#inicio" class="nav__logo" aria-label="RedeBrazil - Início">
                <img src="../assets/logo1-branca.png" alt="RedeBrazil">
            </a>


            <!-- NAVEGAÇÃO DESKTOP -->
            <nav class="nav__links" aria-label="Navegação principal">

                <a href="../index.php#inicio" class="nav__link">
                    Início
                </a>

                <a href="../index.php#quem-somos" class="nav__link">
                    Quem Somos
                </a>

                <a href="../index.php#servicos" class="nav__link">
                    Serviços
                </a>

                <a href="../index.php#para-quem" class="nav__link">
                    Para quem
                </a>

                <a href="../index.php#diferenciais" class="nav__link">
                    Diferenciais
                </a>

                <a href="blog.php" class="nav__link active" aria-current="page">
                    Conteúdos e Dicas
                </a>

                <a href="../index.php#contato" class="nav__link">
                    Contato
                </a>

                <a href="../index.php#faq" class="nav__link">
                    FAQ
                </a>

            </nav>


            <!-- BOTÃO WHATSAPP -->
            <div class="nav__actions">

                <a
                    href="https://wa.me/5585999443180"
                    class="nav__cta"
                    target="_blank"
                    rel="noopener noreferrer"
                >

                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>

                    <span>Fale pelo WhatsApp</span>

                    <i
                        class="fa-solid fa-arrow-up-right-from-square nav__cta-icon"
                        aria-hidden="true"
                    ></i>

                </a>

            </div>


            <!-- BOTÃO MOBILE -->
            <button
                class="nav__burger"
                type="button"
                aria-label="Abrir menu"
                aria-expanded="false"
                aria-controls="mobile-menu"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>

    </header>


    <!-- ========================================
         MENU MOBILE - DRAWER
    ======================================== -->

    <div class="nav__overlay">

        <aside
            class="nav__drawer"
            id="mobile-menu"
            aria-label="Menu de navegação mobile"
            aria-hidden="true"
            inert
        >

            <div class="nav__drawer-scroll">
                <div class="d">
                    <!-- CABEÇALHO -->
                    <div class="nav__drawer-header">
                        <a href="../index.php#inicio" class="nav__logo">
                            <img src="../assets/logo1-azul.png" alt="RedeBrazil">
                        </a>
                        <button
                            class="nav__close"
                            type="button"
                            aria-label="Fechar menu"
                        >
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                    </div>
                    <!-- INTRODUÇÃO -->
                    <div class="nav__drawer-intro">
                        <span>NAVEGUE PELA REDEBRAZIL</span>
                        <p>
                            Conheça nossas soluções e encontre a estrutura ideal para o seu negócio.
                        </p>
                    </div>
                    <!-- LINKS MOBILE -->
                    <nav class="nav__mobile-links" aria-label="Navegação mobile">
                        <a href="../index.php#inicio" class="nav__mobile-link">
                            <span class="nav__mobile-icon">
                                <i class="fa-solid fa-house" aria-hidden="true"></i>
                            </span>
                            <span>Início</span>
                            <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                               aria-hidden="true"></i>
                        </a>
                        <a href="../index.php#quem-somos" class="nav__mobile-link">
                            <span class="nav__mobile-icon">
                                <i class="fa-solid fa-building" aria-hidden="true"></i>
                            </span>
                            <span>Quem Somos</span>
                            <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                               aria-hidden="true"></i>
                        </a>
                        <a href="../index.php#servicos" class="nav__mobile-link">
                            <span class="nav__mobile-icon">
                                <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                            </span>
                            <span>Serviços</span>
                            <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                               aria-hidden="true"></i>
                        </a>
                        <a href="../index.php#para-quem" class="nav__mobile-link">
                            <span class="nav__mobile-icon">
                                <i class="fa-solid fa-users" aria-hidden="true"></i>
                            </span>
                            <span>Para quem</span>
                            <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                               aria-hidden="true"></i>
                        </a>
                        <a href="../index.php#diferenciais" class="nav__mobile-link">
                            <span class="nav__mobile-icon">
                                <i class="fa-solid fa-star" aria-hidden="true"></i>
                            </span>
                            <span>Diferenciais</span>
                            <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                               aria-hidden="true"></i>
                        </a>
                        <a href="blog.php" class="nav__mobile-link active" aria-current="page">
                            <span class="nav__mobile-icon">
                                <i class="fa-solid fa-newspaper" aria-hidden="true"></i>
                            </span>
                            <span>Conteúdos e Dicas</span>
                            <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                               aria-hidden="true"></i>
                        </a>
                        <a href="../index.php#contato" class="nav__mobile-link">
                            <span class="nav__mobile-icon">
                                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                            </span>
                            <span>Contato</span>
                            <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                               aria-hidden="true"></i>
                        </a>
                        <a href="../index.php#faq" class="nav__mobile-link">
                            <span class="nav__mobile-icon">
                                <i class="fa-solid fa-circle-question" aria-hidden="true"></i>
                            </span>
                            <span>Perguntas Frequentes</span>
                            <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                               aria-hidden="true"></i>
                        </a>
                    </nav>
                    <!-- RODAPÉ DO MENU -->
                        <div class="nav__drawer-footer">
                        <div class="nav__contact-card">
                            <div class="nav__contact-card-icon">
                                <i class="fa-solid fa-headset"></i>
                            </div>
                            <div class="nav__contact-card-content">
                                <strong>Precisa de ajuda?</strong>
                                <p>Estamos prontos para atender você.</p>
                            </div>
                            <a
                                href="https://wa.me/5585999443180"
                                class="nav__drawer-cta"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <i class="fa-brands fa-whatsapp"></i>
                                Fale pelo WhatsApp
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                        <p class="nav__drawer-copy">
                            © 2026 RedeBrazil. Todos os direitos reservados.
                        </p>
                    </div>
                </div>
            </div>

        </aside>

    </div>


    <!-- ========================================
         CONTEÚDO PRINCIPAL DO BLOG
    ======================================== -->

    <main class="blog-page">
        <?php if (!empty($erroCarregamento)): ?>
            <p class="blog-database-message">Não foi possível carregar os conteúdos neste momento. Tente novamente mais tarde.</p>
        <?php endif; ?>


        <!-- ========================================
             CABEÇALHO / HERO DO BLOG
        ======================================== -->

        <section class="blog-hero">

            <div class="blog-hero__container">

                <!-- TEXTO -->
                <div class="blog-hero__content">

                    <span class="blog-hero__eyebrow">
                        CONTEÚDOS E DICAS
                    </span>

                    <h1 class="blog-hero__title">
                        Conhecimento para
                        <span>estruturar seu negócio</span>
                    </h1>

                    <p class="blog-hero__description">
                        Informações, orientações e dicas para ajudar você
                        a formalizar sua empresa, fortalecer sua presença
                        profissional e crescer com mais segurança.
                    </p>

                </div>


                <!-- PESQUISA -->
                <form class="blog-search" id="blogSearchForm" role="search">

                    <label for="blogSearchInput" class="sr-only">
                        Pesquisar artigos
                    </label>

                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>

                    <input
                        type="search"
                        id="blogSearchInput"
                        name="pesquisa"
                        placeholder="O que você deseja encontrar?"
                        autocomplete="off"
                    >

                    <button type="submit">
                        Pesquisar
                    </button>

                </form>

            </div>

        </section>


        <!-- ========================================
             CONTEÚDOS E PUBLICAÇÕES
        ======================================== -->

        <section class="blog-content">

            <div class="blog-content__container">


                <!-- CATEGORIAS -->
                <div class="blog-categories">

                    <div class="blog-categories__header">

                        <span class="blog-categories__eyebrow">
                            EXPLORE NOSSOS CONTEÚDOS
                        </span>

                        <h2 class="blog-categories__title">
                            Encontre o assunto que procura
                        </h2>

                    </div>


                    <div class="blog-categories__list" aria-label="Filtrar artigos por categoria">

                        <button
                            type="button"
                            class="blog-category active"
                            data-category="todos"
                            aria-pressed="true"
                        >
                            Todos os conteúdos
                        </button>

                        <?php foreach ($categorias as $slug => $nomeCategoria): ?>
                            <button
                                type="button"
                                class="blog-category"
                                data-category="<?= escapar($slug) ?>"
                                aria-pressed="false"
                            >
                                <?= escapar($nomeCategoria) ?>
                            </button>
                        <?php endforeach; ?>
</div>

                </div>


                <!-- ARTIGO EM DESTAQUE -->
                <?php if ($artigoDestaque): ?>
                <section class="blog-featured" aria-labelledby="featuredTitle">

                    <div class="blog-featured__image">
                        <?php if (!empty($artigoDestaque['imagem'])): ?>
                            <img
                                src="<?= escapar(caminhoImagem($artigoDestaque['imagem'])) ?>"
                                alt="<?= escapar($artigoDestaque['titulo']) ?>"
                                loading="lazy"
                            >
                        <?php else: ?>
                            <div class="blog-featured__image-placeholder" aria-hidden="true">
                                <i class="fa-regular fa-image"></i>
                            </div>
                        <?php endif; ?>

                        <span class="blog-featured__label">DESTAQUE</span>
                    </div>

                    <div class="blog-featured__content">
                        <span class="blog-featured__category">
                            <?= escapar($artigoDestaque['categoria'] ?: 'REDEBRAZIL') ?>
                        </span>

                        <span class="blog-featured__date">
                            <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                            <?= escapar(dataPortugues($artigoDestaque['data_publicacao'])) ?>
                        </span>

                        <h2 id="featuredTitle" class="blog-featured__title">
                            <?= escapar($artigoDestaque['titulo']) ?>
                        </h2>

                        <p class="blog-featured__description">
                            <?= escapar($artigoDestaque['descricao'] ?: 'Confira este conteúdo publicado pela RedeBrazil.') ?>
                        </p>

                        <a href="artigo.php?slug=<?= urlencode($artigoDestaque['slug']) ?>" class="blog-featured__link">
                            Ler artigo completo
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </section>
            <?php endif; ?>


                <!-- CABEÇALHO DA LISTAGEM -->
                <div class="blog-list-header">

                    <div class="blog-list-header__content">

                        <span class="blog-list-header__eyebrow">
                            NOSSO ACERVO
                        </span>

                        <h2 class="blog-list-header__title">
                            Todos os artigos
                        </h2>

                        <p class="blog-list-header__description">
                            Confira nossos conteúdos e encontre informações
                            importantes para o seu negócio.
                        </p>

                    </div>


                    <!-- ORDENAÇÃO -->
                    <div class="blog-sort">

                        <label for="blogSort">
                            Ordenar por:
                        </label>

                        <select id="blogSort" name="ordenacao">

                            <option value="recentes">
                                Mais recentes
                            </option>

                            <option value="antigos">
                                Mais antigos
                            </option>

                            <option value="alfabetica">
                                Ordem alfabética
                            </option>

                        </select>

                    </div>

                </div>


                <!-- ÁREA DE ARTIGOS E BARRA LATERAL -->
                <div class="blog-layout">


                    <!-- GRADE DE ARTIGOS -->
                    <div class="blog-list">

                        <div class="blog-grid" id="blogGrid">

                            <?php foreach ($artigos as $artigo): ?>
                                <?php
                                    $categoriaArtigo = trim((string) ($artigo['categoria'] ?? ''));
                                    $slugCategoriaArtigo = slugCategoria($categoriaArtigo);
                                    $dataArtigo = $artigo['data_publicacao'] ?? '';
                                    $linkArtigo = 'artigo.php?slug=' . urlencode($artigo['slug']);
                                ?>
                                <article
                                    class="blog-card"
                                    data-category="<?= escapar($slugCategoriaArtigo) ?>"
                                    data-date="<?= escapar($dataArtigo ? date('Y-m-d', strtotime($dataArtigo)) : '') ?>"
                                    data-title="<?= escapar($artigo['titulo']) ?>"
                                >
                                    <a href="<?= escapar($linkArtigo) ?>" class="blog-card__image">
                                        <?php if (!empty($artigo['imagem'])): ?>
                                            <img
                                                src="<?= escapar(caminhoImagem($artigo['imagem'])) ?>"
                                                alt="<?= escapar($artigo['titulo']) ?>"
                                                loading="lazy"
                                            >
                                        <?php else: ?>
                                            <span class="blog-card__image-placeholder" aria-hidden="true">
                                                <i class="fa-regular fa-image"></i>
                                            </span>
                                        <?php endif; ?>
                                    </a>

                                    <div class="blog-card__content">
                                        <span class="blog-card__category">
                                            <?= escapar($categoriaArtigo ?: 'REDEBRAZIL') ?>
                                        </span>

                                        <h3 class="blog-card__title">
                                            <a href="<?= escapar($linkArtigo) ?>">
                                                <?= escapar($artigo['titulo']) ?>
                                            </a>
                                        </h3>

                                        <p class="blog-card__description">
                                            <?= escapar($artigo['descricao'] ?: 'Confira este conteúdo publicado pela RedeBrazil.') ?>
                                        </p>

                                        <div class="blog-card__footer">
                                            <span class="blog-card__date">
                                                <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                                                <?= escapar(dataPortugues($dataArtigo)) ?>
                                            </span>

                                            <a href="<?= escapar($linkArtigo) ?>" class="blog-card__link">
                                                Ler artigo
                                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
</div>


                        <!-- MENSAGEM QUANDO NÃO HOUVER RESULTADOS -->
                        <div class="blog-empty" id="blogEmpty" <?= empty($artigos) ? 'style="display:block"' : 'hidden' ?>>

                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>

                            <h3>Nenhum artigo encontrado</h3>

                            <p>
                                Não encontramos conteúdos com esses critérios.
                                Experimente outra pesquisa ou categoria.
                            </p>

                        </div>


                        <!-- PAGINAÇÃO -->
                        <nav class="blog-pagination" aria-label="Paginação dos artigos">

                            <button
                                type="button"
                                class="blog-pagination__arrow"
                                aria-label="Página anterior"
                                disabled
                            >
                                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                            </button>

                            <button
                                type="button"
                                class="blog-pagination__number active"
                                aria-current="page"
                            >
                                1
                            </button>

                            <button
                                type="button"
                                class="blog-pagination__number"
                            >
                                2
                            </button>

                            <button
                                type="button"
                                class="blog-pagination__number"
                            >
                                3
                            </button>

                            <span class="blog-pagination__dots">
                                ...
                            </span>

                            <button
                                type="button"
                                class="blog-pagination__arrow"
                                aria-label="Próxima página"
                            >
                                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                            </button>

                        </nav>

                    </div>


                    <!-- ========================================
                         BARRA LATERAL
                    ======================================== -->

                    <aside class="blog-sidebar">


                        <!-- APRESENTAÇÃO -->
                        <div class="blog-sidebar__about">

                            <span class="blog-sidebar__eyebrow">
                                REDEBRAZIL
                            </span>

                            <h3>
                                Informação para crescer com estrutura.
                            </h3>

                            <p>
                                Acompanhe nossos conteúdos e descubra soluções
                                para organizar e fortalecer seu negócio.
                            </p>

                            <a href=../index.php#servicos">
                                Conheça nossos serviços
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>

                        </div>


                        <!-- CATEGORIAS -->
                        <div class="blog-sidebar__box">

                            <h3 class="blog-sidebar__title">
                                Categorias
                            </h3>

                            <ul class="blog-sidebar__categories">
                                <?php foreach ($categorias as $slug => $nomeCategoria): ?>
                                    <li>
                                        <button type="button" data-category="<?= escapar($slug) ?>">
                                            <span><?= escapar($nomeCategoria) ?></span>
                                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                        </button>
                                    </li>
                                <?php endforeach; ?>
</ul>

                        </div>


                        <!-- ARTIGOS EM DESTAQUE -->
                        <div class="blog-sidebar__box">

                            <h3 class="blog-sidebar__title">Artigos em destaque</h3>

                            <?php foreach (array_slice($artigos, 0, 3) as $artigoLateral): ?>
                                <a
                                    href="artigo.php?slug=<?= urlencode($artigoLateral['slug']) ?>"
                                    class="blog-sidebar__post"
                                >
                                    <?php if (!empty($artigoLateral['imagem'])): ?>
                                        <img
                                            src="<?= escapar(caminhoImagem($artigoLateral['imagem'])) ?>"
                                            alt="<?= escapar($artigoLateral['titulo']) ?>"
                                            loading="lazy"
                                        >
                                    <?php endif; ?>

                                    <span>
                                        <small><?= escapar($artigoLateral['categoria'] ?: 'REDEBRAZIL') ?></small>
                                        <strong><?= escapar($artigoLateral['titulo']) ?></strong>
                                    </span>
                                </a>
                            <?php endforeach; ?>

                            <?php if (empty($artigos)): ?>
                                <p>As publicações aparecerão aqui assim que forem publicadas.</p>
                            <?php endif; ?>

                        </div>



                        <!-- CHAMADA PARA WHATSAPP -->
                        <div class="blog-sidebar__contact">

                            <div class="blog-sidebar__contact-icon">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            </div>

                            <h3>
                                Precisa de ajuda para estruturar sua empresa?
                            </h3>

                            <p>
                                Nossa equipe está pronta para ajudar você.
                            </p>

                            <a
                                href="https://wa.me/5585999443180"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Fale com nossa equipe
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>

                        </div>


                    </aside>

                </div>

            </div>

        </section>

    </main>


    <!-- ========================================
         RODAPÉ
    ======================================== -->

    <footer class="blog-footer">

        <div class="blog-footer__container">

            <a href="../index.php#inicio" class="blog-footer__logo">
                <img src="../assets/logo1-branca.png" alt="RedeBrazil">
            </a>

            <p>
                Estrutura empresarial profissional para quem presta serviços.
            </p>

            <div class="blog-footer__links">

                <a href="../index.php#inicio">Início</a>

                <a href="../index.php#servicos">Serviços</a>

                <a href="blog.php">Conteúdos e Dicas</a>

                <a href="../index.php#contato">Contato</a>

            </div>

            <span class="blog-footer__copy">
                © 2026 RedeBrazil. Todos os direitos reservados.
            </span>

        </div>

    </footer>


    <!-- ========================================
         JAVASCRIPT
    ======================================== -->

    <!-- JavaScript do menu existente -->
    <script src="../script/script.js"></script>

    <!-- JavaScript exclusivo do blog -->
    <script src="../script/blog.js"></script>

</body>

</html>
