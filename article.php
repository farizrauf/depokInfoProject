<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = db()->prepare('SELECT a.*, c.id AS category_id, c.name AS category_name, c.slug AS category_slug
    FROM articles a
    LEFT JOIN categories c ON c.id = a.category_id
    WHERE a.slug = ? AND a.status = "published"');
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Artikel tidak ditemukan';
} else {
    $pageTitle = $article['title'];
    $activeCategorySlug = $article['category_slug'];
}
$activePage = '';

$breadcrumbs = $article && $article['category_id'] ? category_breadcrumbs((int) $article['category_id']) : [];

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main class="app-layout">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <section class="main-content">
    <article class="content-panel">
        <?php if (!$article): ?>
            <h1>Artikel tidak ditemukan</h1>
            <p class="muted">Informasi yang kamu cari belum tersedia.</p>
        <?php else: ?>
            <nav class="breadcrumb">
                <a href="<?= e(url('index.php')) ?>">Beranda</a>
                <?php foreach ($breadcrumbs as $item): ?>
                    <span>/</span><a href="<?= e(url('category.php?slug=' . $item['slug'])) ?>"><?= e($item['name']) ?></a>
                <?php endforeach; ?>
            </nav>
            <p class="meta"><?= e($article['category_name']) ?> · <?= date('d M Y', strtotime($article['created_at'])) ?></p>
            <h1><?= e($article['title']) ?></h1>
            <img class="article-hero-img" src="<?= e(article_image($article['thumbnail'])) ?>" alt="<?= e($article['title']) ?>" style="width:100%;border-radius:8px;margin-top:18px;aspect-ratio:16/8;object-fit:cover;">
            <div class="article-body"><?= $article['content'] ?></div>
        <?php endif; ?>
    </article>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
