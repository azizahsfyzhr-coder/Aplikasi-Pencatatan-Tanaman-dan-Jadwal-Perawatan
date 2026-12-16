
// Grafik aktivitas
const grafikCanvas = document.getElementById('grafikAktivitas');

if (grafikCanvas && typeof Chart !== 'undefined' && window.dashboardGrafikData) {
    const namaBulan = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'
    ];
    const labels = namaBulan.slice(0, window.dashboardGrafikData.jumlahBulan);
    const dataPenambahan = window.dashboardGrafikData.penambahan.slice(0, labels.length);
    const dataPerawatan = window.dashboardGrafikData.perawatan.slice(0, labels.length);
    const nilaiMaksimum = Math.max(0, ...dataPenambahan, ...dataPerawatan);
    const intervalSumbuY = Math.max(1, Math.ceil(nilaiMaksimum / 10));

    new Chart(grafikCanvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Penambahan',
                    data: dataPenambahan,
                    backgroundColor: 'rgba(75, 160, 145, 0.6)',
                    borderColor: 'rgb(75, 160, 145)',
                    borderWidth: 1
                },
                {
                    label: 'Perawatan',
                    data: dataPerawatan,
                    backgroundColor: 'rgba(230, 120, 120, 0.6)',
                    borderColor: 'rgb(230, 120, 120)',
                    borderWidth: 1
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'right',
                    align: 'start',
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: intervalSumbuY
                    }
                }
            }
        }
    });
}

// Filter data pencarian
const searchInput = document.getElementById("searchDashboard");
const table = document.getElementById("tabelAktivitas");

if (searchInput && table) {
    const tbody = table.querySelector("tbody");

    if (tbody) {
        let emptyRow = tbody.querySelector("tr.empty-search-row");
        if (!emptyRow) {
            emptyRow = document.createElement("tr");
            emptyRow.className = "empty-search-row";
            emptyRow.innerHTML = `<td colspan="5" style="text-align:center;">Data tidak ditemukan</td>`;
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