<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
if ($id) {
    $stmt = db()->prepare('DELETE FROM banners WHERE id = ?');
    $stmt->execute([$id]);
    flash('Banner berhasil dihapus.');
}
redirect('admin/banners.php');
