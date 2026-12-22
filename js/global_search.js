const globalSearchInputs = document.querySelectorAll(
    "#searchDashboard, #searchTanaman, #searchGlobal, #searchHeader, #searchLaporan"
);

globalSearchInputs.forEach((input) => {
    const inputGroup = input.closest(".input-group");

    if (!inputGroup) return;

    input.placeholder = "Cari tanaman, Perawatan, atau Lainnya...";

    const container = document.createElement("div");
    container.className = "global-search-container";

    const dropdown = document.createElement("div");
    dropdown.className = "global-search-dropdown";
    dropdown.setAttribute("role", "listbox");

    inputGroup.parentNode.insertBefore(container, inputGroup);
    container.appendChild(inputGroup);
    container.appendChild(dropdown);

    let timeoutId;
    let requestController;

    function closeDropdown() {
        dropdown.classList.remove("is-open");
    }

    function showMessage(message) {
        dropdown.replaceChildren();

        const element = document.createElement("div");
        element.className = "global-search-empty";
        element.textContent = message;
        dropdown.appendChild(element);
        dropdown.classList.add("is-open");
    }

    function renderResults(results) {
        dropdown.replaceChildren();

        if (!results.length) {
            showMessage("Tidak ada hasil pencarian.");
            return;
        }

        const heading = document.createElement("div");
        heading.className = "global-search-heading";
        heading.textContent = "Hasil pencarian";
        dropdown.appendChild(heading);

        const categoryOrder = ["Tanaman", "Perawatan", "Riwayat", "Laporan"];

        categoryOrder.forEach((category) => {
            const categoryResults = results.filter(
                (result) => result.category === category
            );

            if (!categoryResults.length) return;

            const categoryHeading = document.createElement("div");
            categoryHeading.className = "global-search-category";
            categoryHeading.textContent = category;
            dropdown.appendChild(categoryHeading);

            categoryResults.forEach((result) => {
                const link = document.createElement("a");
                link.className = "global-search-result";
                link.href = result.url;

                const title = document.createElement("span");
                title.className = "global-search-title";
                title.textContent = result.title;

                const subtitle = document.createElement("span");
                subtitle.className = "global-search-subtitle";
                subtitle.textContent = result.subtitle;

                link.append(title, subtitle);
                dropdown.appendChild(link);
            });
        });

        dropdown.classList.add("is-open");
    }

    async function search(keyword) {
        if (requestController) requestController.abort();
        requestController = new AbortController();

        try {
            const response = await fetch(
                `global_search.php?q=${encodeURIComponent(keyword)}`,
                {
                    credentials: "same-origin",
                    signal: requestController.signal,
                }
            );

            if (!response.ok) {
                throw new Error(`Pencarian gagal (${response.status}).`);
            }

            const data = await response.json();
            if (data.error) throw new Error(data.error);

            renderResults(data.results || []);
        } catch (error) {
            if (error.name !== "AbortError") {
                showMessage(error.message || "Pencarian gagal dimuat.");
            }
        }
    }

    input.addEventListener("input", () => {
        const keyword = input.value.trim();
        clearTimeout(timeoutId);

        if (!keyword) {
            closeDropdown();
            return;
        }

        timeoutId = setTimeout(() => search(keyword), 250);
    });

    input.addEventListener("keydown", (event) => {
        if (event.key === "Escape") closeDropdown();
    });

    document.addEventListener("click", (event) => {
        if (!container.contains(event.target)) closeDropdown();
    });
});
