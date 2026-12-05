<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$q = trim($_GET['q'] ?? '');
$q = mb_substr($q, 0, 100);
$artikel = [];

if ($q !== '') {
    // Escape karakter khusus LIKE agar % dan _ dianggap huruf biasa
    $aman = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
    $like = '%' . $aman . '%';

    $stmt = $pdo->prepare(
        "SELECT p.title, p.slug, p.excerpt, p.created_at, c.name AS kategori
         FROM posts p
         LEFT JOIN categories c ON c.id = p.category_id
         WHERE p.status = 'published'
           AND (p.title LIKE :q1 OR p.excerpt LIKE :q2 OR p.content LIKE :q3)
         ORDER BY p.created_at DESC
         LIMIT 30"
    );
    $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like]);
    $artikel = $stmt->fetchAll();
}

$judulHalaman = ($q !== '' ? 'Cari: ' . $q : 'Pencarian') . ' - PromptPedia';
require __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-1">Hasil pencarian</h1>

<?php if ($q === ''): ?>
    <p class="text-muted mb-4">Ketik kata kunci di kolom pencarian.</p>
<?php else: ?>
    <p class="text-muted mb-4">
        <?= count($artikel) ?> hasil untuk &ldquo;<?= e($q) ?>&rdquo;
    </p>
<?php endif; ?>

<form class="mb-4" action="<?= BASE_URL ?>/cari.php" method="get">
    <div class="input-group">
        <input type="search" name="q" class="form-control" maxlength="100"
               placeholder="Cari tutorial atau prompt..." value="<?= e($q) ?>" required>
        <button class="btn btn-primary" type="submit">Cari</button>
    </div>
</form>

<?php if ($q !== '' && !$artikel): ?>
    <div class="alert alert-warning">Tidak ada artikel yang cocok. Coba kata kunci lain.</div>
<?php endif; ?>

<div class="row g-4">
<?php foreach ($artikel as $a): ?>
    <?php include __DIR__ . '/includes/partials/kartu_artikel.php'; ?>
<?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>