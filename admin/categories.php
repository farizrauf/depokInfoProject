<?php
$pageTitle = 'Kategori Tree';
include __DIR__ . '/_header.php';

$search = trim($_GET['q'] ?? '');
$where = $search !== '' ? 'WHERE c.name LIKE ? OR p.name LIKE ?' : '';
$params = $search !== '' ? ['%' . $search . '%', '%' . $search . '%'] : [];
$stmt = db()->prepare("SELECT c.*, p.name AS parent_name FROM categories c LEFT JOIN categories p ON p.id = c.parent_id {$where} ORDER BY COALESCE(c.parent_id, 0), c.name");
$stmt->execute($params);
$categories = $stmt->fetchAll();
?>
<div class="actions">
    <a class="button" href="<?= e(url('admin/category-form.php')) ?>">Tambah Kategori</a>
    <form method="get" class="search-box">
        <input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari kategori">
        <button type="submit">Cari</button>
    </form>
</div>
<div class="table-wrap" style="margin-top:16px">
    <table>
        <thead><tr><th>Nama</th><th>Parent</th><th>Slug</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= e($category['name']) ?></td>
                <td><?= e($category['parent_name'] ?? '-') ?></td>
                <td><?= e($category['slug']) ?></td>
                <td><?= e(excerpt($category['description'] ?? '', 80)) ?></td>
                <td>
                    <a href="<?= e(url('admin/category-form.php?id=' . $category['id'])) ?>">Edit</a> ·
                    <a href="<?= e(url('admin/category-delete.php?id=' . $category['id'])) ?>" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<section class="content-panel" style="margin-top:18px">
    <h2>Preview Hierarki</h2>
    <?= render_category_tree(build_category_tree(all_categories())) ?>
</section>
<?php include __DIR__ . '/_footer.php'; ?>
