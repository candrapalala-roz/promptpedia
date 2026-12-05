document.addEventListener('DOMContentLoaded', function () {
    var elemen = document.querySelectorAll('.muncul');

    // Browser lama tanpa IntersectionObserver: langsung tampilkan semua
    if (!('IntersectionObserver' in window)) {
        elemen.forEach(function (el) { el.classList.add('tampil'); });
        return;
    }

    var pengamat = new IntersectionObserver(function (daftar) {
        daftar.forEach(function (entri) {
            if (entri.isIntersecting) {
                entri.target.classList.add('tampil');
                pengamat.unobserve(entri.target); // animasi cukup sekali
            }
        });
    }, { threshold: 0.15 });

    elemen.forEach(function (el, i) {
        // Jeda bertingkat agar kartu muncul satu per satu
        el.style.transitionDelay = (i % 3) * 0.1 + 's';
        pengamat.observe(el);
    });
});

// ===== Ganti tema terang/gelap =====
document.addEventListener('DOMContentLoaded', function () {
    var tombol = document.getElementById('tombol-tema');
    if (!tombol) return;

    tombol.addEventListener('click', function () {
        var html = document.documentElement;
        var baru = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', baru);
        try { localStorage.setItem('tema', baru); } catch (e) {}
    });
});

// ===== Sinkronkan tema saat tombol Back / antar-tab =====
function terapkanTemaTersimpan() {
    var tema = 'light';
    try { tema = localStorage.getItem('tema') || 'light'; } catch (e) {}
    document.documentElement.setAttribute('data-bs-theme', tema);
}

// Halaman dipulihkan dari memori lewat tombol Back/Forward
window.addEventListener('pageshow', function (e) {
    if (e.persisted) terapkanTemaTersimpan();
});

// Tema diganti di tab lain: tab ini ikut berubah
window.addEventListener('storage', function (e) {
    if (e.key === 'tema') terapkanTemaTersimpan();
});