<?php
// Carrega a conexão com o banco de dados.
require_once __DIR__ . '/config/conexao.php';

// Busca as três publicações mais recentes que estão publicadas.
try {
    $stmt = $pdo->prepare(
        "SELECT id, titulo, slug, descricao, imagem, categoria
         FROM artigos
         WHERE status = :status
         ORDER BY data_publicacao DESC, id DESC
         LIMIT 3"
    );

    $stmt->execute(['status' => 'publicado']);
    $ultimosArtigos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $erro) {
    error_log('Erro ao carregar artigos na página inicial: ' . $erro->getMessage());
    $ultimosArtigos = [];
}

// Escapa os dados antes de exibi-los no HTML.
function escaparHome($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RedeBrazil</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/scroll-trigger.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />


</head>
<body>
    <!-- ========================================
     CABEÇALHO - REDEBRAZIL
======================================== -->

<header class="site-header">

    <!-- MENU FLUTUANTE -->
    <div class="nav">

        <!-- LOGO -->
        <a href="#inicio" class="nav__logo" aria-label="RedeBrazil - Início">
            <img src="assets/logo1-branca.png" alt="RedeBrazil">
        </a>


        <!-- NAVEGAÇÃO DESKTOP -->
        <nav class="nav__links" aria-label="Navegação principal">

            <a href="#inicio" class="nav__link active">
                Início
            </a>

            <a href="#quem-somos" class="nav__link">
                Quem Somos
            </a>

            <a href="#servicos" class="nav__link">
                Serviços
            </a>

            <a href="#para-quem" class="nav__link">
                Para quem
            </a>

            <a href="#diferenciais" class="nav__link">
                Diferenciais
            </a>

            <a href="#conteudos" class="nav__link">
                Conteúdos e Dicas
            </a>

            <a href="#faq" class="nav__link">
                FAQ
            </a>

            <a href="#contato" class="nav__link">
                Contato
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

                <i class="fa-solid fa-arrow-up-right-from-square nav__cta-icon"
                   aria-hidden="true"></i>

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
                <a href="#inicio" class="nav__logo">
                    <img src="assets/logo1-azul.png" alt="RedeBrazil">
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
                <a href="#inicio" class="nav__mobile-link active">
                    <span class="nav__mobile-icon">
                        <i class="fa-solid fa-house" aria-hidden="true"></i>
                    </span>
                    <span>Início</span>
                    <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                       aria-hidden="true"></i>
                </a>
                <a href="#quem-somos" class="nav__mobile-link">
                    <span class="nav__mobile-icon">
                        <i class="fa-solid fa-building" aria-hidden="true"></i>
                    </span>
                    <span>Quem Somos</span>
                    <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                       aria-hidden="true"></i>
                </a>
                <a href="#servicos" class="nav__mobile-link">
                    <span class="nav__mobile-icon">
                        <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                    </span>
                    <span>Serviços</span>
                    <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                       aria-hidden="true"></i>
                </a>
                <a href="#para-quem" class="nav__mobile-link">
                    <span class="nav__mobile-icon">
                        <i class="fa-solid fa-users" aria-hidden="true"></i>
                    </span>
                    <span>Para quem</span>
                    <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                       aria-hidden="true"></i>
                </a>
                <a href="#diferenciais" class="nav__mobile-link">
                    <span class="nav__mobile-icon">
                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                    </span>
                    <span>Diferenciais</span>
                    <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                       aria-hidden="true"></i>
                </a>
                <a href="#conteudos" class="nav__mobile-link">
                    <span class="nav__mobile-icon">
                        <i class="fa-solid fa-newspaper" aria-hidden="true"></i>
                    </span>
                    <span>Conteúdos e Dicas</span>
                    <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                       aria-hidden="true"></i>
                </a>
                <a href="#faq" class="nav__mobile-link">
                    <span class="nav__mobile-icon">
                        <i class="fa-solid fa-circle-question" aria-hidden="true"></i>
                    </span>
                    <span>Perguntas Frequentes</span>
                    <i class="fa-solid fa-chevron-right nav__mobile-arrow"
                       aria-hidden="true"></i>
                </a>
                <a href="#contato" class="nav__mobile-link">
                    <span class="nav__mobile-icon">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                    </span>
                    <span>Contato</span>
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

    </aside>

</div>


    <!-- HERO - HOME-->


<section class="hero" id="inicio">

    <!-- Imagem de fundo -->
    <div class="hero__background">
        <img 
            src="assets/img/imagem-hero.jpg" 
            alt="Equipe profissional trabalhando em um escritório moderno"
            class="hero__image"
        >
    </div>

    <!-- Sobreposição da imagem -->
    <div class="hero__overlay"></div>

    <!-- Conteúdo principal -->
    <div class="hero__container">

        <div class="hero__content">

            <!-- Localização -->
            <div class="hero__location">
                <span class="hero__location-icon"><i class="fa-solid fa-location-dot"></i></span>
                Fortaleza - CE | Aldeota
            </div>

            <!-- Título -->
            <h1 class="hero__title">
                Estrutura empresarial
                <span class="hero__title-highlight">profissional, sem precisar</span>
                <span>de um escritório físico</span>
            </h1>

            <!-- Descrição -->
            <p class="hero__description">
                Conte com Endereço Fiscal, Endereço Comercial e Escritório Virtual em Fortaleza para formalizar seu CNPJ, receber correspondências e atender clientes com credibilidade e economia.
            </p>

            <!-- Botões -->
            <div class="hero__buttons">

                <a href="#servicos" class="hero__button hero__button--primary">
                    Conheça nossos serviços
                </a>

                <a 
                    href="https://wa.me/5585999999999" 
                    class="hero__button hero__button--whatsapp"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <span class="hero__whatsapp-icon"><i class="fa-brands fa-whatsapp"></i></span>
                    Solicitar atendimento via WhatsApp
                </a>

            </div>

        </div>

    </div>

</section>


<!-- ========================================
     SEÇÃO QUEM SOMOS - REDEBRAZIL
======================================== -->

<section class="about" id="quem-somos">

    <div class="about__container">

        <!-- CONTEÚDO INSTITUCIONAL -->
        <div class="about__content">

            <span class="about__eyebrow">
                SOBRE A REDEBRAZIL
            </span>

            <h2 class="about__title">
                Base sólida em Fortaleza
                <span>para quem presta serviços</span>
            </h2>

            <div class="about__description">

                <p>
                    A REDEBRAZIL é uma empresa especializada em escritório virtual e domicílio fiscal localizada em Fortaleza. Nossa estrutura foi pensada para profissionais liberais, autônomos e empresas prestadoras de serviços que precisam de regularidade jurídica e imagem corporativa sem arcar com os custos fixos de uma sala comercial própria.
                </p>

                <p>
                    Atuamos exclusivamente com negócios de serviços, consultoria e atividades intelectuais não atendemos operações de comércio ou revenda de mercadorias físicas, o que garante foco total nas exigências do seu segmento.
                </p>

            </div>

            <!-- LINK -->
            <a href="#servicos" class="about__link">
                Conheça nossa história e valores
                <span class="about__link-icon">→</span>
            </a>

        </div>

        <!-- IMAGEM -->
        <div class="about__image-wrapper">

            <img
                src="assets/img/quem-somos.jpg"
                alt="Profissionais em reunião de trabalho no escritório da RedeBrazil"
                class="about__image"
                loading="lazy"
            >

        </div>

    </div>

</section>


<!-- ========================================
     SEÇÃO SERVIÇOS - REDEBRAZIL
======================================== -->

<section class="services" id="servicos">

    <div class="services__container">

        <!-- CABEÇALHO DA SEÇÃO -->
        <div class="services__header">

            <span class="services__eyebrow">
                NOSSOS SERVIÇOS
            </span>

            <h2 class="services__title">
                Soluções completas para
                <span>estruturar sua empresa</span>
            </h2>

            <p class="services__subtitle">
                Escolha os serviços ideais para o momento do seu negócio e conte com suporte ágil do início ao fim.
            </p>

        </div>

        <!-- GRID DE SERVIÇOS -->
        <div class="services__grid">

            <!-- CARD 1 - ENDEREÇO FISCAL -->
            <article class="service-card">

                <div class="service-card__icon">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>

                <h3 class="service-card__title">
                    Endereço Fiscal
                </h3>

                <p class="service-card__description">
                    Endereço válido em Fortaleza para abertura ou alteração do seu CNPJ, com documentação regularizada para Junta Comercial, Receita Federal e Prefeitura.
                </p>

                <a href="#contato" class="service-card__link">
                    Saiba mais
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </article>


            <!-- CARD 2 - ENDEREÇO COMERCIAL -->
            <article class="service-card">

                <div class="service-card__icon">
                    <i class="fa-solid fa-briefcase"></i>
                </div>

                <h3 class="service-card__title">
                    Endereço Comercial
                </h3>

                <p class="service-card__description">
                    Utilize um endereço corporativo de prestígio em cartões, propostas, site e contratos, preservando a privacidade do seu endereço residencial.
                </p>

                <a href="#contato" class="service-card__link">
                    Saiba mais
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </article>


            <!-- CARD 3 - ESCRITÓRIO VIRTUAL -->
            <article class="service-card">

                <div class="service-card__icon">
                    <i class="fa-solid fa-laptop"></i>
                </div>

                <h3 class="service-card__title">
                    Escritório Virtual
                </h3>

                <p class="service-card__description">
                    Solução integrada com endereço fiscal, comercial e suporte de atendimento para você trabalhar de qualquer lugar com estrutura empresarial.
                </p>

                <a href="#contato" class="service-card__link">
                    Saiba mais
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </article>


            <!-- CARD 4 - GESTÃO DE CORRESPONDÊNCIAS -->
            <article class="service-card">

                <div class="service-card__icon">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>

                <h3 class="service-card__title">
                    Gestão de Correspondências
                </h3>

                <p class="service-card__description">
                    Recebimento organizado de cartas, notificações oficiais e documentos em horário comercial, com aviso imediato para retirada ou envio.
                </p>

                <a href="#contato" class="service-card__link">
                    Saiba mais
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </article>


            <!-- CARD 5 - ABERTURA E FORMALIZAÇÃO -->
            <article class="service-card">

                <div class="service-card__icon">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>

                <h3 class="service-card__title">
                    Abertura e Formalização de Empresas
                </h3>

                <p class="service-card__description">
                    Orientação prática para quem está tirando o CNPJ do papel ou migrando para um formato empresarial mais adequado à prestação de serviços.
                </p>

                <a href="#contato" class="service-card__link">
                    Saiba mais
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </article>

        </div>

    </div>

</section>


<!-- ========================================
     SEÇÃO PARA QUEM - REDEBRAZIL
======================================== -->

<section class="audience" id="para-quem">

    <div class="audience__container">

        <!-- CABEÇALHO DA SEÇÃO -->
        <div class="audience__header">

            <span class="audience__eyebrow">
                PARA QUEM
            </span>

            <h2 class="audience__title">
                Para quem são nossas soluções?
            </h2>

            <p class="audience__subtitle">
                Estrutura sob medida para profissionais liberais e empresas prestadoras de serviços
                (não atendemos comércio ou revenda de produtos físicos).
            </p>

        </div>

        <!-- GRID DE PÚBLICOS -->
        <div class="audience__grid">

            <!-- CARD 1 -->
            <article class="audience-card">

                <div class="audience-card__icon">
                    <i class="fa-solid fa-user-tie"></i>
                </div>

                <h3 class="audience-card__title">
                    Profissionais liberais e autônomos
                </h3>

            </article>


            <!-- CARD 2 -->
            <article class="audience-card">

                <div class="audience-card__icon">
                    <i class="fa-solid fa-briefcase"></i>
                </div>

                <h3 class="audience-card__title">
                    Empresas prestadoras de serviços
                </h3>

            </article>


            <!-- CARD 3 -->
            <article class="audience-card">

                <div class="audience-card__icon">
                    <i class="fa-solid fa-file-signature"></i>
                </div>

                <h3 class="audience-card__title">
                    Consultorias e assessorias
                </h3>

            </article>


            <!-- CARD 4 -->
            <article class="audience-card">

                <div class="audience-card__icon">
                    <i class="fa-solid fa-gavel"></i>
                </div>

                <h3 class="audience-card__title">
                    Escritórios de advocacia
                </h3>

            </article>


            <!-- CARD 5 -->
            <article class="audience-card">

                <div class="audience-card__icon">
                    <i class="fa-solid fa-calculator"></i>
                </div>

                <h3 class="audience-card__title">
                    Escritórios de contabilidade
                </h3>

            </article>


            <!-- CARD 6 -->
            <article class="audience-card">

                <div class="audience-card__icon">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>

                <h3 class="audience-card__title">
                    Agências de marketing
                </h3>

            </article>


            <!-- CARD 7 -->
            <article class="audience-card">

                <div class="audience-card__icon">
                    <i class="fa-solid fa-laptop-code"></i>
                </div>

                <h3 class="audience-card__title">
                    Empresas de tecnologia
                </h3>

            </article>


            <!-- CARD 8 -->
            <article class="audience-card">

                <div class="audience-card__icon">
                    <i class="fa-solid fa-compass-drafting"></i>
                </div>

                <h3 class="audience-card__title">
                    Engenharia e arquitetura
                </h3>

            </article>


            <!-- CARD 9 -->
            <article class="audience-card">

                <div class="audience-card__icon">
                    <i class="fa-solid fa-briefcase-medical"></i>
                </div>

                <h3 class="audience-card__title">
                    Clínicas e serviços especializados
                </h3>

            </article>


            <!-- CARD 10 -->
            <article class="audience-card">

                <div class="audience-card__icon">
                    <i class="fa-solid fa-rocket"></i>
                </div>

                <h3 class="audience-card__title">
                    Empreendedores em formalização
                </h3>

            </article>

        </div>

    </div>

</section>


<!-- ========================================
     SEÇÃO DIFERENCIAIS - REDEBRAZIL
======================================== -->

<section class="differentials" id="diferenciais">

    <div class="differentials__container">

        <!-- CABEÇALHO DA SEÇÃO -->
        <div class="differentials__header">

            <span class="differentials__eyebrow">
                DIFERENCIAIS
            </span>

            <h2 class="differentials__title">
                Por que escolher a REDEBRAZIL?
            </h2>

        </div>


        <!-- GRID DE DIFERENCIAIS -->
        <div class="differentials__grid">


            <!-- CARD 1 - PRATICIDADE -->
            <article class="differential-card">

                <div class="differential-card__header">

                    <div class="differential-card__icon">
                        <i class="fa-solid fa-bolt"></i>
                    </div>

                    <h3 class="differential-card__title">
                        Praticidade
                    </h3>

                </div>

                <p class="differential-card__description">
                    Contratação ágil e documentação pronta para agilizar seu registro na Junta Comercial e Prefeitura.
                </p>

            </article>


            <!-- CARD 2 - ECONOMIA -->
            <article class="differential-card">

                <div class="differential-card__header">

                    <div class="differential-card__icon">
                        <i class="fa-solid fa-piggy-bank"></i>
                    </div>

                    <h3 class="differential-card__title">
                        Economia
                    </h3>

                </div>

                <p class="differential-card__description">
                    Elimine despesas fixas com aluguel de sala, condomínio, IPTU, energia e recepção presencial.
                </p>

            </article>


            <!-- CARD 3 - FLEXIBILIDADE -->
            <article class="differential-card">

                <div class="differential-card__header">

                    <div class="differential-card__icon">
                        <i class="fa-solid fa-right-left"></i>
                    </div>

                    <h3 class="differential-card__title">
                        Flexibilidade
                    </h3>

                </div>

                <p class="differential-card__description">
                    Trabalhe de onde preferir em casa, no cliente ou em viagem mantendo sua sede oficial em Fortaleza.
                </p>

            </article>


            <!-- CARD 4 - PROFISSIONALISMO -->
            <article class="differential-card">

                <div class="differential-card__header">

                    <div class="differential-card__icon">
                        <i class="fa-solid fa-stopwatch"></i>
                    </div>

                    <h3 class="differential-card__title">
                        Profissionalismo
                    </h3>

                </div>

                <p class="differential-card__description">
                    Transmita solidez em propostas, notas fiscais e contratos com um endereço corporativo reconhecido.
                </p>

            </article>


            <!-- CARD 5 - SUPORTE -->
            <article class="differential-card">

                <div class="differential-card__header">

                    <div class="differential-card__icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>

                    <h3 class="differential-card__title">
                        Suporte
                    </h3>

                </div>

                <p class="differential-card__description">
                    Atendimento humano e direto em Fortaleza para tirar dúvidas e notificar suas correspondências.
                </p>

            </article>


            <!-- CARD 6 - SOLUÇÕES INTEGRADAS -->
            <article class="differential-card">

                <div class="differential-card__header">

                    <div class="differential-card__icon">
                        <i class="fa-solid fa-network-wired"></i>
                    </div>

                    <h3 class="differential-card__title">
                        Soluções integradas
                    </h3>

                </div>

                <p class="differential-card__description">
                    Reúna endereço fiscal, comercial, gestão postal e apoio na formalização em um único parceiro.
                </p>

            </article>


        </div>

    </div>

</section>



<!-- ========================================
     SEÇÃO BLOG - REDEBRAZIL
======================================== -->

<section class="blog" id="conteudos">

    <div class="blog__container">

        <!-- CABEÇALHO DA SEÇÃO -->
        <div class="blog__header">

            <div class="blog__header-content">

                <span class="blog__eyebrow">
                    CONTEÚDOS E DICAS
                </span>

                <h2 class="blog__title">
                    Artigos para estruturar seu negócio
                </h2>

            </div>

            <a href="public/blog.php" class="blog__all-link">
                Ver todos os conteúdos
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

        <!-- GRID COM AS TRÊS PUBLICAÇÕES MAIS RECENTES -->
        <div class="blog__grid">

            <?php if (!empty($ultimosArtigos)): ?>

                <?php foreach ($ultimosArtigos as $artigo): ?>
                    <?php
                        $linkArtigo = 'public/artigo.php?slug=' . rawurlencode($artigo['slug']);
                        $imagemArtigo = !empty($artigo['imagem'])
                            ? $artigo['imagem']
                            : 'assets/img/imagem-hero.jpg';
                    ?>

                    <article class="blog-card" data-post-id="<?= (int) $artigo['id'] ?>">

                        <!-- IMAGEM -->
                        <a href="<?= escaparHome($linkArtigo) ?>" class="blog-card__image">
                            <img
                                src="<?= escaparHome($imagemArtigo) ?>"
                                alt="<?= escaparHome($artigo['titulo']) ?>"
                                loading="lazy"
                            >
                        </a>

                        <!-- CONTEÚDO -->
                        <div class="blog-card__content">

                            <span class="blog-card__category">
                                <?= escaparHome($artigo['categoria']) ?>
                            </span>

                            <h3 class="blog-card__title">
                                <a href="<?= escaparHome($linkArtigo) ?>">
                                    <?= escaparHome($artigo['titulo']) ?>
                                </a>
                            </h3>

                            <p class="blog-card__description">
                                <?= escaparHome($artigo['descricao']) ?>
                            </p>

                            <a href="<?= escaparHome($linkArtigo) ?>" class="blog-card__link">
                                Ler artigo
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="blog__empty">
                    Em breve, publicaremos novos conteúdos e dicas para você.
                </p>

            <?php endif; ?>

        </div>

    </div>

</section>


<!-- ========================================
     SEÇÃO FAQ - REDEBRAZIL
======================================== -->

<section class="faq" id="faq">

    <div class="faq__container">

        <!-- CABEÇALHO -->
        <div class="faq__header">

            <span class="faq__eyebrow">
                PERGUNTAS FREQUENTES
            </span>

            <h2 class="faq__title">
                Tire suas principais dúvidas
            </h2>

        </div>


        <!-- LISTA DE PERGUNTAS -->
        <div class="faq__list" id="faqList">


            <!-- PERGUNTA 1 -->
            <article class="faq-item active">

                <button class="faq-item__question"
                        type="button"
                        aria-expanded="true">

                    <span>
                        A REDEBRAZIL atende empresas de comércio ou venda de produtos?
                    </span>

                    <i class="fa-solid fa-chevron-down"></i>

                </button>

                <div class="faq-item__answer">

                    <div class="faq-item__answer-content">

                        <p>
                            Não. Nossas soluções são exclusivas para profissionais liberais,
                            autônomos e empresas prestadoras de serviços (como consultorias,
                            advocacia, contabilidade, tecnologia, marketing, engenharia,
                            arquitetura e clínicas). Não atendemos comércio, varejo ou
                            operações com estoque físico.
                        </p>

                    </div>

                </div>

            </article>


            <!-- PERGUNTA 2 -->
            <article class="faq-item">

                <button class="faq-item__question"
                        type="button"
                        aria-expanded="false">

                    <span>
                        Posso registrar meu CNPJ no Endereço Fiscal da REDEBRAZIL?
                    </span>

                    <i class="fa-solid fa-chevron-down"></i>

                </button>

                <div class="faq-item__answer">

                    <div class="faq-item__answer-content">

                        <p>
                            Sim! Você pode utilizar nosso endereço fiscal para registrar
                            seu CNPJ, conforme as condições de atendimento e as exigências
                            aplicáveis à sua atividade empresarial.
                        </p>

                    </div>

                </div>

            </article>


            <!-- PERGUNTA 3 -->
            <article class="faq-item">

                <button class="faq-item__question"
                        type="button"
                        aria-expanded="false">

                    <span>
                        Como funciona a gestão de correspondências?
                    </span>

                    <i class="fa-solid fa-chevron-down"></i>

                </button>

                <div class="faq-item__answer">

                    <div class="faq-item__answer-content">

                        <p>
                            Recebemos suas correspondências no endereço contratado,
                            organizamos os recebimentos e realizamos as notificações
                            para que você saiba quando houver uma entrega em seu nome.
                        </p>

                    </div>

                </div>

            </article>


            <!-- PERGUNTA 4 -->
            <article class="faq-item">

                <button class="faq-item__question"
                        type="button"
                        aria-expanded="false">

                    <span>
                        Em quanto tempo posso começar a utilizar o serviço?
                    </span>

                    <i class="fa-solid fa-chevron-down"></i>

                </button>

                <div class="faq-item__answer">

                    <div class="faq-item__answer-content">

                        <p>
                            O prazo depende do serviço contratado e da conclusão
                            dos procedimentos de cadastro e contratação. Entre em
                            contato com nossa equipe para conhecer os prazos.
                        </p>

                    </div>

                </div>

            </article>


            <!-- =================================
                 PERGUNTAS EXTRAS
                 INICIALMENTE OCULTAS
            ================================== -->


            <!-- PERGUNTA 5 -->
            <article class="faq-item faq-item--hidden" hidden>

                <button class="faq-item__question"
                        type="button"
                        aria-expanded="false">

                    <span>
                        Qual a diferença entre Endereço Fiscal e Endereço Comercial?
                    </span>

                    <i class="fa-solid fa-chevron-down"></i>

                </button>

                <div class="faq-item__answer">

                    <div class="faq-item__answer-content">

                        <p>
                            O Endereço Fiscal é utilizado para fins de registro
                            empresarial e cadastro do CNPJ. Já o Endereço Comercial
                            permite utilizar um endereço profissional para identificar
                            sua empresa perante clientes e parceiros.
                        </p>

                    </div>

                </div>

            </article>


            <!-- PERGUNTA 6 -->
            <article class="faq-item faq-item--hidden" hidden>

                <button class="faq-item__question"
                        type="button"
                        aria-expanded="false">

                    <span>
                        Posso utilizar o endereço da REDEBRAZIL em cartões e sites?
                    </span>

                    <i class="fa-solid fa-chevron-down"></i>

                </button>

                <div class="faq-item__answer">

                    <div class="faq-item__answer-content">

                        <p>
                            Sim, conforme a modalidade contratada, você poderá
                            utilizar o endereço profissional nos canais de
                            comunicação e materiais institucionais da sua empresa.
                        </p>

                    </div>

                </div>

            </article>


            <!-- PERGUNTA 7 -->
            <article class="faq-item faq-item--hidden" hidden>

                <button class="faq-item__question"
                        type="button"
                        aria-expanded="false">

                    <span>
                        A REDEBRAZIL oferece atendimento presencial?
                    </span>

                    <i class="fa-solid fa-chevron-down"></i>

                </button>

                <div class="faq-item__answer">

                    <div class="faq-item__answer-content">

                        <p>
                            Oferecemos soluções de estrutura empresarial e endereço
                            profissional. A disponibilidade de atendimento presencial
                            depende do serviço contratado.
                        </p>

                    </div>

                </div>

            </article>


            <!-- PERGUNTA 8 -->
            <article class="faq-item faq-item--hidden" hidden>

                <button class="faq-item__question"
                        type="button"
                        aria-expanded="false">

                    <span>
                        Como posso contratar os serviços da REDEBRAZIL?
                    </span>

                    <i class="fa-solid fa-chevron-down"></i>

                </button>

                <div class="faq-item__answer">

                    <div class="faq-item__answer-content">

                        <p>
                            Você pode entrar em contato com nossa equipe pelo
                            WhatsApp para conhecer as soluções disponíveis,
                            esclarecer dúvidas e solicitar uma proposta.
                        </p>

                    </div>

                </div>

            </article>


        </div>


        <!-- BOTÃO VER TODAS -->
        <button class="faq__more" id="faqMore" type="button" aria-expanded="false">

            <span>Ver todas as perguntas frequentes</span>

            <i class="fa-solid fa-arrow-right"></i>

        </button>


    </div>

</section>


<!-- ========================================
     CTA - CHAMADA PARA AÇÃO
======================================== -->

<section class="cta-final" id="contato">

    <div class="cta-final__container">

        <div class="cta-final__content">

            <span class="cta-final__eyebrow">
                VAMOS ESTRUTURAR SEU NEGÓCIO?
            </span>

            <h2 class="cta-final__title">
                Precisa de uma solução
                <span>para estruturar seu negócio?</span>
            </h2>

            <p class="cta-final__description">
                Fale com a REDEBRAZIL e encontre a solução
                ideal para sua empresa.
            </p>

            <a
                href="https://wa.me/5585999443180"
                class="cta-final__button"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Fale com a REDEBRAZIL pelo WhatsApp"
            >
                <i class="fa-brands fa-whatsapp"></i>
                Fale pelo WhatsApp
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


<!-- ========================================
     FOOTER - REDEBRAZIL
======================================== -->

<footer class="footer">

    <div class="footer__container">

        <div class="footer__grid">


            <!-- COLUNA 1 - INSTITUCIONAL -->

            <div class="footer__brand">

                <a href="#inicio" class="footer__logo">
                    <img
                        src="assets/logo1-branca.png"
                        alt="REDEBRAZIL - Página inicial"
                    >
                </a>

                <p class="footer__description">
                    Escritório virtual e endereço fiscal em
                    Fortaleza dedicado a profissionais liberais
                    e empresas prestadoras de serviços.
                </p>


                <!-- REDES SOCIAIS -->

                <div class="footer__social">

                    <a
                        href="https://www.instagram.com/redebrazil_/"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram da REDEBRAZIL"
                    >
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                    <a
                        href="https://www.linkedin.com/company/redebrazil/"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="LinkedIn da REDEBRAZIL"
                    >
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>

                    <a
                        href="https://wa.me/5585999443180"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp da REDEBRAZIL"
                    >
                        <i class="fa-brands fa-whatsapp"></i></i>
                    </a>

                </div>

            </div>



            <!-- COLUNA 2 - LINKS RÁPIDOS -->

            <div class="footer__column">

                <h3 class="footer__title">
                    Links Rápidos
                </h3>

                <nav class="footer__links" aria-label="Links rápidos">

                    <a href="#inicio">Início</a>

                    <a href="#quem-somos">Quem Somos</a>

                    <a href="#para-quem">Para Quem</a>

                    <a href="#conteudos">Conteúdos e Dicas</a>

                    <a href="#faq">Perguntas Frequentes</a>

                    <a href="#contato">Contato</a>

                </nav>

            </div>



            <!-- COLUNA 3 - SERVIÇOS -->

            <div class="footer__column">

                <h3 class="footer__title">
                    Nossos Serviços
                </h3>

                <nav class="footer__links" aria-label="Nossos serviços">

                    <a href="#servicos">Endereço Fiscal</a>

                    <a href="#servicos">Endereço Comercial</a>

                    <a href="#servicos">Escritório Virtual</a>

                    <a href="#servicos">Gestão de Correspondências</a>

                    <a href="#servicos">Abertura e Formalização</a>

                </nav>

            </div>



            <!-- COLUNA 4 - CONTATO -->

            <div class="footer__column footer__contact">

                <h3 class="footer__title">
                    Contato
                </h3>

                <div class="footer__contact-list">


                    <!-- WHATSAPP -->

                    <a
                        href="https://wa.me/5585999443180"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="fa-brands fa-whatsapp"></i>

                        <span>
                            WhatsApp: (85) 99944-3180
                        </span>
                    </a>


                    <!-- TELEFONE -->

                    <a href="tel:+5585999443180">

                        <i class="fa-solid fa-phone"></i>

                        <span>
                            Telefone: (85) 99944-3180
                        </span>

                    </a>


                    <!-- E-MAIL -->

                    <a href="mailto:atendimento@redebrazil.com.br">

                        <i class="fa-solid fa-envelope"></i>

                        <span>
                            atendimento@redebrazil.com.br
                        </span>

                    </a>


                    <!-- ENDEREÇO -->

                    <a
                        href="https://maps.app.goo.gl/wKiX5TmF7XGKeGmLA"
                        target="_blank"
                        rel="noopener noreferrer"
                    >

                        <i class="fa-solid fa-location-dot"></i>

                        <span>
                            Rua João Carvalho, 800 —
                            Aldeota, Sala 1009, FortalezaCE
                        </span>

                    </a>

                </div>

            </div>


        </div>

    </div>



    <!-- ========================================
         RODAPÉ INFERIOR
    ======================================== -->

    <div class="footer__bottom">

        <div class="footer__bottom-container">

            <p class="footer__copyright">
                © 2026 REDEBRAZIL. Todos os direitos reservados.
            </p>

            <div class="footer__security">

                <i class="fa-solid fa-lock"></i>

                <span>
                    Site seguro protegido com certificado SSL.
                </span>

            </div>

        </div>

    </div>

</footer>

    <script src="script/script.js"></script>
    <script src="script/scroll-trigger.js"></script>
</body>
</html>