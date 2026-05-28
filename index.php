<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Beranda';
$q = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 8;
$offset = ($page - 1) * $perPage;

$where = 'WHERE a.status = "published"';
$params = [];
if ($q !== '') {
    $where .= ' AND (a.title LIKE ? OR a.content LIKE ? OR c.name LIKE ?)';
    $keyword = '%' . $q . '%';
    $params = [$keyword, $keyword, $keyword];
}

$countStmt = db()->prepare("SELECT COUNT(*) FROM articles a LEFT JOIN categories c ON c.id = a.category_id {$where}");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();

$stmt = db()->prepare("SELECT a.*, c.name AS category_name, c.slug AS category_slug
    FROM articles a
    LEFT JOIN categories c ON c.id = a.category_id
    {$where}
    ORDER BY a.created_at DESC
    LIMIT {$perPage} OFFSET {$offset}");
$stmt->execute($params);
$articles = $stmt->fetchAll();

$banner = db()->query('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order, id DESC LIMIT 1')->fetch();
$heroImage = $banner && !empty($banner['image']) ? article_image($banner['image']) : url('assets/img/hero-depok.svg');
$stats = [
    'Kategori' => (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
    'Informasi' => (int) db()->query('SELECT COUNT(*) FROM articles WHERE status = "published"')->fetchColumn(),
    'Laporan' => (int) db()->query('SELECT COUNT(*) FROM complaints')->fetchColumn(),
];
$quickLinks = [
    ['title' => 'Layanan Publik', 'desc' => 'Kependudukan, kesehatan, pendidikan, transportasi, dan sosial.', 'href' => url('category.php?slug=layanan-publik'), 'icon' => 'LP'],
    ['title' => 'Pengaduan Warga', 'desc' => 'Kirim laporan lingkungan, layanan, atau fasilitas kota.', 'href' => url('pengaduan.php'), 'icon' => 'PG'],
    ['title' => 'Peta Layanan', 'desc' => 'Lihat titik layanan penting di sekitar Depok.', 'href' => url('peta.php'), 'icon' => 'PT'],
    ['title' => 'UMKM Lokal', 'desc' => 'Direktori usaha, promosi, kuliner, fashion, dan jasa.', 'href' => url('category.php?slug=umkm-ekonomi'), 'icon' => 'UM'],
];

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main class="app-layout">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <section class="main-content">
        <section class="home-hero" style="--hero-image: url('<?= e($heroImage) ?>')">
            <div class="home-hero-copy">
                <p class="eyebrow">Smart City Portal</p>
                <h1><?= e($banner['title'] ?? 'InfoDepok') ?></h1>
                <p><?= e($banner['subtitle'] ?? 'Portal informasi Kota Depok untuk layanan publik, UMKM, wisata, fasilitas umum, berita, dan pengaduan warga.') ?></p>
                <form class="hero-search" method="get" action="<?= e(url('index.php')) ?>">
                    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari layanan, berita, UMKM, atau lokasi...">
                    <button type="submit">Cari</button>
                </form>
            </div>
            <div class="hero-summary" aria-label="Ringkasan portal">
                <?php foreach ($stats as $label => $value): ?>
                    <div>
                        <strong><?= number_format($value) ?></strong>
                        <span><?= e($label) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="quick-grid" aria-label="Akses cepat">
            <?php foreach ($quickLinks as $item): ?>
                <a class="quick-card" href="<?= e($item['href']) ?>">
                    <span><?= e($item['icon']) ?></span>
                    <strong><?= e($item['title']) ?></strong>
                    <small><?= e($item['desc']) ?></small>
                </a>
            <?php endforeach; ?>
        </section>

        <section class="home-dashboard">
            <section class="content-panel latest-panel">
                <div class="section-heading">
                    <div>
                        <h2><?= $q !== '' ? 'Hasil pencarian' : 'Informasi Terbaru' ?></h2>
                        <p class="muted"><?= $total ?> informasi ditemukan<?= $q !== '' ? ' untuk "' . e($q) . '"' : '' ?>.</p>
                    </div>
                    <a class="button secondary compact" href="<?= e(url('category.php?slug=berita')) ?>">Lihat berita</a>
                </div>
                <div class="featured-list">
                    <?php foreach ($articles as $article): ?>
                        <article class="featured-item">
                            <a href="<?= e(url('article.php?slug=' . $article['slug'])) ?>">
                                <img src="<?= e(article_image($article['thumbnail'])) ?>" alt="<?= e($article['title']) ?>">
                            </a>
                            <div>
                                <p class="meta"><?= e($article['category_name'] ?? 'Tanpa kategori') ?> &middot; <?= date('d M Y', strtotime($article['created_at'])) ?></p>
                                <h3><a href="<?= e(url('article.php?slug=' . $article['slug'])) ?>"><?= e($article['title']) ?></a></h3>
                                <p><?= e(excerpt($article['content'], 120)) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php if (!$articles): ?>
                    <p class="muted">Belum ada artikel yang cocok.</p>
                <?php endif; ?>
                <?php $pages = (int) ceil($total / $perPage); ?>
                <?php if ($pages > 1): ?>
                    <nav class="pagination">
                        <?php for ($i = 1; $i <= $pages; $i++): ?>
                            <?php if ($i === $page): ?>
                                <span class="active"><?= $i ?></span>
                            <?php else: ?>
                                <a href="<?= e(url('index.php?page=' . $i . ($q !== '' ? '&q=' . urlencode($q) : ''))) ?>"><?= $i ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>
            </section>

            <aside class="home-side">
                <div class="mini-panel map-preview">
                    <h3>Peta Interaktif</h3>
                    <p class="muted">Temukan Balai Kota, MPP, fasilitas kesehatan, dan transportasi.</p>
                    <a class="button" href="<?= e(url('peta.php')) ?>">Buka Peta</a>
                </div>
                <div class="mini-panel complaint-preview">
                    <h3>Pengaduan Warga</h3>
                    <p class="muted">Laporkan kendala layanan publik atau fasilitas umum.</p>
                    <a class="button secondary" href="<?= e(url('pengaduan.php')) ?>">Kirim Pengaduan</a>
                </div>
                <div class="mini-panel">
                    <h3>Kategori Populer</h3>
                    <div class="chip-list">
                        <a href="<?= e(url('category.php?slug=layanan-publik')) ?>">Layanan</a>
                        <a href="<?= e(url('category.php?slug=transportasi')) ?>">Transportasi</a>
                        <a href="<?= e(url('category.php?slug=pariwisata-hiburan')) ?>">Wisata</a>
                        <a href="<?= e(url('category.php?slug=fasilitas-umum')) ?>">Fasum</a>
                    </div>
                </div>
            </aside>
        </section>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
