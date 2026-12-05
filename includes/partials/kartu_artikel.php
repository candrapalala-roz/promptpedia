<?php
// Partial: satu kartu artikel.
// Membutuhkan variabel $a berisi: title, slug, excerpt, created_at
// Opsional: $a['kategori'] (nama kategori)
?>
<div class="col-md-6 col-lg-4 muncul">
    <div class="card h-100 shadow-sm">
        <div class="card-body">
            <?php if (!empty($a['kategori'])): ?>
                <span class="badge bg-primary mb-2"><?= e($a['kategori']) ?></span>
            <?php endif; ?>
            <h2 class="h5 card-title">
                <a href="<?= BASE_URL ?>/artikel.php?slug=<?= urlencode($a['slug']) ?>"
                   class="text-decoration-none text-dark stretched-link">
                    <?= e($a['title']) ?>
                </a>
            </h2>
            <p class="card-text text-muted"><?= e($a['excerpt']) ?></p>
        </div>
        <div class="card-footer bg-white border-0">
            <small class="text-muted"><?= tanggalIndo($a['created_at']) ?></small>
        </div>
    </div>
</div>