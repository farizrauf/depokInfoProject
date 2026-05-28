<?php
$pageTitle = 'Banner';
include __DIR__ . '/_header.php';

$banners = db()->query('SELECT * FROM banners ORDER BY sort_order, id DESC')->fetchAll();
?>
<div class="actions"><a class="button" href="<?= e(url('admin/banner-form.php')) ?>">Tambah Banner</a></div>
<div class="table-wrap" style="margin-top:16px">
    <table>
        <thead><tr><th>Judul</th><th>Link</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($banners as $banner): ?>
            <tr>
                <td><?= e($banner['title']) ?></td>
                <td><?= e($banner['link_url'] ?: '-') ?></td>
                <td><?= (int) $banner['sort_order'] ?></td>
                <td><?= $banner['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>
                <td>
                    <a href="<?= e(url('admin/banner-form.php?id=' . $banner['id'])) ?>">Edit</a> ·
                    <a href="<?= e(url('admin/banner-delete.php?id=' . $banner['id'])) ?>" onclick="return confirm('Hapus banner ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
