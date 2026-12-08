

/* ========================================
   MENU FLUTUANTE - REDEBRAZIL
======================================== */

const body = document.body;

const burger = document.querySelector(".nav__burger");
const close = document.querySelector(".nav__close");
const overlay = document.querySelector(".nav__overlay");
const drawer = document.querySelector(".nav__drawer");

const mobileLinks = document.querySelectorAll(".nav__mobile-link");


function toggleMenu(open) {

    body.classList.toggle("menu-open", open);

    burger.setAttribute("aria-expanded", String(open));

    burger.setAttribute(
        "aria-label",
        open ? "Fechar menu" : "Abrir menu"
    );

    drawer.setAttribute("aria-hidden", String(!open));
    drawer.inert = !open;

}


// ABRIR MENU

burger.addEventListener("click", () => {
    toggleMenu(true);
});


// FECHAR MENU

close.addEventListener("click", () => {
    toggleMenu(false);
});


// FECHAR CLICANDO FORA DO DRAWER

overlay.addEventListener("click", (event) => {

    if (event.target === overlay) {
        toggleMenu(false);
    }

});


// LINKS MOBILE

mobileLinks.forEach(link => {

    link.addEventListener("click", () => {

        mobileLinks.forEach(item => {
            item.classList.remove("active");
        });

        link.classList.add("active");

        toggleMenu(false);

    });

});


// FECHAR COM ESC

document.addEventListener("keydown", event => {

    if (event.key === "Escape") {
        toggleMenu(false);
    }

});



    /* ========================================
       FAQ - REDEBRAZIL
    ======================================== */

    const faqList = document.querySelector("#faqList");
    const faqMore = document.querySelector("#faqMore");


    if (faqList && faqMore) {

        const faqMoreText = faqMore.querySelector("span");
        const faqMoreIcon = faqMore.querySelector("i");


        // ABRIR E FECHAR PERGUNTAS

        faqList.addEventListener("click", function (event) {

            const question = event.target.closest(
                ".faq-item__question"
            );

            if (!question) return;

            const currentItem = question.closest(".faq-item");

            if (!currentItem) return;

            const isOpen = currentItem.classList.contains("active");


            // FECHAR TODAS AS PERGUNTAS

            faqList.querySelectorAll(".faq-item").forEach(item => {

                item.classList.remove("active");

                const button = item.querySelector(
                    ".faq-item__question"
                );

                button.setAttribute("aria-expanded", "false");

            });


            // ABRIR PERGUNTA SELECIONADA

            if (!isOpen) {

                currentItem.classList.add("active");

                question.setAttribute("aria-expanded", "true");

            }

        });



        // MOSTRAR E OCULTAR PERGUNTAS EXTRAS

        faqMore.addEventListener("click", function () {

            const isExpanded =
                faqMore.getAttribute("aria-expanded") === "true";


            const hiddenItems = faqList.querySelectorAll(
                ".faq-item--hidden"
            );


            if (isExpanded) {

                // OCULTAR PERGUNTAS EXTRAS

                hiddenItems.forEach(item => {

                    item.classList.remove("active");

                    const button = item.querySelector(
                        ".faq-item__question"
                    );

                    button.setAttribute("aria-expanded", "false");

                    item.hidden = true;

                });


                faqMore.setAttribute("aria-expanded", "false");

                faqMoreText.textContent =
                    "Ver todas as perguntas frequentes";


                if (faqMoreIcon) {
                    faqMoreIcon.className =
                        "fa-solid fa-arrow-right";
                }


            } else {

                // MOSTRAR PERGUNTAS EXTRAS

                hiddenItems.forEach(item => {
                    item.hidden = false;
                });


                faqMore.setAttribute("aria-expanded", "true");

                faqMoreText.textContent =
                    "Ver menos perguntas frequentes";


                if (faqMoreIcon) {
                    faqMoreIcon.className =
                        "fa-solid fa-arrow-up";
                }

            }

        });

    } else {

        console.warn("Elementos do FAQ não encontrados.");

    }


