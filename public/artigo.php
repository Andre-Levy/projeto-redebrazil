<?php
require_once __DIR__ . '/../config/conexao.php';

function escapar($valor): string {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function dataPortugues(?string $data): string {
    if (empty($data)) return 'Data não informada';
    try {
        return (new DateTime($data))->format('d/m/Y');
    } catch (Exception $e) {
        return 'Data não informada';
    }
}

// O painel salva o conteúdo como texto simples: cada bloco vira um parágrafo.
function renderizarConteudo(string $conteudo): string {
    $blocos = preg_split('/\\R{2,}/u', trim($conteudo));
    $htmlConteudo = '';
    foreach ($blocos as $bloco) {
        $bloco = trim($bloco);
        if ($bloco !== '') {
            $htmlConteudo .= '<p>' . nl2br(escapar($bloco)) . '</p>' . PHP_EOL;
        }
    }
    return $htmlConteudo;
}

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') {
    http_response_code(404);
    exit('Artigo não encontrado.');
}

try {
    $stmt = $pdo->prepare(
        "SELECT id, titulo, slug, descricao, conteudo, imagem, categoria, autor, data_publicacao
         FROM artigos
         WHERE slug = :slug AND status = 'publicado'
         LIMIT 1"
    );
    $stmt->execute(['slug' => $slug]);
    $artigo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$artigo) {
        http_response_code(404);
        exit('Artigo não encontrado ou ainda não publicado.');
    }

    $quantidadePalavras = str_word_count(strip_tags($artigo['conteudo']));
    $tempoLeitura = max(1, (int) ceil($quantidadePalavras / 200));

    $stmtRelacionados = $pdo->prepare(
        "SELECT titulo, slug, imagem, categoria
         FROM artigos
         WHERE status = 'publicado' AND id <> :id
         ORDER BY data_publicacao DESC, id DESC
         LIMIT 2"
    );
    $stmtRelacionados->execute(['id' => $artigo['id']]);
    $artigosRelacionados = $stmtRelacionados->fetchAll(PDO::FETCH_ASSOC);

    $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $urlArtigo = $protocolo . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Não foi possível carregar este artigo no momento.');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="<?= escapar($artigo['descricao'] ?: $artigo['titulo']) ?>">

    <title><?= escapar($artigo['titulo']) ?> | RedeBrazil</title>

    <!-- CSS PRINCIPAL -->
    <link rel="stylesheet" href="../style/style.css">

    <!-- CSS DA PÁGINA DO ARTIGO -->
    <link rel="stylesheet" href="../style/artigo.css">

    <!-- FONT AWESOME -->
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
            <a href="index.html#inicio"
               class="nav__logo"
               aria-label="RedeBrazil - Início">

                <img src="../assets/logo1-branca.png" alt="RedeBrazil">

            </a>


            <!-- NAVEGAÇÃO DESKTOP -->
            <nav class="nav__links" aria-label="Navegação principal">

                <a href="index.html#inicio" class="nav__link">
                    Início
                </a>

                <a href="index.html#quem-somos" class="nav__link">
                    Quem Somos
                </a>

                <a href="index.html#servicos" class="nav__link">
                    Serviços
                </a>

                <a href="index.html#para-quem" class="nav__link">
                    Para quem
                </a>

                <a href="index.html#diferenciais" class="nav__link">
                    Diferenciais
                </a>

                <a href="blog.php" class="nav__link active">
                    Conteúdos e Dicas
                </a>

                <a href="index.html#contato" class="nav__link">
                    Contato
                </a>

                <a href="index.html#faq" class="nav__link">
                    FAQ
                </a>

            </nav>


            <!-- WHATSAPP -->
            <div class="nav__actions">

                <a
                    href="https://wa.me/5585999443180"
                    class="nav__cta"
                    target="_blank"
                    rel="noopener noreferrer"
                >

                    <i class="fa-brands fa-whatsapp"></i>

                    <span>Fale pelo WhatsApp</span>

                    <i class="fa-solid fa-arrow-up-right-from-square nav__cta-icon"></i>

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

                <!-- CABEÇALHO -->
                <div class="nav__drawer-header">

                    <a href="index.html#inicio" class="nav__logo">

                        <img src="../assets/logo1-azul.png" alt="RedeBrazil">

                    </a>

                    <button
                        class="nav__close"
                        type="button"
                        aria-label="Fechar menu"
                    >

                        <i class="fa-solid fa-xmark"></i>

                    </button>

                </div>


                <!-- INTRODUÇÃO -->
                <div class="nav__drawer-intro">

                    <span>NAVEGUE PELA REDEBRAZIL</span>

                    <p>
                        Conheça nossas soluções e encontre a estrutura ideal para o seu negócio.
                    </p>

                </div>


                <!-- LINKS -->
                <nav class="nav__mobile-links" aria-label="Navegação mobile">

                    <a href="index.html#inicio" class="nav__mobile-link">

                        <span class="nav__mobile-icon">
                            <i class="fa-solid fa-house"></i>
                        </span>

                        <span>Início</span>

                        <i class="fa-solid fa-chevron-right nav__mobile-arrow"></i>

                    </a>


                    <a href="index.html#quem-somos" class="nav__mobile-link">

                        <span class="nav__mobile-icon">
                            <i class="fa-solid fa-building"></i>
                        </span>

                        <span>Quem Somos</span>

                        <i class="fa-solid fa-chevron-right nav__mobile-arrow"></i>

                    </a>


                    <a href="index.html#servicos" class="nav__mobile-link">

                        <span class="nav__mobile-icon">
                            <i class="fa-solid fa-layer-group"></i>
                        </span>

                        <span>Serviços</span>

                        <i class="fa-solid fa-chevron-right nav__mobile-arrow"></i>

                    </a>


                    <a href="index.html#para-quem" class="nav__mobile-link">

                        <span class="nav__mobile-icon">
                            <i class="fa-solid fa-users"></i>
                        </span>

                        <span>Para quem</span>

                        <i class="fa-solid fa-chevron-right nav__mobile-arrow"></i>

                    </a>


                    <a href="index.html#diferenciais" class="nav__mobile-link">

                        <span class="nav__mobile-icon">
                            <i class="fa-solid fa-star"></i>
                        </span>

                        <span>Diferenciais</span>

                        <i class="fa-solid fa-chevron-right nav__mobile-arrow"></i>

                    </a>


                    <a href="blog.php" class="nav__mobile-link active">

                        <span class="nav__mobile-icon">
                            <i class="fa-solid fa-newspaper"></i>
                        </span>

                        <span>Conteúdos e Dicas</span>

                        <i class="fa-solid fa-chevron-right nav__mobile-arrow"></i>

                    </a>


                    <a href="index.html#contato" class="nav__mobile-link">

                        <span class="nav__mobile-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </span>

                        <span>Contato</span>

                        <i class="fa-solid fa-chevron-right nav__mobile-arrow"></i>

                    </a>


                    <a href="index.html#faq" class="nav__mobile-link">

                        <span class="nav__mobile-icon">
                            <i class="fa-solid fa-circle-question"></i>
                        </span>

                        <span>Perguntas Frequentes</span>

                        <i class="fa-solid fa-chevron-right nav__mobile-arrow"></i>

                    </a>

                </nav>


                <!-- CONTATO -->
                <div class="nav__drawer-footer">

                    <div class="nav__contact-card">

                        <div class="nav__contact-card-icon">
                            <i class="fa-solid fa-headset"></i>
                        </div>

                        <div class="nav__contact-card-content">

                            <strong>Precisa de ajuda?</strong>

                            <p>
                                Estamos prontos para atender você.
                            </p>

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

        </aside>

    </div>


    <!-- ========================================
         CONTEÚDO PRINCIPAL DO ARTIGO
    ======================================== -->

    <main class="article-page">


        <!-- CAMINHO DE NAVEGAÇÃO -->
        <div class="article-breadcrumb">

            <a href="index.html">
                Início
            </a>

            <i class="fa-solid fa-chevron-right"></i>

            <a href="blog.php">
                Conteúdos e Dicas
            </a>

            <i class="fa-solid fa-chevron-right"></i>

            <span><?= escapar($artigo['titulo']) ?></span>

        </div>


        <!-- CABEÇALHO DO ARTIGO -->
        <header class="article-header">
            <span class="article-category"><?= escapar($artigo['categoria'] ?: 'CONTEÚDOS E DICAS') ?></span>
            <h1 class="article-title"><?= escapar($artigo['titulo']) ?></h1>
            <p class="article-description"><?= escapar($artigo['descricao'] ?? '') ?></p>
            <div class="article-meta">
                <div class="article-meta__author">
                    <div class="article-meta__icon"><i class="fa-solid fa-user"></i></div>
                    <div><span>Publicado por</span><strong><?= escapar($artigo['autor'] ?: 'Equipe RedeBrazil') ?></strong></div>
                </div>
                <div class="article-meta__date"><i class="fa-regular fa-calendar"></i><span><?= escapar(dataPortugues($artigo['data_publicacao'])) ?></span></div>
                <div class="article-meta__reading"><i class="fa-regular fa-clock"></i><span><?= (int) $tempoLeitura ?> min de leitura</span></div>
            </div>
        </header>


        <!-- IMAGEM DE DESTAQUE -->
        <?php if (!empty($artigo['imagem'])): ?>
        <figure class="article-cover">
            <img src="../<?= escapar($artigo['imagem']) ?>" alt="<?= escapar($artigo['titulo']) ?>">
        </figure>
        <?php endif; ?>


        <!-- CORPO DO ARTIGO -->
        <div class="article-layout">


            <!-- CONTEÚDO -->
            <article class="article-content" id="articleContent">
                <div class="article-introduction">
                    <?= renderizarConteudo($artigo['conteudo']) ?>
                </div>
                <div class="article-share">
                    <span>Compartilhe este artigo:</span>
                    <div class="article-share__links">
                        <a href="https://wa.me/?text=<?= rawurlencode($artigo['titulo'] . ' - ' . $urlArtigo) ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartilhar no WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($urlArtigo) ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartilhar no Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= rawurlencode($urlArtigo) ?>" target="_blank" rel="noopener noreferrer" aria-label="Compartilhar no LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <button type="button" id="copyArticleLink" aria-label="Copiar link do artigo"><i class="fa-solid fa-link"></i></button>
                    </div>
                </div>
            </article>


            <!-- BARRA LATERAL -->
            <aside class="article-sidebar">


                <!-- SOBRE A REDEBRAZIL -->
                <div class="article-sidebar__card">

                    <span class="article-sidebar__eyebrow">
                        SOBRE NÓS
                    </span>

                    <h3>
                        Conheça a RedeBrazil
                    </h3>

                    <p>
                        Soluções de escritório virtual e endereço fiscal para profissionais liberais e empresas prestadoras de serviços em Fortaleza.
                    </p>

                    <a href="index.html#quem-somos">
                        Conheça nossa empresa
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>


                <!-- CTA -->
                <div class="article-sidebar__contact">

                    <div class="article-sidebar__contact-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>

                    <h3>
                        Precisa de uma estrutura para sua empresa?
                    </h3>

                    <p>
                        Converse com nossa equipe e conheça nossas soluções.
                    </p>

                    <a
                        href="https://wa.me/5585999443180"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="fa-brands fa-whatsapp"></i>
                        Fale conosco
                    </a>

                </div>


            </aside>


        </div>


        <!-- ========================================
             ARTIGOS RELACIONADOS
        ======================================== -->

        <section class="related-articles">

            <div class="related-articles__header">

                <span>CONTINUE EXPLORANDO</span>

                <h2>
                    Você também pode gostar
                </h2>

            </div>


            <div class="related-articles__grid">
                <?php if (!empty($artigosRelacionados)): ?>
                    <?php foreach ($artigosRelacionados as $relacionado): ?>
                        <article class="related-card">
                            <a href="artigo.php?slug=<?= rawurlencode($relacionado['slug']) ?>" class="related-card__image">
                                <?php if (!empty($relacionado['imagem'])): ?>
                                    <img src="../<?= escapar($relacionado['imagem']) ?>" alt="<?= escapar($relacionado['titulo']) ?>" loading="lazy">
                                <?php endif; ?>
                            </a>
                            <div class="related-card__content">
                                <span><?= escapar($relacionado['categoria'] ?: 'CONTEÚDOS E DICAS') ?></span>
                                <h3><?= escapar($relacionado['titulo']) ?></h3>
                                <a href="artigo.php?slug=<?= rawurlencode($relacionado['slug']) ?>">Ler artigo <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Em breve, novos conteúdos para você.</p>
                <?php endif; ?>
            </div>

        </section>


    </main>


    <!-- ========================================
         CTA FINAL
    ======================================== -->

    <section class="article-final-cta">

        <div class="article-final-cta__content">

            <span>
                REDEBRAZIL
            </span>

            <h2>
                Estruture seu negócio com mais
                <strong>profissionalismo e praticidade.</strong>
            </h2>

            <p>
                Conheça nossas soluções de endereço fiscal, endereço comercial e escritório virtual em Fortaleza.
            </p>

            <a
                href="https://wa.me/5585999443180"
                target="_blank"
                rel="noopener noreferrer"
            >
                <i class="fa-brands fa-whatsapp"></i>
                Fale com nossa equipe
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </section>


    <!-- ========================================
         FOOTER - REDEBRAZIL
    ======================================== -->

    <footer class="footer">

        <div class="footer__container">

            <div class="footer__grid">


                <!-- COLUNA 1 - MARCA -->
                <div class="footer__brand">

                    <a href="index.html#inicio" class="footer__logo">

                        <img
                            src="../assets/logo1-branca.png"
                            alt="REDEBRAZIL - Página inicial"
                        >

                    </a>

                    <p class="footer__description">
                        Escritório virtual e endereço fiscal em Fortaleza dedicado a profissionais liberais e empresas prestadoras de serviços.
                    </p>


                    <div class="footer__social">

                        <a
                            href="https://www.instagram.com/redebrazil_/"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Instagram da RedeBrazil"
                        >
                            <i class="fa-brands fa-instagram"></i>
                        </a>

                        <a
                            href="#"
                            aria-label="LinkedIn da RedeBrazil"
                        >
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>

                        <a
                            href="https://wa.me/5585999443180"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="WhatsApp da RedeBrazil"
                        >
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>

                    </div>

                </div>


                <!-- COLUNA 2 - NAVEGAÇÃO -->
                <div class="footer__column">

                    <h3 class="footer__title">
                        Navegação
                    </h3>

                    <nav class="footer__links">

                        <a href="index.html#inicio">Início</a>
                        <a href="index.html#quem-somos">Quem Somos</a>
                        <a href="index.html#servicos">Serviços</a>
                        <a href="index.html#para-quem">Para quem</a>
                        <a href="index.html#diferenciais">Diferenciais</a>
                        <a href="blog.php">Conteúdos e Dicas</a>

                    </nav>

                </div>


                <!-- COLUNA 3 - SERVIÇOS -->
                <div class="footer__column">

                    <h3 class="footer__title">
                        Nossos serviços
                    </h3>

                    <nav class="footer__links">

                        <a href="index.html#servicos">Endereço Fiscal</a>
                        <a href="index.html#servicos">Endereço Comercial</a>
                        <a href="index.html#servicos">Escritório Virtual</a>
                        <a href="index.html#servicos">Gestão de Correspondências</a>
                        <a href="index.html#servicos">Formalização de Empresas</a>

                    </nav>

                </div>


                <!-- COLUNA 4 - CONTATO -->
                <div class="footer__column">

                    <h3 class="footer__title">
                        Entre em contato
                    </h3>

                    <div class="footer__contact-list">

                        <a href="https://wa.me/5585999443180">
                            <i class="fa-brands fa-whatsapp"></i>
                            WhatsApp
                        </a>

                        <a href="https://www.instagram.com/redebrazil_/">
                            <i class="fa-brands fa-instagram"></i>
                            Instagram
                        </a>

                    </div>

                </div>


            </div>


            <!-- RODAPÉ INFERIOR -->
            <div class="footer__bottom-container">

                <p>
                    © 2026 RedeBrazil. Todos os direitos reservados.
                </p>

            </div>

        </div>

    </footer>


    <!-- JAVASCRIPT -->
    <script src="../script/script.js"></script>
    <script src="../script/artigo.js"></script>

</body>

</html>
