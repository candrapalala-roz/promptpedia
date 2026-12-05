<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';

$stmt = $pdo->prepare("SELECT title, content, updated_at FROM pages WHERE slug = :slug LIMIT 1");
$stmt->execute([':slug' => $slug]);
$halaman = $stmt->fetch();

if (!$halaman) {
    http_response_code(404);
    $judulHalaman = 'Halaman tidak ditemukan - PromptPedia';
    require __DIR__ . '/includes/header.php';
    echo '<div class="alert alert-warning">Halaman tidak ditemukan.</div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$judulHalaman = $halaman['title'] . ' - PromptPedia';
$deskripsiHalaman = 'Halaman ' . $halaman['title'] . ' PromptPedia.';
require __DIR__ . '/includes/header.php';
?>

<article class="mx-auto halaman-statis" style="max-width: 800px;">
    <h1><?= e($halaman['title']) ?></h1>
    <p class="text-muted small">Diperbarui <?= tanggalIndo($halaman['updated_at']) ?></p>
    <hr>
    <div class="article-content">
        <?= $halaman['content'] ?>
    </div>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>