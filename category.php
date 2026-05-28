<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = db()->prepare('SELECT * FROM categories WHERE slug = ?');
$stmt->execute([$slug]);
$category = $stmt->fetch();
if (!$category) {
    http_response_code(404);
    $pageTitle = 'Kategori tidak ditemukan';
}

$pageTitle = $category ? $category['name'] : 'Kategori tidak ditemukan';
$activeCategorySlug = $category['slug'] ?? null;
$activePage = '';
$articles = [];
$breadcrumbs = [];

if ($category) {
    $breadcrumbs = category_breadcrumbs((int) $category['id']);
    $stmt = db()->prepare('SELECT a.*, c.name AS category_name
        FROM articles a
        LEFT JOIN categories c ON c.id = a.category_id
        WHERE a.status = "published" AND a.category_id = ?
        ORDER BY a.created_at DESC');
    $stmt->execute([(int) $category['id']]);
    $articles = $stmt->fetchAll();
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main class="app-layout">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <section class="main-content">
    <section class="content-panel service-panel">
        <?php if (!$category): ?>
            <h1>Kategori tidak ditemukan</h1>
            <p class="muted">Kategori yang kamu cari belum tersedia.</p>
        <?php else: ?>
            <nav class="breadcrumb">
                <a href="<?= e(url('index.php')) ?>">Beranda</a>
                <?php foreach ($breadcrumbs as $item): ?>
                    <span>/</span><a href="<?= e(url('category.php?slug=' . $item['slug'])) ?>"><?= e($item['name']) ?></a>
                <?php endforeach; ?>
            </nav>
            <h1><?= e($category['name']) ?></h1>
            <p class="muted"><?= e($category['description']) ?></p>
            <div class="article-grid">
                <?php foreach ($articles as $article): ?>
                    <article class="article-card">
                        <a href="<?= e(url('article.php?slug=' . $article['slug'])) ?>">
                            <img src="<?= e(article_image($article['thumbnail'])) ?>" alt="<?= e($article['title']) ?>">
                        </a>
                        <div class="article-card-body">
                            <p class="meta"><?= e($article['category_name']) ?> · <?= date('d M Y', strtotime($article['created_at'])) ?></p>
                            <h3><a href="<?= e(url('article.php?slug=' . $article['slug'])) ?>"><?= e($article['title']) ?></a></h3>
                            <p><?= e(excerpt($article['content'])) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php if (!$articles): ?>
                <p class="muted">Belum ada artikel pada kategori ini.</p>
            <?php endif; ?>
        <?php endif; ?>
    </section>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
