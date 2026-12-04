<?php
$judulHalaman = 'PromptPedia - Tutorial AI & Kumpulan Prompt';
require __DIR__ . '/includes/header.php';

// Pagination: 6 artikel per halaman
$perHalaman = 6;
$halaman = max(1, (int) ($_GET['hal'] ?? 1));
$offset = ($halaman - 1) * $perHalaman;

// Hitung total artikel terbit
$total = (int) $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$totalHalaman = max(1, (int) ceil($total / $perHalaman));

// Ambil artikel untuk halaman ini (prepared statement)
$stmt = $pdo->prepare(
    "SELECT p.title, p.slug, p.excerpt, p.thumbnail, p.created_at, c.name AS kategori
     FROM posts p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.status = 'published'
     ORDER BY p.created_at DESC
     LIMIT :limit OFFSET :offset"
);
$stmt->bindValue(':limit', $perHalaman, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$artikel = $stmt->fetchAll();
?>

<h1 class="h3 mb-4">Artikel Terbaru</h1>

<?php if (!$artikel): ?>
    <div class="alert alert-info">Belum ada artikel.</div>
<?php endif; ?>

<div class="row g-4">
<?php foreach ($artikel as $a): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <span class="badge bg-primary mb-2"><?= e($a['kategori'] ?? 'Umum') ?></span>
                <h2 class="h5 card-title"><?= e($a['title']) ?></h2>
                <p class="card-text text-muted"><?= e($a['excerpt']) ?></p>
            </div>
            <div class="card-footer bg-white border-0">
                <small class="text-muted"><?= tanggalIndo($a['created_at']) ?></small>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?php if ($totalHalaman > 1): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
            <li class="page-item <?= $i === $halaman ? 'active' : '' ?>">
                <a class="page-link" href="?hal=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>