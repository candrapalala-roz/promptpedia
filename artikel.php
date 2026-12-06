<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';

$stmt = $pdo->prepare(
    "SELECT p.*, c.name AS kategori, c.slug AS kategori_slug
     FROM posts p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.slug = :slug AND p.status = 'published'
     LIMIT 1"
);
$stmt->execute([':slug' => $slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    $judulHalaman = 'Artikel tidak ditemukan';
    require __DIR__ . '/includes/header.php';
    echo '<div class="alert alert-warning">Artikel tidak ditemukan.</div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// Tambah hitungan pembaca
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = :id")
    ->execute([':id' => $post['id']]);

$judulHalaman = $post['title'] . ' - PromptPedia';
$deskripsiHalaman = $post['excerpt'] ?? '';
require __DIR__ . '/includes/header.php';
?>

<div id="progres-baca" aria-hidden="true"></div>

<article class="mx-auto" style="max-width: 800px;">
    <nav aria-label="breadcrumb" class="breadcrumb-situs">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Beranda</a></li>
            <?php if (!empty($post['kategori_slug'])): ?>
                <li class="breadcrumb-item">
                    <a href="<?= BASE_URL ?>/kategori.php?slug=<?= urlencode($post['kategori_slug']) ?>">
                        <?= e($post['kategori']) ?>
                    </a>
                </li>
            <?php endif; ?>
            <li class="breadcrumb-item active" aria-current="page">Artikel</li>
        </ol>
    </nav>

    <h1 class="mt-2"><?= e($post['title']) ?></h1>
    <p class="text-muted">
        <?= tanggalIndo($post['created_at']) ?>
        &middot; <?= waktuBaca($post['content']) ?> menit baca
        &middot; <?= (int) $post['views'] + 1 ?> pembaca
    </p>
    <hr>
    <div class="article-content">
        <?= $post['content'] ?>
    </div>

    <div class="aksi-artikel">
        <a class="btn btn-outline-primary"
           href="<?= BASE_URL ?>/<?= !empty($post['kategori_slug']) ? 'kategori.php?slug=' . urlencode($post['kategori_slug']) : '' ?>">
            &larr; Kembali ke <?= e($post['kategori'] ?? 'Beranda') ?>
        </a>
        <button type="button" class="btn btn-outline-secondary" id="tombol-salin-link">Salin Link</button>
        <button type="button" class="btn btn-outline-secondary d-none" id="tombol-bagikan">Bagikan</button>
    </div>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>