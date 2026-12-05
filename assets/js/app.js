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