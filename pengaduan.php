<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Form Pengaduan';
$activePage = 'pengaduan';
$activeCategorySlug = 'kontak-pengaduan';
$errors = [];
$success = false;
$complaintId = null;
$statusFlow = complaint_statuses();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') {
        $errors[] = 'Nama wajib diisi.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if ($category === '') {
        $errors[] = 'Kategori pengaduan wajib dipilih.';
    }
    if ($message === '') {
        $errors[] = 'Isi pengaduan wajib diisi.';
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO complaints (name, email, phone, category, location, message) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $email, $phone, $category, $location, $message]);
        $complaintId = (int) db()->lastInsertId();
        $success = true;
        $_POST = [];
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main class="app-layout">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <section class="main-content">
        <section class="content-panel service-panel complaint-page">
            <nav class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Beranda</a><span>/</span><span>Pengaduan</span></nav>
            <div class="service-heading">
                <div>
                    <h1>Form Pengaduan Warga</h1>
                    <p class="muted">Laporkan masalah layanan publik, infrastruktur, kebersihan, keamanan, atau hal lain terkait Kota Depok.</p>
                </div>
                <a class="button secondary map-cta" href="<?= e(url('peta.php')) ?>">Lihat Peta Layanan</a>
            </div>

            <?php if ($errors): ?>
                <div class="flash error" role="alert"><?= e(implode(' ', $errors)) ?></div>
            <?php endif; ?>

            <div class="service-grid">
                <form class="form-card complaint-form" method="post" novalidate>
                    <h2 class="form-card-title">Data Pengaduan</h2>
                    <div class="form-grid">
                        <label class="field-label">Nama Lengkap
                            <input type="text" name="name" required autocomplete="name" value="<?= e($_POST['name'] ?? '') ?>">
                        </label>
                        <label class="field-label">Email
                            <input type="email" name="email" autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="opsional">
                        </label>
                        <label class="field-label">No. HP
                            <input type="tel" name="phone" autocomplete="tel" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="opsional">
                        </label>
                        <label class="field-label">Kategori
                            <select name="category" required>
                                <?php $sel = $_POST['category'] ?? ''; ?>
                                <option value="">Pilih kategori</option>
                                <?php foreach (['Infrastruktur', 'Layanan Publik', 'Kebersihan', 'Keamanan', 'Kesehatan', 'Pendidikan', 'Lainnya'] as $item): ?>
                                    <option value="<?= e($item) ?>" <?= $sel === $item ? 'selected' : '' ?>><?= e($item) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="field-label full">Lokasi Kejadian
                            <input type="text" name="location" value="<?= e($_POST['location'] ?? '') ?>" placeholder="Jl. Margonda Raya, Pancoran Mas">
                        </label>
                        <label class="field-label full">Isi Pengaduan
                            <textarea name="message" required rows="6" placeholder="Jelaskan kronologi dan detail yang perlu ditindaklanjuti."><?= e($_POST['message'] ?? '') ?></textarea>
                        </label>
                    </div>
                    <div class="actions">
                        <button type="submit" class="button">Kirim Pengaduan</button>
                    </div>
                </form>

                <aside class="info-stack">
                    <div class="info-card">
                        <h3>Kanal Resmi</h3>
                        <p class="muted">Untuk kondisi darurat, hubungi nomor darurat nasional atau instansi terkait.</p>
                        <p><strong>Call Center Pemkot: 0811-123-2222</strong></p>
                    </div>
                    <div class="info-card accent">
                        <h3>Alur Status Laporan</h3>
                        <div class="status-steps">
                            <?php foreach ($statusFlow as $key => $meta): ?>
                                <span class="status-step <?= $key === 'baru' ? 'is-current' : '' ?>"><?= e($meta['label']) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <p class="muted" style="margin-top:12px">Setelah dikirim, laporan berstatus <strong>Baru</strong> dan akan diproses admin.</p>
                    </div>
                </aside>
            </div>
        </section>
    </section>
</main>

<?php if ($success): ?>
<div class="modal-overlay is-open" id="complaintSuccessModal" role="dialog" aria-modal="true" aria-labelledby="successModalTitle">
    <div class="modal-card">
        <div class="modal-icon success" aria-hidden="true">✓</div>
        <h2 id="successModalTitle">Pengaduan Berhasil Dikirim</h2>
        <p class="muted">Terima kasih. Laporan Anda sudah kami terima dan akan segera ditinjau.</p>
        <?php if ($complaintId): ?>
            <p class="modal-highlight">Nomor laporan: <strong>#<?= $complaintId ?></strong></p>
        <?php endif; ?>
        <div class="status-steps" style="margin:18px 0">
            <span class="status-step is-done is-current">Baru</span>
            <span class="status-step">Diproses</span>
            <span class="status-step">Selesai</span>
        </div>
        <p class="muted modal-note">Admin akan memperbarui status ke <em>Diproses</em> saat ditindaklanjuti, lalu <em>Selesai</em> jika sudah rampung.</p>
        <div class="modal-actions">
            <button type="button" class="button" data-modal-close>Tutup</button>
            <a class="button secondary" href="<?= e(url('index.php')) ?>">Beranda</a>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
