import {
    BarController,
    BarElement,
    CategoryScale,
    Chart,
    LinearScale,
    Tooltip,
} from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip);

/**
 * Grafik batang pemakaian stok (barang keluar) per bulan di halaman Laporan.
 * Data dibaca dari atribut data-* pada <canvas data-grafik-stok>.
 */
export function gambarGrafikStok(kanvas) {
    const label = JSON.parse(kanvas.dataset.label);
    const nilai = JSON.parse(kanvas.dataset.nilai);
    const satuan = kanvas.dataset.satuan;

    return new Chart(kanvas, {
        type: 'bar',
        data: {
            labels: label,
            datasets: [{
                label: 'Barang keluar',
                data: nilai,
                backgroundColor: '#9C4A33',
                hoverBackgroundColor: '#7E3A27',
                borderRadius: { topLeft: 4, topRight: 4 },
                borderSkipped: 'bottom',
                maxBarThickness: 34,
            }],
        },
        options: {
            maintainAspectRatio: false,
            animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : undefined,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#23262A',
                    displayColors: false,
                    callbacks: { label: (konteks) => `${konteks.parsed.y} ${satuan} keluar` },
                },
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#5E6266' }, border: { color: '#E1E3E5' } },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#5E6266', precision: 0 },
                    grid: { color: '#EFEFEF' },
                    border: { display: false },
                },
            },
        },
    });
}
