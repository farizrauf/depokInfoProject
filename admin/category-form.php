<?php
$pageTitle = 'Form Kategori';
include __DIR__ . '/_header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$category = ['name' => '', 'parent_id' => null, 'description' => ''];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    $category = $stmt->fetch() ?: $category;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $parentId = $_POST['parent_id'] !== '' ? (int) $_POST['parent_id'] : null;
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $error = 'Nama kategori wajib diisi.';
    } elseif ($id && $parentId === $id) {
        $error = 'Parent kategori tidak boleh dirinya sendiri.';
    } else {
        $slug = unique_slug('categories', $name, $id);
        if ($id) {
            $stmt = db()->prepare('UPDATE categories SET parent_id = ?, name = ?, slug = ?, description = ? WHERE id = ?');
            $stmt->execute([$parentId, $name, $slug, $description, $id]);
            flash('Kategori berhasil diperbarui.');
        } else {
            $stmt = db()->prepare('INSERT INTO categories (parent_id, name, slug, description) VALUES (?, ?, ?, ?)');
            $stmt->execute([$parentId, $name, $slug, $description]);
            flash('Kategori berhasil ditambahkan.');
        }
        redirect('admin/categories.php');
    }
}
?>
<?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
<form class="form-card" method="post">
    <div class="form-grid">
        <label>Nama Kategori
            <input type="text" name="name" required value="<?= e($_POST['name'] ?? $category['name']) ?>">
        </label>
        <label>Parent
            <select name="parent_id">
                <option value="">Kategori Utama</option>
                <?= category_options((int) ($_POST['parent_id'] ?? $category['parent_id']), $id) ?>
            </select>
        </label>
        <label class="full">Deskripsi
            <textarea name="description"><?= e($_POST['description'] ?? $category['description']) ?></textarea>
        </label>
    </div>
    <div class="actions">
        <button type="submit">Simpan</button>
        <a class="button secondary" href="<?= e(url('admin/categories.php')) ?>">Batal</a>
    </div>
</form>
<?php include __DIR__ . '/_footer.php'; ?>
