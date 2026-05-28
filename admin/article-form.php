<?php
$pageTitle = 'Form Artikel';
include __DIR__ . '/_header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$article = ['title' => '', 'category_id' => null, 'content' => '', 'thumbnail' => null, 'status' => 'published'];
if ($id) {
    $stmt = db()->prepare('SELECT * FROM articles WHERE id = ?');
    $stmt->execute([$id]);
    $article = $stmt->fetch() ?: $article;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $title = trim($_POST['title'] ?? '');
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $content = trim($_POST['content'] ?? '');
        $status = in_array($_POST['status'] ?? 'draft', ['draft', 'published'], true) ? $_POST['status'] : 'draft';
        $thumbnail = upload_image('thumbnail') ?? ($article['thumbnail'] ?? null);

        if ($title === '' || !$categoryId || $content === '') {
            $error = 'Judul, kategori, dan konten wajib diisi.';
        } else {
            $slug = unique_slug('articles', $title, $id);
            if ($id) {
                $stmt = db()->prepare('UPDATE articles SET category_id = ?, title = ?, slug = ?, content = ?, thumbnail = ?, status = ? WHERE id = ?');
                $stmt->execute([$categoryId, $title, $slug, $content, $thumbnail, $status, $id]);
                flash('Artikel berhasil diperbarui.');
            } else {
                $stmt = db()->prepare('INSERT INTO articles (category_id, title, slug, content, thumbnail, status) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$categoryId, $title, $slug, $content, $thumbnail, $status]);
                flash('Artikel berhasil ditambahkan.');
            }
            redirect('admin/articles.php');
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
<form class="form-card" method="post" enctype="multipart/form-data">
    <div class="form-grid">
        <label>Judul
            <input type="text" name="title" required value="<?= e($_POST['title'] ?? $article['title']) ?>">
        </label>
        <label>Kategori
            <select name="category_id" required>
                <option value="">Pilih kategori</option>
                <?= category_options((int) ($_POST['category_id'] ?? $article['category_id'])) ?>
            </select>
        </label>
        <label>Status
            <select name="status">
                <option value="published" <?= ($_POST['status'] ?? $article['status']) === 'published' ? 'selected' : '' ?>>Published</option>
                <option value="draft" <?= ($_POST['status'] ?? $article['status']) === 'draft' ? 'selected' : '' ?>>Draft</option>
            </select>
        </label>
        <label>Thumbnail
            <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp">
        </label>
        <label class="full">Konten HTML
            <textarea name="content" required><?= e($_POST['content'] ?? $article['content']) ?></textarea>
        </label>
    </div>
    <div class="actions">
        <button type="submit">Simpan</button>
        <a class="button secondary" href="<?= e(url('admin/articles.php')) ?>">Batal</a>
    </div>
</form>
<?php include __DIR__ . '/_footer.php'; ?>
