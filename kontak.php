<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$galat = [];
$nilai = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

// Pesan sukses sekali tampil (disimpan di sesi oleh pengalihan di bawah)
$terkirim = !empty($_SESSION['kontak_terkirim']);
unset($_SESSION['kontak_terkirim']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid($_POST['csrf'] ?? null)) {
        http_response_code(403);
        $galat['umum'] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif (!empty($_POST['website'])) {
        // Kolom jebakan terisi: pasti robot. Pura-pura sukses, jangan simpan.
        $_SESSION['kontak_terkirim'] = true;
        header('Location: ' . BASE_URL . '/kontak.php');
        exit;
    } else {
        $nilai['name']    = trim($_POST['name'] ?? '');
        $nilai['email']   = trim($_POST['email'] ?? '');
        $nilai['subject'] = trim($_POST['subject'] ?? '');
        $nilai['message'] = trim($_POST['message'] ?? '');

        // Tolak baris baru di kolom satu baris (anti header-injection)
        foreach (['name', 'email', 'subject'] as $kolom) {
            if (preg_match('/[\r\n]/', $nilai[$kolom])) {
                $galat[$kolom] = 'Kolom ini tidak boleh berisi baris baru.';
            }
        }

        $panjangNama = mb_strlen($nilai['name']);
        if (!isset($galat['name']) && ($panjangNama < 2 || $panjangNama > 100)) {
            $galat['name'] = 'Nama harus 2 sampai 100 karakter.';
        }

        if (!isset($galat['email'])
            && (mb_strlen($nilai['email']) > 150 || !filter_var($nilai['email'], FILTER_VALIDATE_EMAIL))) {
            $galat['email'] = 'Alamat email tidak valid.';
        }

        $panjangSubjek = mb_strlen($nilai['subject']);
        if (!isset($galat['subject']) && ($panjangSubjek < 3 || $panjangSubjek > 150)) {
            $galat['subject'] = 'Subjek harus 3 sampai 150 karakter.';
        }

        $panjangPesan = mb_strlen($nilai['message']);
        if ($panjangPesan < 10 || $panjangPesan > 2000) {
            $galat['message'] = 'Pesan harus 10 sampai 2000 karakter.';
        }

        if (!$galat) {
            $cek = $pdo->prepare(
                "SELECT COUNT(*) FROM messages
                 WHERE ip_address = :ip AND created_at > (NOW() - INTERVAL 1 HOUR)"
            );
            $cek->execute([':ip' => $_SERVER['REMOTE_ADDR'] ?? '']);
            if ((int) $cek->fetchColumn() >= 3) {
                $galat['umum'] = 'Terlalu banyak pesan dari alamat ini. Silakan coba lagi dalam satu jam.';
            }
        }

        if (!$galat) {
            $stmt = $pdo->prepare(
                "INSERT INTO messages (name, email, subject, message, ip_address)
                 VALUES (:name, :email, :subject, :message, :ip)"
            );
            $stmt->execute([
                ':name'    => $nilai['name'],
                ':email'   => $nilai['email'],
                ':subject' => $nilai['subject'],
                ':message' => $nilai['message'],
                ':ip'      => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);

            // Notifikasi email: kegagalan tidak mengganggu pengunjung (pesan sudah tersimpan)
            kirimNotifikasiKontak($nilai['name'], $nilai['email'], $nilai['subject'], $nilai['message']);

            $_SESSION['kontak_terkirim'] = true;
            header('Location: ' . BASE_URL . '/kontak.php');
            exit;
        }
    }
}

$judulHalaman = 'Kontak - PromptPedia';
$deskripsiHalaman = 'Kirim pertanyaan, saran topik, atau laporan kesalahan kepada tim PromptPedia.';
require __DIR__ . '/includes/header.php';
?>

<div class="mx-auto" style="max-width: 720px;">
    <h1>Hubungi Kami</h1>
    <p class="text-muted mb-4">
        Punya pertanyaan, saran topik, atau menemukan kesalahan pada artikel kami?
        Tulis pesanmu di bawah ini.
    </p>

    <?php if ($terkirim): ?>
        <div class="alert alert-success" role="alert">
            <strong>Terima kasih!</strong> Pesanmu sudah kami terima dan akan dibalas dalam 2 sampai 3 hari kerja.
        </div>
    <?php endif; ?>

    <?php if (isset($galat['umum'])): ?>
        <div class="alert alert-danger" role="alert"><?= e($galat['umum']) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/kontak.php" class="form-kontak" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

        <div style="position:absolute; left:-9999px;" aria-hidden="true">
            <label for="website">Jangan diisi</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Nama</label>
                <input type="text" id="name" name="name" maxlength="100" required
                       autocomplete="name"
                       class="form-control <?= isset($galat['name']) ? 'is-invalid' : '' ?>"
                       value="<?= e($nilai['name']) ?>">
                <?php if (isset($galat['name'])): ?>
                    <div class="invalid-feedback"><?= e($galat['name']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" maxlength="150" required
                       autocomplete="email"
                       class="form-control <?= isset($galat['email']) ? 'is-invalid' : '' ?>"
                       value="<?= e($nilai['email']) ?>">
                <?php if (isset($galat['email'])): ?>
                    <div class="invalid-feedback"><?= e($galat['email']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <label for="subject" class="form-label">Subjek</label>
                <input type="text" id="subject" name="subject" maxlength="150" required
                       class="form-control <?= isset($galat['subject']) ? 'is-invalid' : '' ?>"
                       value="<?= e($nilai['subject']) ?>">
                <?php if (isset($galat['subject'])): ?>
                    <div class="invalid-feedback"><?= e($galat['subject']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <label for="message" class="form-label">Pesan</label>
                <textarea id="message" name="message" rows="6" maxlength="2000" required
                          class="form-control <?= isset($galat['message']) ? 'is-invalid' : '' ?>"><?= e($nilai['message']) ?></textarea>
                <?php if (isset($galat['message'])): ?>
                    <div class="invalid-feedback"><?= e($galat['message']) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg px-4">Kirim Pesan</button>
            </div>
        </div>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>