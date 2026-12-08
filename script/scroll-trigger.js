
/* =========================================
   REDEBRAZIL — SCROLL TRIGGER
========================================= */

document.addEventListener("DOMContentLoaded", () => {

    // Verifica suporte às animações
    if (
        !("IntersectionObserver" in window) ||
        window.matchMedia("(prefers-reduced-motion: reduce)").matches
    ) {
        return;
    }

    // Elementos que receberão animação
    const revealElements = [

        // HERO
        ".hero__location",
        ".hero__title",
        ".hero__description",
        ".hero__buttons",

        // QUEM SOMOS
        ".about__content",
        ".about__image-wrapper",

        // SERVIÇOS
        ".services__header",
        ".service-card",

        // PARA QUEM
        ".audience__header",
        ".audience-card",

        // DIFERENCIAIS
        ".differentials__header",
        ".differential-card",

        // BLOG
        ".blog__header",
        ".blog-card",

        // FAQ
        ".faq__header",
        ".faq-item",
        ".faq__more",

        // CTA FINAL
        ".cta-final__content",

        // FOOTER
        ".footer__brand",
        ".footer__column",
        ".footer__bottom-container"

    ].join(",");


    // Seleciona os elementos existentes no HTML
    const elements = document.querySelectorAll(revealElements);


    // Prepara as animações
    elements.forEach((element) => {

        element.classList.add("scroll-reveal");

    });


    // Animações especiais de Quem Somos
    const aboutContent = document.querySelector(".about__content");
    const aboutImage = document.querySelector(".about__image-wrapper");

    if (aboutContent) {
        aboutContent.classList.add("reveal-left");
    }

    if (aboutImage) {
        aboutImage.classList.add("reveal-right");
    }


    // Animação sequencial dos cards
    const staggerGroups = [
        ".services__grid",
        ".audience__grid",
        ".differentials__grid",
        ".blog__grid"
    ];

    staggerGroups.forEach((groupSelector) => {

        const group = document.querySelector(groupSelector);

        if (!group) return;

        const cards = group.querySelectorAll(
            ".service-card, .audience-card, .differential-card, .blog-card"
        );

        cards.forEach((card, index) => {

            const delay = Math.min(index * 120, 600);

            card.style.setProperty(
                "--reveal-delay",
                `${delay}ms`
            );

        });

    });


    // Configuração do observador
    const observer = new IntersectionObserver((entries) => {

        entries.forEach((entry) => {

            if (entry.isIntersecting) {

                entry.target.classList.add("is-visible");

                // Anima apenas uma vez
                observer.unobserve(entry.target);

            }

        });

    }, {

        threshold: 0.12,

        rootMargin: "0px 0px -45px 0px"

    });


    // Observa todos os elementos
    elements.forEach((element) => {

        observer.observe(element);

    });

});
