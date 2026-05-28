<header class="site-header">
    <button class="sidebar-toggle" type="button" aria-label="Buka menu" aria-controls="publicSidebar">Menu</button>
    <a class="top-brand" href="<?= e(url('index.php')) ?>">Depok<span>Info</span></a>
    <nav class="top-nav" aria-label="Navigasi cepat">
        <a href="<?= e(url('index.php')) ?>">Beranda</a>
        <a href="<?= e(url('category.php?slug=berita')) ?>">Berita</a>
        <a href="<?= e(url('peta.php')) ?>">Peta</a>
    </nav>
    <form class="top-search" method="get" action="<?= e(url('index.php')) ?>">
        <input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Cari...">
    </form>
    <div class="top-actions">
        <a class="button secondary compact" href="<?= e(url('admin/login.php')) ?>">Masuk</a>
        <a class="button compact" href="<?= e(url('pengaduan.php')) ?>">Pengaduan</a>
    </div>
</header>
