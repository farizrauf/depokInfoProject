<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
if ($id) {
    $stmt = db()->prepare('DELETE FROM articles WHERE id = ?');
    $stmt->execute([$id]);
    flash('Artikel berhasil dihapus.');
}
redirect('admin/articles.php');
