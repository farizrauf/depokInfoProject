<?php
$pageTitle = 'Dashboard';
include __DIR__ . '/_header.php';

$stats = [
    'Kategori' => (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
    'Artikel' => (int) db()->query('SELECT COUNT(*) FROM articles')->fetchColumn(),
    'Banner' => (int) db()->query('SELECT COUNT(*) FROM banners')->fetchColumn(),
    'Pengaduan' => (int) db()->query('SELECT COUNT(*) FROM complaints')->fetchColumn(),
    'Admin' => (int) db()->query('SELECT COUNT(*) FROM admins')->fetchColumn(),
];
?>
<section class="admin-grid">
    <?php foreach ($stats as $label => $value): ?>
        <div class="admin-card">
            <span class="muted"><?= e($label) ?></span>
            <strong><?= $value ?></strong>
        </div>
    <?php endforeach; ?>
</section>
<section class="content-panel" style="margin-top:20px">
    <h2>Category Tree</h2>
    <?= render_category_tree(build_category_tree(all_categories())) ?>
</section>
<?php include __DIR__ . '/_footer.php'; ?>
