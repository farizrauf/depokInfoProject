<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$status = $_GET['status'] ?? '';
if ($id && in_array($status, ['baru', 'diproses', 'selesai'], true)) {
    $stmt = db()->prepare('UPDATE complaints SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);
    flash('Status pengaduan berhasil diperbarui.');
}
redirect('admin/complaints.php');
