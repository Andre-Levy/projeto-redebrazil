
document.addEventListener("DOMContentLoaded", () => {

    // ELEMENTOS DA PÁGINA
    const blogGrid = document.querySelector("#blogGrid");
    const searchForm = document.querySelector("#blogSearchForm");
    const searchInput = document.querySelector("#blogSearchInput");
    const sortSelect = document.querySelector("#blogSort");
    const emptyMessage = document.querySelector("#blogEmpty");
    const pagination = document.querySelector("#blogPagination");

    const cards = blogGrid
        ? Array.from(blogGrid.querySelectorAll(".blog-card"))
        : [];

    const categoryButtons = document.querySelectorAll(
        "button[data-category], a[data-category]"
    );

    // CONFIGURAÇÃO DA PAGINAÇÃO
    const ARTICLES_PER_PAGE = 6;
    let currentPage = 1;

    // ESTADO DOS FILTROS
    let selectedCategory = "todos";
    let searchTerm = "";

    // REMOVE ACENTOS E PADRONIZA O TEXTO
    function normalizeText(text) {
        return text
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .trim();
    }

    // ATUALIZA O ESTILO DOS BOTÕES DE CATEGORIA
    function updateCategoryButtons() {
        categoryButtons.forEach((button) => {
            const buttonCategory = button.dataset.category;
            const isActive = buttonCategory === selectedCategory;

            button.classList.toggle("active", isActive);
            button.setAttribute("aria-pressed", String(isActive));
        });
    }

    // CRIA OS BOTÕES DA PAGINAÇÃO
    function renderPagination(totalPages) {
        if (!pagination) return;

        pagination.innerHTML = "";

        // Não mostra paginação se existir apenas uma página
        if (totalPages <= 1) {
            pagination.style.display = "none";
            return;
        }

        pagination.style.display = "";

        // BOTÃO ANTERIOR
        const previousButton = document.createElement("button");

        previousButton.type = "button";
        previousButton.className = "blog-pagination__arrow";
        previousButton.setAttribute("aria-label", "Página anterior");
        previousButton.innerHTML =
            '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i>';

        previousButton.disabled = currentPage === 1;

        previousButton.addEventListener("click", () => {
            if (currentPage > 1) {
                currentPage--;
                updateBlog();
            }
        });

        pagination.appendChild(previousButton);

        // NÚMEROS DAS PÁGINAS
        for (let page = 1; page <= totalPages; page++) {
            const pageButton = document.createElement("button");

            pageButton.type = "button";
            pageButton.className = "blog-pagination__number";
            pageButton.textContent = page;

            if (page === currentPage) {
                pageButton.classList.add("active");
                pageButton.setAttribute("aria-current", "page");
            }

            pageButton.addEventListener("click", () => {
                currentPage = page;
                updateBlog();
            });

            pagination.appendChild(pageButton);
        }

        // BOTÃO PRÓXIMO
        const nextButton = document.createElement("button");

        nextButton.type = "button";
        nextButton.className = "blog-pagination__arrow";
        nextButton.setAttribute("aria-label", "Próxima página");
        nextButton.innerHTML =
            '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>';

        nextButton.disabled = currentPage === totalPages;

        nextButton.addEventListener("click", () => {
            if (currentPage < totalPages) {
                currentPage++;
                updateBlog();
            }
        });

        pagination.appendChild(nextButton);
    }

    // FILTRA, ORDENA E PAGINA OS ARTIGOS
    function updateBlog() {
        if (!blogGrid) return;

        const visibleCards = [];

        // FILTROS
        cards.forEach((card) => {
            const category = card.dataset.category || "";
            const title = card.dataset.title || "";
            const content = card.textContent || "";

            const matchesCategory =
                selectedCategory === "todos" ||
                category === selectedCategory;

            const searchableText = normalizeText(
                `${title} ${content}`
            );

            const matchesSearch = searchableText.includes(
                normalizeText(searchTerm)
            );

            if (matchesCategory && matchesSearch) {
                visibleCards.push(card);
            }
        });

        // ORDENAÇÃO
        const sortValue = sortSelect ? sortSelect.value : "recentes";

        visibleCards.sort((a, b) => {
            if (sortValue === "antigos") {
                return new Date(a.dataset.date) - new Date(b.dataset.date);
            }

            if (sortValue === "alfabetica") {
                const titleA = normalizeText(a.dataset.title || "");
                const titleB = normalizeText(b.dataset.title || "");

                return titleA.localeCompare(titleB);
            }

            return new Date(b.dataset.date) - new Date(a.dataset.date);
        });

        // CALCULA A QUANTIDADE DE PÁGINAS
        const totalPages = Math.ceil(
            visibleCards.length / ARTICLES_PER_PAGE
        );

        // Garante que a página atual continue válida
        if (currentPage > totalPages) {
            currentPage = Math.max(1, totalPages);
        }

        // DEFINE QUAIS ARTIGOS SERÃO EXIBIDOS
        const startIndex = (currentPage - 1) * ARTICLES_PER_PAGE;
        const endIndex = startIndex + ARTICLES_PER_PAGE;

        const pageCards = visibleCards.slice(startIndex, endIndex);

        // ESCONDE TODOS OS ARTIGOS ANTES DE EXIBIR OS RESULTADOS
        cards.forEach((card) => {
            card.style.display = "none";
        });

        // REORGANIZA OS ARTIGOS FILTRADOS
        visibleCards.forEach((card) => {
            blogGrid.appendChild(card);
        });

        // MOSTRA SOMENTE OS ARTIGOS DA PÁGINA ATUAL
        pageCards.forEach((card) => {
            card.style.display = "";
        });

        // MENSAGEM QUANDO NÃO HOUVER RESULTADOS
        if (emptyMessage) {
            emptyMessage.style.display =
                visibleCards.length === 0 ? "block" : "none";
        }

        // ATUALIZA A PAGINAÇÃO
        renderPagination(totalPages);
    }

    // CLIQUE NOS FILTROS DE CATEGORIA
        categoryButtons.forEach((button) => {
        button.addEventListener("click", (event) => {
        event.preventDefault();

        selectedCategory = button.dataset.category || "todos";
        currentPage = 1;

        updateCategoryButtons();
        updateBlog();

        // ROLA AUTOMATICAMENTE ATÉ OS ARTIGOS
        const articlesSection = document.querySelector("#blogGrid");

        if (articlesSection) {
            articlesSection.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        }
    });
});

    // PESQUISA
    if (searchForm) {
        searchForm.addEventListener("submit", (event) => {
            event.preventDefault();

            searchTerm = searchInput ? searchInput.value : "";
            currentPage = 1;

            updateBlog();

            const articlesSection = document.querySelector("#blogGrid");

            if (articlesSection) {
                articlesSection.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
            }
        });
    }

    // ORDENAÇÃO
    if (sortSelect) {
        sortSelect.addEventListener("change", () => {
            currentPage = 1;
            updateBlog();
        });
    }

    // INICIALIZA A PÁGINA
    updateCategoryButtons();
    updateBlog();

});
