<?php
$pageTitle = 'Form Banner';
include __DIR__ . '/_header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$banner = ['title' => '', 'subtitle' => '', 'image' => null, 'link_url' => '', 'sort_order' => 0, 'is_active' => 1];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM banners WHERE id = ?');
    $stmt->execute([$id]);
    $banner = $stmt->fetch() ?: $banner;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $title = trim($_POST['title'] ?? '');
        $subtitle = trim($_POST['subtitle'] ?? '');
        $linkUrl = trim($_POST['link_url'] ?? '');
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $image = upload_image('image') ?? ($banner['image'] ?? null);

        if ($title === '') {
            $error = 'Judul banner wajib diisi.';
        } else {
            if ($id) {
                $stmt = db()->prepare('UPDATE banners SET title = ?, subtitle = ?, image = ?, link_url = ?, sort_order = ?, is_active = ? WHERE id = ?');
                $stmt->execute([$title, $subtitle, $image, $linkUrl, $sortOrder, $isActive, $id]);
                flash('Banner berhasil diperbarui.');
            } else {
                $stmt = db()->prepare('INSERT INTO banners (title, subtitle, image, link_url, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$title, $subtitle, $image, $linkUrl, $sortOrder, $isActive]);
                flash('Banner berhasil ditambahkan.');
            }
            redirect('admin/banners.php');
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
<form class="form-card" method="post" enctype="multipart/form-data">
    <div class="form-grid">
        <label>Judul<input type="text" name="title" required value="<?= e($_POST['title'] ?? $banner['title']) ?>"></label>
        <label>Link URL<input type="url" name="link_url" value="<?= e($_POST['link_url'] ?? $banner['link_url']) ?>"></label>
        <label>Urutan<input type="number" name="sort_order" value="<?= e((string) ($_POST['sort_order'] ?? $banner['sort_order'])) ?>"></label>
        <label>Gambar<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
        <label class="full">Subjudul<textarea name="subtitle"><?= e($_POST['subtitle'] ?? $banner['subtitle']) ?></textarea></label>
        <label class="full"><input type="checkbox" name="is_active" value="1" <?= ($_POST['is_active'] ?? $banner['is_active']) ? 'checked' : '' ?>> Aktif</label>
    </div>
    <div class="actions">
        <button type="submit">Simpan</button>
        <a class="button secondary" href="<?= e(url('admin/banners.php')) ?>">Batal</a>
    </div>
</form>
<?php include __DIR__ . '/_footer.php'; ?>
