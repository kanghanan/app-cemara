import './bootstrap';
import Chart from 'chart.js/auto';

window.addEventListener('load', function () {
    const grafikData = {
        grafikSeksi: {
            title: 'Jumlah Rapat per Seksi',
            labels: ['humas', 'bimas', 'pontren', 'subbag', 'pimpinan', 'tester', 'penma', 'katolik', 'perencana', 'zawa', 'ptsp', 'phu', 'bendahara', 'pais', 'kepegawaian', 'keuangan'],
            data: [3, 5, 2, 4, 1, 0, 2, 1, 3, 2, 4, 1, 2, 3, 1, 2],
            color: '#198754'
        },
        grafikJenis: {
            title: 'Jumlah Rapat per Jenis',
            labels: ['Koordinasi', 'Evaluasi', 'Teknis', 'Internal'],
            data: [6, 4, 3, 2],
            color: '#0d6efd'
        },
        grafikBulanan: {
            title: 'Jumlah Rapat per Bulan',
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep'],
            data: [2, 3, 4, 5, 3, 2, 1, 2, 3],
            color: '#ffc107'
        },
        grafikTahunan: {
            title: 'Jumlah Rapat per Tahun',
            labels: [, '2025'],
            data: [12, 18, 9],
            color: '#6f42c1'
        }
    };

    Object.entries(grafikData).forEach(([id, config]) => {
        const ctx = document.getElementById(id)?.getContext('2d');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: config.labels,
                datasets: [{
                    label: config.title,
                    data: config.data,
                    backgroundColor: config.color,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: config.title }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    });
});
