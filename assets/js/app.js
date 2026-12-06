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


// ===== Tombol Salin Prompt =====
document.addEventListener('DOMContentLoaded', function () {
    var daftarBlok = document.querySelectorAll('pre.prompt-block');

    // Cadangan untuk browser yang tidak punya navigator.clipboard
    function salinCadangan(teks) {
        var area = document.createElement('textarea');
        area.value = teks;
        area.setAttribute('readonly', '');
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.appendChild(area);
        area.select();
        var berhasil = false;
        try { berhasil = document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(area);
        return berhasil;
    }

    daftarBlok.forEach(function (blok) {
        // Ambil teks SEBELUM tombol ditambahkan
        var teks = blok.textContent.trim();

        var tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.className = 'tombol-salin';
        tombol.textContent = 'Salin Prompt';
        tombol.setAttribute('aria-label', 'Salin teks prompt ke clipboard');

        var timer = null;

        function tampilkan(teksBaru, kelas) {
            tombol.textContent = teksBaru;
            tombol.classList.remove('berhasil', 'gagal');
            if (kelas) tombol.classList.add(kelas);
            clearTimeout(timer);
            timer = setTimeout(function () {
                tombol.textContent = 'Salin Prompt';
                tombol.classList.remove('berhasil', 'gagal');
            }, 2000);
        }

        tombol.addEventListener('click', function () {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(teks).then(function () {
                    tampilkan('Tersalin!', 'berhasil');
                }, function () {
                    tampilkan(salinCadangan(teks) ? 'Tersalin!' : 'Gagal menyalin',
                              salinCadangan(teks) ? 'berhasil' : 'gagal');
                });
            } else {
                var ok = salinCadangan(teks);
                tampilkan(ok ? 'Tersalin!' : 'Gagal menyalin', ok ? 'berhasil' : 'gagal');
            }
        });

        blok.appendChild(tombol);
    });
});


// ===== Progress bar baca artikel =====
document.addEventListener('DOMContentLoaded', function () {
    var bar = document.getElementById('progres-baca');
    var artikel = document.querySelector('article');
    if (!bar || !artikel) return;

    var menunggu = false;

    function perbarui() {
        var kotak = artikel.getBoundingClientRect();
        var tinggi = artikel.offsetHeight - window.innerHeight;
        var sudah = Math.min(Math.max(-kotak.top, 0), Math.max(tinggi, 1));
        var persen = tinggi > 0 ? (sudah / tinggi) * 100 : 100;
        bar.style.width = persen + '%';
        menunggu = false;
    }

    window.addEventListener('scroll', function () {
        if (!menunggu) {
            menunggu = true;
            window.requestAnimationFrame(perbarui);
        }
    }, { passive: true });

    window.addEventListener('resize', perbarui);
    perbarui();
});


// ===== Salin Link dan Bagikan artikel =====
document.addEventListener('DOMContentLoaded', function () {
    var tombolSalin = document.getElementById('tombol-salin-link');
    var tombolBagikan = document.getElementById('tombol-bagikan');
    if (!tombolSalin) return;

    var alamat = window.location.href;
    var judul = document.title;
    var timer = null;

    function kabari(teks) {
        tombolSalin.textContent = teks;
        clearTimeout(timer);
        timer = setTimeout(function () { tombolSalin.textContent = 'Salin Link'; }, 2000);
    }

    function salinCadangan(teks) {
        var area = document.createElement('textarea');
        area.value = teks;
        area.setAttribute('readonly', '');
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.appendChild(area);
        area.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(area);
        return ok;
    }

    tombolSalin.addEventListener('click', function () {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(alamat).then(
                function () { kabari('Link tersalin!'); },
                function () { kabari(salinCadangan(alamat) ? 'Link tersalin!' : 'Gagal menyalin'); }
            );
        } else {
            kabari(salinCadangan(alamat) ? 'Link tersalin!' : 'Gagal menyalin');
        }
    });

    // Menu bagikan bawaan perangkat (umumnya HP)
    if (tombolBagikan && navigator.share) {
        tombolBagikan.classList.remove('d-none');
        tombolBagikan.addEventListener('click', function () {
            navigator.share({ title: judul, url: alamat }).catch(function () {});
        });
    }
});