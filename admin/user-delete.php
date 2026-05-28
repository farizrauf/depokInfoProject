<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
if ($id && $id !== (int) current_admin()['id']) {
    $stmt = db()->prepare('DELETE FROM admins WHERE id = ?');
    $stmt->execute([$id]);
    flash('Admin berhasil dihapus.');
} else {
    flash('Admin aktif tidak bisa menghapus akunnya sendiri.', 'error');
}
redirect('admin/users.php');
