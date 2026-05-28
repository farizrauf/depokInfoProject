<?php
$pageTitle = 'Tambah Admin';
include __DIR__ . '/_header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Nama, email valid, dan password minimal 6 karakter wajib diisi.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO admins (name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            flash('Admin berhasil ditambahkan.');
            redirect('admin/users.php');
        } catch (Throwable) {
            $error = 'Email sudah digunakan.';
        }
    }
}
?>
<?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
<form class="form-card" method="post">
    <div class="form-grid">
        <label>Nama<input type="text" name="name" required value="<?= e($_POST['name'] ?? '') ?>"></label>
        <label>Email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
        <label class="full">Password<input type="password" name="password" required minlength="6"></label>
    </div>
    <div class="actions">
        <button type="submit">Simpan</button>
        <a class="button secondary" href="<?= e(url('admin/users.php')) ?>">Batal</a>
    </div>
</form>
<?php include __DIR__ . '/_footer.php'; ?>
