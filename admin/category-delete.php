<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
if ($id) {
    $stmt = db()->prepare('SELECT COUNT(*) FROM categories WHERE parent_id = ?');
    $stmt->execute([$id]);
    $children = (int) $stmt->fetchColumn();
    $stmt = db()->prepare('SELECT COUNT(*) FROM articles WHERE category_id = ?');
    $stmt->execute([$id]);
    $articles = (int) $stmt->fetchColumn();

    if ($children || $articles) {
        flash('Kategori tidak bisa dihapus karena masih memiliki subkategori atau artikel.', 'error');
    } else {
        $stmt = db()->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        flash('Kategori berhasil dihapus.');
    }
}
redirect('admin/categories.php');
