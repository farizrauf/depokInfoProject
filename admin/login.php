<?php
require_once __DIR__ . '/../includes/functions.php';

if (current_admin()) {
    redirect('admin/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = db()->prepare('SELECT * FROM admins WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin'] = ['id' => $admin['id'], 'name' => $admin['name'], 'email' => $admin['email']];
        redirect('admin/index.php');
    }
    $error = 'Email atau password tidak sesuai.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - <?= APP_NAME ?></title>
    <?php include __DIR__ . '/../includes/head-fonts.php'; ?>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="login-page admin-app">
    <form class="login-card" method="post">
        <h1>Admin <?= APP_NAME ?></h1>
        <p class="muted">Masuk untuk mengelola kategori, artikel, banner, dan user.</p>
        <?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
        <p><label>Email<br><input type="email" name="email" required value="<?= e($_POST['email'] ?? 'admin@infodepok.local') ?>"></label></p>
        <p><label>Password<br><input type="password" name="password" required placeholder="admin123"></label></p>
        <button type="submit">Login</button>
    </form>
</body>
</html>
