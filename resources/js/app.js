import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const kanvasGrafikStok = document.querySelector('[data-grafik-stok]');

if (kanvasGrafikStok) {
    import('./grafik-stok.js').then(({ gambarGrafikStok }) => gambarGrafikStok(kanvasGrafikStok));
}

/**
 * Animasi landing page: elemen [data-muncul] tampil saat masuk layar,
 * angka [data-hitung] menghitung naik. Dimatikan jika pengguna memilih "kurangi animasi".
 */
const kurangiAnimasi = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const elemenMuncul = document.querySelectorAll('[data-muncul]');
const elemenHitung = document.querySelectorAll('[data-hitung]');

if (!kurangiAnimasi && 'IntersectionObserver' in window && (elemenMuncul.length || elemenHitung.length)) {
    document.documentElement.classList.add('anim');

    const pengamat = new IntersectionObserver((entri) => {
        entri.forEach(({ isIntersecting, target }) => {
            if (!isIntersecting) {
                return;
            }

            pengamat.unobserve(target);

            if (target.hasAttribute('data-hitung')) {
                hitungNaik(target);
            } else {
                target.classList.add('terlihat');
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    elemenMuncul.forEach((el) => pengamat.observe(el));
    elemenHitung.forEach((el) => pengamat.observe(el));
}

function hitungNaik(el) {
    const target = Number(el.dataset.hitung);
    const durasi = 900;
    const mulai = performance.now();

    const langkah = (sekarang) => {
        const t = Math.min((sekarang - mulai) / durasi, 1);
        el.textContent = Math.round(target * (1 - Math.pow(1 - t, 3)));

        if (t < 1) {
            requestAnimationFrame(langkah);
        }
    };

    requestAnimationFrame(langkah);
}
