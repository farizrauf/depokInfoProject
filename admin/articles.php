<?php
$pageTitle = 'Artikel';
include __DIR__ . '/_header.php';

$search = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$where = $search !== '' ? 'WHERE a.title LIKE ? OR c.name LIKE ?' : '';
$params = $search !== '' ? ['%' . $search . '%', '%' . $search . '%'] : [];

$countStmt = db()->prepare("SELECT COUNT(*) FROM articles a LEFT JOIN categories c ON c.id = a.category_id {$where}");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();

$stmt = db()->prepare("SELECT a.*, c.name AS category_name FROM articles a LEFT JOIN categories c ON c.id = a.category_id {$where} ORDER BY a.created_at DESC LIMIT {$perPage} OFFSET {$offset}");
$stmt->execute($params);
$articles = $stmt->fetchAll();
?>
<div class="actions">
    <a class="button" href="<?= e(url('admin/article-form.php')) ?>">Tambah Artikel</a>
    <form method="get" class="search-box">
        <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari artikel">
        <button type="submit">Cari</button>
    </form>
</div>
<div class="table-wrap" style="margin-top:16px">
    <table>
        <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($articles as $article): ?>
            <tr>
                <td><?= e($article['title']) ?></td>
                <td><?= e($article['category_name'] ?? '-') ?></td>
                <td><?= e($article['status']) ?></td>
                <td><?= date('d M Y', strtotime($article['created_at'])) ?></td>
                <td>
                    <a href="<?= e(url('article.php?slug=' . $article['slug'])) ?>" target="_blank">Lihat</a> ·
                    <a href="<?= e(url('admin/article-form.php?id=' . $article['id'])) ?>">Edit</a> ·
                    <a href="<?= e(url('admin/article-delete.php?id=' . $article['id'])) ?>" onclick="return confirm('Hapus artikel ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php $pages = (int) ceil($total / $perPage); ?>
<?php if ($pages > 1): ?>
    <nav class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <?php if ($i === $page): ?><span class="active"><?= $i ?></span>
            <?php else: ?><a href="<?= e(url('admin/articles.php?page=' . $i . ($search !== '' ? '&q=' . urlencode($search) : ''))) ?>"><?= $i ?></a><?php endif; ?>
        <?php endfor; ?>
    </nav>
<?php endif; ?>
<?php include __DIR__ . '/_footer.php'; ?>
