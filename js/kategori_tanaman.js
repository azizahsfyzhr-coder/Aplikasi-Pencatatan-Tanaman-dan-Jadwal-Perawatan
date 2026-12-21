
const searchInput = document.getElementById("filterKategoriTanaman");
const table = document.getElementById("tabelKategoriTanaman");
const editModal = document.getElementById("modalEditKategori");

if (searchInput && table) {
    const tbody = table.querySelector("tbody");

    if (tbody) {
        let emptyRow = tbody.querySelector("tr.empty-search-row");
        if (!emptyRow) {
            emptyRow = document.createElement("tr");
            emptyRow.className = "empty-search-row";
            emptyRow.innerHTML = `<td colspan="4" style="text-align:center;">Kategori tidak ditemukan</td>`;
            emptyRow.style.display = "none";
            tbody.appendChild(emptyRow);
        }

        if (editModal) {
            editModal.addEventListener("show.bs.modal", (event) => {
                const editButton = event.relatedTarget;

                if (!editButton) return;

                document.getElementById("edit_id_jenis").value =
                    editButton.dataset.id || "";
                document.getElementById("edit_nama_kategori").value =
                    editButton.dataset.nama || "";
            });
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