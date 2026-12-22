// ================================
// MODAL
// ================================
const modalElement = document.getElementById("careModal");
const careModal = new bootstrap.Modal(modalElement);

// ================================
// OTOMATIS ISI KATEGORI TANAMAN SAAT NAMA TANAMAN DIPILIH
// ================================
document.getElementById("namaTanaman").addEventListener("change", function () {
    const selectedOption = this.options[this.selectedIndex];
    const jenis = selectedOption.getAttribute("data-jenis") || "";
    document.getElementById("jenisTanaman").value = jenis;
});

// ================================
// BUKA MODAL TAMBAH
// ================================
function tambahData() {
    document.getElementById("careForm").reset();
    document.getElementById("idCatatan").value = "";
    document.getElementById("jenisTanaman").value = "";
    document.getElementById("formTitle").textContent = "Tambah Perawatan";

    const submitBtn = document.getElementById("submitBtn");
    submitBtn.name = "simpan_perawatan";
    submitBtn.textContent = "Simpan";

    careModal.show();
}

// ================================
// BUKA MODAL EDIT
// ================================
function editData(button) {
    document.getElementById("idCatatan").value = button.getAttribute("data-id");
    document.getElementById("namaTanaman").value = button.getAttribute("data-tanaman");
    document.getElementById("jenisTanaman").value = button.getAttribute("data-jenis");
    document.getElementById("jenisPerawatan").value = button.getAttribute("data-perawatan");
    document.getElementById("tanggalPerawatan").value = button.getAttribute("data-tanggal");
    document.getElementById("keterangan").value = button.getAttribute("data-keterangan");
    document.getElementById("statusPerawatan").value = button.getAttribute("data-status");

    document.getElementById("formTitle").textContent = "Edit Perawatan";

    const submitBtn = document.getElementById("submitBtn");
    submitBtn.name = "update_perawatan";
    submitBtn.textContent = "Update";

    careModal.show();
}

// ================================
// PENCARIAN DAN FILTER TABEL
// ================================
const searchHeader = document.getElementById("searchHeader");
const searchInput = document.getElementById("searchInput");

function filterData(event) {
    if (event && event.target === searchHeader) {
        searchInput.value = searchHeader.value;
    } else if (event && event.target === searchInput) {
        searchHeader.value = searchInput.value;
    }

    const search = searchInput.value.toLowerCase().trim();
    const jenis = document.getElementById("filterJenis").value;
    const status = document.getElementById("filterStatus").value;
    const tbody = document.getElementById("careTable");
    const rows = Array.from(tbody.querySelectorAll("tr:not(.empty-search-row)"))
        .filter(row => row.id !== "emptyRow");
    let visibleCount = 0;

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const jenisRow = row.cells[3].textContent.trim();
        const statusRow = row.cells[5].textContent.trim();

        const cocokSearch = text.includes(search);
        const cocokJenis = jenis === "" || jenisRow === jenis;
        const cocokStatus = status === "" || statusRow === status;

        const isVisible = cocokSearch && cocokJenis && cocokStatus;
        row.style.display = isVisible ? "" : "none";
        if (isVisible) visibleCount++;
    });

    let emptySearchRow = tbody.querySelector("tr.empty-search-row");
    if (!emptySearchRow) {
        emptySearchRow = document.createElement("tr");
        emptySearchRow.className = "empty-search-row";
        emptySearchRow.innerHTML = '<td colspan="7" class="text-muted py-3">Data tidak ditemukan</td>';
        tbody.appendChild(emptySearchRow);
    }

    emptySearchRow.style.display = visibleCount === 0 && rows.length > 0 ? "" : "none";
}

searchHeader.addEventListener("input", filterData);
searchInput.addEventListener("input", filterData);
document.getElementById("filterJenis").addEventListener("change", filterData);
document.getElementById("filterStatus").addEventListener("change", filterData);

// ================================
// MENU SIDEBAR AKTIF OTOMATIS
// ================================
document.addEventListener("DOMContentLoaded", function () {
    const currentPage = window.location.pathname.split("/").pop().toLowerCase();
    document.querySelectorAll(".sidebar .nav-link").forEach(link => {
        const linkPage = link.getAttribute("href").split("/").pop().toLowerCase();
        link.classList.toggle("active", currentPage === linkPage);
    });
});
