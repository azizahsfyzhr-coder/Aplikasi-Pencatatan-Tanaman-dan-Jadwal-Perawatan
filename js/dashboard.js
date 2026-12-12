
document.addEventListener("DOMContentLoaded", function () {

    const search = document.getElementById("searchDashboard");
    const table = document.getElementById("tabelAktivitas");

    if (search && table) {

        search.addEventListener("input", function () {

            const keyword = search.value.toLowerCase();
            const rows = table.querySelectorAll("tbody tr");

            rows.forEach(function (row) {

                const data = row.textContent.toLowerCase();

                if (data.includes(keyword)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }

            });
        });
    }

});


// Grafik aktivitas
const grafikCanvas = document.getElementById('grafikAktivitas');

if (grafikCanvas && typeof Chart !== 'undefined') {
    const namaBulan = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'
    ];
    const bulanSekarang = new Date().getMonth();
    const labels = namaBulan.slice(0, bulanSekarang + 1);

    new Chart(grafikCanvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Penambahan',
                    data: [32, 33, 25, 20, 40, 20, 25, 23, 40],
                    backgroundColor: 'rgba(75, 160, 145, 0.6)',
                    borderColor: 'rgb(75, 160, 145)',
                    borderWidth: 1
                },
                {
                    label: 'Perawatan',
                    data: [12, 8, 28, 10, 10, 10, 10, 10, 10],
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
                    beginAtZero: true
                }
            }
        }
    });
}