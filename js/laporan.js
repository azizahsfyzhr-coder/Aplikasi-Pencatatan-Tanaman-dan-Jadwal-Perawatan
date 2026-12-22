const filterTanaman = document.getElementById("filterTanaman");
const filterLokasi = document.getElementById("filterLokasi");
const filterPerawatan = document.getElementById("filterPerawatan");
const tanggalMulai = document.getElementById("tanggalMulai");
const tanggalAkhir = document.getElementById("tanggalAkhir");
const searchLaporan = document.getElementById("searchLaporan");

const grafikCanvas = document.getElementById("grafikLaporan");
let chartLaporan = null;

function konversiTanggal(tanggal) {
    const bagian = tanggal.split("/");
    return `${bagian.at(2)}-${bagian.at(1)}-${bagian.at(0)}`;
}

function filterLaporan() {
    const tbody = document.getElementById("reportTable");
    const rows = Array.from(tbody.querySelectorAll("tr:not(.empty-search-row)"))
        .filter(row => row.id !== "emptyReportRow");
    const keyword = searchLaporan ? searchLaporan.value.toLowerCase().trim() : "";
    let visibleCount = 0;

    rows.forEach(row => {
        const tanggal = konversiTanggal(row.cells.item(0).textContent.trim());
        const tanaman = row.cells.item(1).textContent.trim();
        const perawatan = row.cells.item(3).textContent.trim();
        const lokasi = row.dataset.lokasi || "";
        const textBaris = row.textContent.toLowerCase();

        const cocokTanaman = !filterTanaman.value || tanaman === filterTanaman.value;
        const cocokLokasi = !filterLokasi.value || lokasi === filterLokasi.value;
        const cocokPerawatan = !filterPerawatan.value || perawatan === filterPerawatan.value;
        const cocokTanggal = (!tanggalMulai.value || tanggal >= tanggalMulai.value) &&
                             (!tanggalAkhir.value || tanggal <= tanggalAkhir.value);
        const cocokSearch = !keyword || textBaris.includes(keyword);

        const isVisible = cocokTanaman && cocokLokasi && cocokPerawatan && cocokTanggal && cocokSearch;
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

    updateRingkasanDanGrafik();
}

function updateRingkasanDanGrafik() {
    const rows = Array.from(document.querySelectorAll("#reportTable tr")).filter(
        row => row.id !== "emptyReportRow" &&
            !row.classList.contains("empty-search-row") &&
            row.style.display !== "none"
    );

    let selesai = 0;
    let belum = 0;
    const grupData = {};

    rows.forEach(row => {
        const tgl = row.cells.item(0).textContent.trim();
        const namaTanaman = row.cells.item(2).textContent.trim();
        const label = `${tgl} (${namaTanaman})`;

        if (!grupData[label]) {
            grupData[label] = { selesai: 0, belum: 0 };
        }

        const statusEl = row.querySelector(".status");
        if (statusEl && statusEl.classList.contains("selesai")) {
            selesai++;
            grupData[label].selesai++;
        } else {
            belum++;
            grupData[label].belum++;
        }
    });

    document.getElementById("totalPerawatan").textContent = rows.length;
    document.getElementById("totalSelesai").textContent = selesai;
    document.getElementById("totalBelum").textContent = belum;

    if (grafikCanvas && typeof Chart !== "undefined") {
        const labels = Object.keys(grupData);
        const dataSelesai = labels.map(key => grupData[key].selesai);
        const dataBelum = labels.map(key => grupData[key].belum);

        if (chartLaporan) {
            chartLaporan.destroy();
        }

        chartLaporan = new Chart(grafikCanvas, {
            type: "bar",
            data: {
                labels: labels.length ? labels : Array.of("Belum ada data"),
                datasets: [
                    {
                        label: "Selesai",
                        data: labels.length ? dataSelesai : Array.of(0),
                        backgroundColor: "rgba(75, 160, 145, 0.7)",
                        borderColor: "rgb(75, 160, 145)",
                        borderWidth: 1,
                        barPercentage: 0.45
                    },
                    {
                        label: "Belum Selesai",
                        data: labels.length ? dataBelum : Array.of(0),
                        backgroundColor: "rgba(230, 120, 120, 0.7)",
                        borderColor: "rgb(230, 120, 120)",
                        borderWidth: 1,
                        barPercentage: 0.45
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: "top",
                        align: "end"
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
}

const editModalEl = document.getElementById("editLaporanModal");
const editModal = editModalEl ? new bootstrap.Modal(editModalEl) : null;

function editData(button) {
    document.getElementById("editIdCatatan").value = button.getAttribute("data-id");
    document.getElementById("editKeterangan").value = button.getAttribute("data-keterangan");
    document.getElementById("editStatus").value = button.getAttribute("data-status");

    if (editModal) {
        editModal.show();
    }
}

filterTanaman.addEventListener("change", filterLaporan);
filterLokasi.addEventListener("change", filterLaporan);
filterPerawatan.addEventListener("change", filterLaporan);
tanggalMulai.addEventListener("change", filterLaporan);
tanggalAkhir.addEventListener("change", filterLaporan);

if (searchLaporan) {
    searchLaporan.addEventListener("input", filterLaporan);
}

const halaman = window.location.pathname.split("/").pop().toLowerCase();
document.querySelectorAll(".sidebar a").forEach(link => {
    const tujuan = link.getAttribute("href").split("/").pop().toLowerCase();
    link.classList.toggle("active", tujuan === halaman);
});

updateRingkasanDanGrafik();
