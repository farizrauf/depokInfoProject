<?php
$pageTitle = 'Pengaduan';
include __DIR__ . '/_header.php';

$status = $_GET['status'] ?? '';
$where = in_array($status, ['baru', 'diproses', 'selesai'], true) ? 'WHERE status = ?' : '';
$params = $where ? [$status] : [];

$stmt = db()->prepare("SELECT * FROM complaints {$where} ORDER BY created_at DESC");
$stmt->execute($params);
$complaints = $stmt->fetchAll();
?>
<div class="actions">
    <a class="button secondary" href="<?= e(url('admin/complaints.php')) ?>">Semua</a>
    <a class="button secondary" href="<?= e(url('admin/complaints.php?status=baru')) ?>">Baru</a>
    <a class="button secondary" href="<?= e(url('admin/complaints.php?status=diproses')) ?>">Diproses</a>
    <a class="button secondary" href="<?= e(url('admin/complaints.php?status=selesai')) ?>">Selesai</a>
</div>
<div class="table-wrap" style="margin-top:16px">
    <table>
        <thead><tr><th>Pelapor</th><th>Kategori</th><th>Lokasi</th><th>Pesan</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($complaints as $complaint): ?>
            <tr>
                <td>
                    <strong><?= e($complaint['name']) ?></strong><br>
                    <small><?= e($complaint['email'] ?: '-') ?> · <?= e($complaint['phone'] ?: '-') ?></small>
                </td>
                <td><?= e($complaint['category']) ?></td>
                <td><?= e($complaint['location'] ?: '-') ?></td>
                <td><?= e(excerpt($complaint['message'], 120)) ?></td>
                <td>
                    <?php
                    $badgeClass = '';
                    $statusLabel = '';
                    switch ($complaint['status']) {
                        case 'baru':
                            $badgeClass = 'badge-info';
                            $statusLabel = 'Baru';
                            break;
                        case 'diproses':
                            $badgeClass = 'badge-warning';
                            $statusLabel = 'Diproses';
                            break;
                        case 'selesai':
                            $badgeClass = 'badge-success';
                            $statusLabel = 'Selesai';
                            break;
                        default:
                            $badgeClass = 'badge-secondary';
                            $statusLabel = ucfirst($complaint['status'] ?: 'Baru');
                            break;
                    }
                    ?>
                    <span class="badge <?= $badgeClass ?>"><?= e($statusLabel) ?></span>
                </td>
                <td><?= date('d M Y H:i', strtotime($complaint['created_at'])) ?></td>
                <td>
                    <div class="action-buttons">
                        <?php if ($complaint['status'] !== 'baru'): ?>
                            <a class="button compact secondary" href="<?= e(url('admin/complaint-status.php?id=' . $complaint['id'] . '&status=baru')) ?>">Set Baru</a>
                        <?php endif; ?>
                        
                        <?php if ($complaint['status'] !== 'diproses'): ?>
                            <a class="button compact warning-btn" href="<?= e(url('admin/complaint-status.php?id=' . $complaint['id'] . '&status=diproses')) ?>">Proses</a>
                        <?php endif; ?>
                        
                        <?php if ($complaint['status'] !== 'selesai'): ?>
                            <a class="button compact success-btn" href="<?= e(url('admin/complaint-status.php?id=' . $complaint['id'] . '&status=selesai')) ?>">Selesai</a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php if (!$complaints): ?><p class="muted">Belum ada pengaduan.</p><?php endif; ?>
<?php include __DIR__ . '/_footer.php'; ?>
