</main>
<footer class="footer-situs mt-5">
    <div class="container">
        <div class="row g-4 py-5">
            <div class="col-md-5">
                <h2 class="footer-judul">PromptPedia</h2>
                <p class="footer-teks">Tutorial AI praktis dan kumpulan prompt siap pakai yang bisa disalin dengan satu klik.</p>
            </div>
            <div class="col-6 col-md-3">
                <h3 class="footer-subjudul">Jelajahi</h3>
                <ul class="footer-daftar">
                    <li><a href="<?= BASE_URL ?>/">Beranda</a></li>
                    <li><a href="<?= BASE_URL ?>/cari.php">Cari artikel</a></li>
                    <li><a href="<?= BASE_URL ?>/halaman.php?slug=tentang-kami">Tentang kami</a></li>
                    <li><a href="<?= BASE_URL ?>/kontak.php">Kontak</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h3 class="footer-subjudul">Informasi</h3>
                <ul class="footer-daftar">
                    <li><a href="<?= BASE_URL ?>/halaman.php?slug=kebijakan-privasi">Kebijakan privasi</a></li>
                    <li><a href="<?= BASE_URL ?>/halaman.php?slug=disclaimer">Disclaimer</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bawah">
            <small>&copy; <?= date('Y') ?> PromptPedia. Semua hak dilindungi.</small>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>