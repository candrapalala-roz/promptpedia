<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';

$stmt = $pdo->prepare("SELECT id, name FROM categories WHERE slug = :slug LIMIT 1");
$stmt->execute([':slug' => $slug]);
$kategori = $stmt->fetch();

if (!$kategori) {
    http_response_code(404);
    $judulHalaman = 'Kategori tidak ditemukan - PromptPedia';
    require __DIR__ . '/includes/header.php';
    echo '<div class="alert alert-warning">Kategori tidak ditemukan.</div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$stmt = $pdo->prepare(
    "SELECT title, slug, excerpt, created_at
     FROM posts
     WHERE category_id = :cid AND status = 'published'
     ORDER BY created_at DESC"
);
$stmt->execute([':cid' => $kategori['id']]);
$artikel = $stmt->fetchAll();

$judulHalaman = 'Kategori ' . $kategori['name'] . ' - PromptPedia';
$deskripsiHalaman = 'Kumpulan artikel dan prompt kategori ' . $kategori['name'] . '.';
require __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-1">Kategori: <?= e($kategori['name']) ?></h1>
<p class="text-muted mb-4"><?= count($artikel) ?> artikel</p>

<?php if (!$artikel): ?>
    <div class="alert alert-info">Belum ada artikel di kategori ini.</div>
<?php endif; ?>

<div class="row g-4">
<?php foreach ($artikel as $a): ?>
    <?php include __DIR__ . '/includes/partials/kartu_artikel.php'; ?>
<?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>