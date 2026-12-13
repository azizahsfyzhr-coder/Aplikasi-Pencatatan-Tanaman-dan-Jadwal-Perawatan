// Mengambil elemen pencarian, dropdown, dan tabel dari HTML.
const searchInput = document.getElementById("searchTanaman");
const filterNama = document.getElementById("filterNamaRiwayat");
const filterPerawatan = document.getElementById("filterJenisPerawatan");
const table = document.getElementById("tabelRiwayat");

if (table) {
    const tbody = table.querySelector("tbody");

    if (tbody) {
        // Membuat baris pemberitahuan jika hasil pencarian kosong.
        let emptyRow = tbody.querySelector("tr.empty-search-row");
        if (!emptyRow) {
            emptyRow = document.createElement("tr");
            emptyRow.className = "empty-search-row";
            emptyRow.innerHTML = '<td colspan="6" style="text-align:center;">Data tidak ditemukan</td>';
            emptyRow.style.display = "none";
            tbody.appendChild(emptyRow);
        }

        function filterRiwayat() {
            // Membaca teks pencarian dan pilihan jenis perawatan.
            const kataNama = (filterNama ? filterNama.value : "").toLowerCase().trim();
            const kataHeader = (searchInput ? searchInput.value : "").toLowerCase().trim();
            const perawatanDipilih =
                filterPerawatan && filterPerawatan.value !== "semua"
                    ? filterPerawatan.value.toLowerCase().trim()
                    : "";

            const rows = tbody.querySelectorAll("tr:not(.empty-search-row)");
            let visibleCount = 0;

            rows.forEach((row) => {
                // 2 = Nama Tanaman dan 4 = Jenis Perawatan pada kolom tabel.
                const nama = (row.cells[2]?.textContent || "").toLowerCase();
                const jenisPerawatan = (row.cells[4]?.textContent || "").toLowerCase();

                const cocokNama = !kataNama || nama.includes(kataNama);
                const cocokHeader = !kataHeader || row.textContent.toLowerCase().includes(kataHeader);
                const cocokPerawatan =
                    !perawatanDipilih || jenisPerawatan.includes(perawatanDipilih);

                const tampil = cocokNama && cocokHeader && cocokPerawatan;
                row.style.display = tampil ? "" : "none";
                if (tampil) visibleCount++;
            });

            emptyRow.style.display = visibleCount === 0 ? "" : "none";
        }

        if (searchInput) searchInput.addEventListener("input", filterRiwayat);
        if (filterNama) filterNama.addEventListener("input", filterRiwayat);
        if (filterPerawatan) filterPerawatan.addEventListener("change", filterRiwayat);
    }
}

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
