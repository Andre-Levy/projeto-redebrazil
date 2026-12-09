
document.addEventListener("DOMContentLoaded", () => {
    // ELEMENTOS DA PÁGINA
    const blogGrid = document.querySelector("#blogGrid");
    const searchForm = document.querySelector("#blogSearchForm");
    const searchInput = document.querySelector("#blogSearchInput");
    const sortSelect = document.querySelector("#blogSort");
    const emptyMessage = document.querySelector("#blogEmpty");

    const cards = blogGrid
        ? Array.from(blogGrid.querySelectorAll(".blog-card"))
        : [];

    const categoryButtons = document.querySelectorAll(
        "button[data-category], a[data-category]"
    );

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

    // FILTRA E ORDENA OS ARTIGOS
    function updateBlog() {
        if (!blogGrid) return;

        const visibleCards = [];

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

            const isVisible = matchesCategory && matchesSearch;

            card.style.display = isVisible ? "" : "none";

            if (isVisible) {
                visibleCards.push(card);
            }
        });

        // ORDENA OS ARTIGOS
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

            // PADRÃO: MAIS RECENTES PRIMEIRO
            return new Date(b.dataset.date) - new Date(a.dataset.date);
        });

        // REORGANIZA OS CARDS NA PÁGINA
        visibleCards.forEach((card) => {
            blogGrid.appendChild(card);
        });

        // MOSTRA OU ESCONDE A MENSAGEM DE RESULTADO VAZIO
        if (emptyMessage) {
            emptyMessage.style.display =
                visibleCards.length === 0 ? "block" : "none";
        }
    }

    // CLIQUE NOS FILTROS DE CATEGORIA
    categoryButtons.forEach((button) => {
        button.addEventListener("click", (event) => {
            event.preventDefault();

            selectedCategory = button.dataset.category || "todos";

            updateCategoryButtons();
            updateBlog();
        });
    });

    // PESQUISA PELO FORMULÁRIO
    if (searchForm) {
    searchForm.addEventListener("submit", (event) => {
        event.preventDefault();

        searchTerm = searchInput ? searchInput.value : "";

        updateBlog();

        // ROLA ATÉ A SEÇÃO DOS ARTIGOS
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
        sortSelect.addEventListener("change", updateBlog);
    }

    // INICIALIZA A PÁGINA
    updateCategoryButtons();
    updateBlog();
});
