<?php
$pageTitle = 'User Admin';
include __DIR__ . '/_header.php';

$users = db()->query('SELECT id, name, email, created_at FROM admins ORDER BY name')->fetchAll();
?>
<div class="actions"><a class="button" href="<?= e(url('admin/user-form.php')) ?>">Tambah Admin</a></div>
<div class="table-wrap" style="margin-top:16px">
    <table>
        <thead><tr><th>Nama</th><th>Email</th><th>Dibuat</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= e($user['name']) ?></td>
                <td><?= e($user['email']) ?></td>
                <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                <td><a href="<?= e(url('admin/user-delete.php?id=' . $user['id'])) ?>" onclick="return confirm('Hapus admin ini?')">Hapus</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
