console.log("tanaman.js aktif!");

// Filter data pencarian header
const searchInput = document.getElementById("searchTanaman");
const table = document.getElementById("tabelTanaman");

if (searchInput && table) {
    const tbody = table.querySelector("tbody");

    if (tbody) {
        let emptyRow = tbody.querySelector("tr.empty-search-row");
        if (!emptyRow) {
            emptyRow = document.createElement("tr");
            emptyRow.className = "empty-search-row";
            emptyRow.innerHTML = `<td colspan="7" style="text-align:center;">Data tidak ditemukan</td>`;
            emptyRow.style.display = "none";
            tbody.appendChild(emptyRow);
        }

        searchInput.addEventListener("input", function () {
            const keyword = searchInput.value.toLowerCase().trim();
            const rows = tbody.querySelectorAll("tr:not(.empty-search-row)");
            let visibleCount = 0;

            rows.forEach((row) => {
                const match = row.textContent.toLowerCase().includes(keyword);
                row.style.display = match ? "" : "none";
                if (match) visibleCount++;
            });

            emptyRow.style.display = visibleCount === 0 ? "" : "none";
        });
    }
}

// Interaksi dropdown notifikasi & pengaturan di topbar
const dropdownConfigs = [
    { btnId: "bellIcon", menuId: "notificationDropdown" },
    { btnId: "settingsIcon", menuId: "settingsDropdown" }
];

const dropdownItems = dropdownConfigs
    .map(({ btnId, menuId }) => {
        const btn = document.getElementById(btnId);
        const menu = document.getElementById(menuId);
        return btn && menu ? { btn, menu } : null;
    })
    .filter(Boolean);

function closeAllTopbarDropdowns(exceptMenu = null) {
    dropdownItems.forEach(({ btn, menu }) => {
        if (menu !== exceptMenu) {
            menu.style.display = "none";
            btn.setAttribute("aria-expanded", "false");
        }
    });
}

dropdownItems.forEach(({ btn, menu }) => {
    btn.addEventListener("click", function (event) {
        event.preventDefault();
        event.stopPropagation();

        const isOpen = menu.style.display === "block";
        closeAllTopbarDropdowns(menu);

        menu.style.display = isOpen ? "none" : "block";
        btn.setAttribute("aria-expanded", String(!isOpen));
    });

    menu.addEventListener("click", function (event) {
        event.stopPropagation();
    });
});

document.addEventListener("click", function () {
    closeAllTopbarDropdowns();
});

document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
        closeAllTopbarDropdowns();
    }
});

// Filter Nama Tanaman, Jenis Tanaman, dan Lokasi secara langsung
const searchNama = document.getElementById("filterNamaTanaman");
const filterJenis = document.getElementById("filterJenisTanaman");
const filterLokasi = document.getElementById("filterLokasi");
const filterKondisi = document.getElementById("filterKondisi");
const tabelTanaman = document.getElementById("tabelTanaman");

if (tabelTanaman) {
    const tbody = tabelTanaman.querySelector("tbody");

    if (tbody) {
        let emptyRow = tbody.querySelector("tr.empty-search-row");
        if (!emptyRow) {
            emptyRow = document.createElement("tr");
            emptyRow.className = "empty-search-row";
            emptyRow.innerHTML = `<td colspan="7" style="text-align:center;">Data tidak ditemukan</td>`;
            emptyRow.style.display = "none";
            tbody.appendChild(emptyRow);
        }

        function filterTanaman() {
            const kataNama = (searchNama ? searchNama.value : "").toLowerCase().trim();
            const kataLokasi = (filterLokasi ? filterLokasi.value : "").toLowerCase().trim();
            const kondisiDipilih = (filterKondisi ? filterKondisi.value : "semua").toLowerCase().trim();

            const selectedOption =
                filterJenis && filterJenis.selectedIndex >= 0
                    ? filterJenis.options[filterJenis.selectedIndex]
                    : null;
            const teksJenisDipilih =
                filterJenis &&
                    filterJenis.value !== "semua" &&
                    filterJenis.value !== "" &&
                    selectedOption
                    ? selectedOption.textContent.toLowerCase().trim()
                    : "";

            const rows = tbody.querySelectorAll("tr:not(.empty-search-row)");
            let visibleCount = 0;

            rows.forEach((row) => {
                const kolomJenis = (row.cells[1]?.textContent || "").toLowerCase();
                const kolomNama = (row.cells[2]?.textContent || "").toLowerCase();
                const kolomLokasi = (row.cells[4]?.textContent || "").toLowerCase();
                const kolomKondisi = (row.cells[5]?.textContent || "").toLowerCase();

                const cocokNama = !kataNama || kolomNama.includes(kataNama);
                const cocokJenis = !teksJenisDipilih || kolomJenis.includes(teksJenisDipilih);
                const cocokLokasi = !kataLokasi || kolomLokasi.includes(kataLokasi);
                const cocokKondisi =
                    !kondisiDipilih ||
                    kondisiDipilih === "semua" ||
                    kolomKondisi.includes(kondisiDipilih);

                const tampil = cocokNama && cocokJenis && cocokLokasi && cocokKondisi;
                row.style.display = tampil ? "" : "none";
                if (tampil) visibleCount++;
            });

            emptyRow.style.display = visibleCount === 0 ? "" : "none";
        }

        if (searchNama) {
            searchNama.addEventListener("input", filterTanaman);
        }
        if (filterJenis) filterJenis.addEventListener("change", filterTanaman);
        if (filterLokasi) filterLokasi.addEventListener("input", filterTanaman);
        if (filterKondisi) filterKondisi.addEventListener("change", filterTanaman);
    }
}