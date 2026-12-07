
/* ========================================
   MENU BURGER - REDEBRAZIL
======================================== */

document.addEventListener("DOMContentLoaded", function () {

    const body = document.body;
    const burger = document.querySelector(".burger");
    const close = document.querySelector(".close");
    const overlay = document.querySelector(".overlay");
    const items = document.querySelectorAll(".item");


    // ABRIR E FECHAR MENU

    function toggle(open) {
        body.classList.toggle("open", open);
    }


    if (burger) {
        burger.addEventListener("click", () => toggle(true));
    }

    if (close) {
        close.addEventListener("click", () => toggle(false));
    }


    // FECHAR AO CLICAR FORA DO DRAWER

    if (overlay) {
        overlay.addEventListener("click", (event) => {

            if (event.target === overlay) {
                toggle(false);
            }

        });
    }


    // SELECIONAR ITEM DO MENU

    items.forEach(item => {

        item.addEventListener("click", () => {

            items.forEach(i => {
                i.classList.remove("active");
            });

            item.classList.add("active");

            toggle(false);

        });

    });


    // FECHAR COM ESC

    document.addEventListener("keydown", e => {

        if (e.key === "Escape") {
            toggle(false);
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

});
