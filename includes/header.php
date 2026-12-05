<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$judulHalaman = $judulHalaman ?? 'PromptPedia';
$deskripsiHalaman = $deskripsiHalaman ?? 'Tutorial AI praktis dan kumpulan prompt siap pakai.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judulHalaman) ?></title>
    <meta name="description" content="<?= e($deskripsiHalaman) ?>">
    <script>
        (function () {
            var tema = 'light';
            try { tema = localStorage.getItem('tema') || 'light'; } catch (e) {}
            document.documentElement.setAttribute('data-bs-theme', tema);
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php
$menuKategori = $pdo->query("SELECT name, slug FROM categories ORDER BY name")->fetchAll();
$fileSekarang = basename($_SERVER['SCRIPT_NAME']);
$slugSekarang = $_GET['slug'] ?? '';
$kategoriBerjajar = count($menuKategori) <= 4;
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/">PromptPedia</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menuUtama" aria-controls="menuUtama"
                aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $fileSekarang === 'index.php' ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/">Beranda</a>
                </li>

                <?php if ($kategoriBerjajar): ?>
                    <?php foreach ($menuKategori as $k): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($fileSekarang === 'kategori.php' && $slugSekarang === $k['slug']) ? 'active' : '' ?>"
                               href="<?= BASE_URL ?>/kategori.php?slug=<?= urlencode($k['slug']) ?>">
                                <?= e($k['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">Kategori</a>
                        <ul class="dropdown-menu" data-bs-theme="dark">
                            <?php foreach ($menuKategori as $k): ?>
                                <li>
                                    <a class="dropdown-item"
                                       href="<?= BASE_URL ?>/kategori.php?slug=<?= urlencode($k['slug']) ?>">
                                        <?= e($k['name']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link <?= ($fileSekarang === 'halaman.php' && $slugSekarang === 'tentang-kami') ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/halaman.php?slug=tentang-kami">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($fileSekarang === 'halaman.php' && $slugSekarang === 'kontak') ? 'active' : '' ?>"
                       href="<?= BASE_URL ?>/halaman.php?slug=kontak">Kontak</a>
                </li>
            </ul>

            <button type="button" id="tombol-tema" class="tombol-tema"
                    aria-label="Ganti tema terang atau gelap">
                <span class="ikon-bulan">🌙</span>
                <span class="ikon-matahari">☀️</span>
            </button>
        </div>
    </div>
</nav>
<main class="container my-4">