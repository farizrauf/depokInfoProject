<?php
$activeCategorySlug = $activeCategorySlug ?? '';
$activePage = $activePage ?? '';
$menuGroups = [
    [
        'label' => 'Tentang Depok',
        'slug' => 'tentang-depok',
        'icon' => 'info',
        'children' => [
            ['label' => 'Sejarah', 'slug' => 'sejarah'],
            ['label' => 'Profil', 'slug' => 'profil'],
            ['label' => 'Geografi', 'slug' => 'geografi'],
            ['label' => 'Peta', 'url' => url('peta.php'), 'page' => 'peta'],
        ],
    ],
    [
        'label' => 'Layanan Publik',
        'slug' => 'layanan-publik',
        'icon' => 'service',
        'children' => [
            ['label' => 'Kependudukan', 'slug' => 'catatan-sipil'],
            ['label' => 'Kesehatan', 'slug' => 'kesehatan'],
            ['label' => 'Pendidikan', 'slug' => 'pendidikan'],
            ['label' => 'Transportasi', 'slug' => 'transportasi'],
            ['label' => 'Sosial', 'slug' => 'sosial'],
        ],
    ],
    [
        'label' => 'UMKM',
        'slug' => 'umkm-ekonomi',
        'icon' => 'business',
        'children' => [
            ['label' => 'Direktori UMKM', 'slug' => 'daftar-umkm'],
            ['label' => 'Kuliner', 'slug' => 'kuliner-umkm'],
            ['label' => 'Fashion', 'slug' => 'fashion'],
            ['label' => 'Promosi', 'slug' => 'promosi'],
        ],
    ],
    [
        'label' => 'Pariwisata',
        'slug' => 'pariwisata-hiburan',
        'icon' => 'tourism',
        'children' => [
            ['label' => 'Tempat Wisata', 'slug' => 'tempat-wisata'],
            ['label' => 'Event', 'slug' => 'event'],
            ['label' => 'Kuliner', 'slug' => 'rekomendasi-kuliner'],
        ],
    ],
    [
        'label' => 'Fasilitas Umum',
        'slug' => 'fasilitas-umum',
        'icon' => 'facility',
        'children' => [
            ['label' => 'Pasar', 'slug' => 'pasar'],
            ['label' => 'Olahraga', 'slug' => 'olahraga'],
            ['label' => 'Perpustakaan', 'slug' => 'perpustakaan'],
        ],
    ],
    [
        'label' => 'Kontak',
        'slug' => 'kontak-pengaduan',
        'icon' => 'contact',
        'children' => [
            ['label' => 'Kontak Kota', 'slug' => 'kontak-kota'],
            ['label' => 'Pengaduan Warga', 'url' => url('pengaduan.php'), 'page' => 'pengaduan'],
        ],
    ],
];
?>
<aside class="public-sidebar" id="publicSidebar">
    <div class="sidebar-brand">
        <strong>Kota Depok</strong>
        <span>Smart City Portal</span>
    </div>
    <nav class="sidebar-nav" aria-label="Kategori utama">
        <?php foreach ($menuGroups as $group): ?>
            <?php
            $childSlugs = array_column(array_filter($group['children'], fn($item) => isset($item['slug'])), 'slug');
            $childPages = array_column(array_filter($group['children'], fn($item) => isset($item['page'])), 'page');
            $isOpen = $activeCategorySlug === $group['slug'] || in_array($activeCategorySlug, $childSlugs, true) || in_array($activePage, $childPages, true);
            ?>
            <div class="sidebar-group <?= $isOpen ? 'is-open' : '' ?>">
                <button class="sidebar-link" type="button" aria-expanded="<?= $isOpen ? 'true' : 'false' ?>">
                    <span><?= e($group['label']) ?></span>
                    <span class="nav-caret" aria-hidden="true"></span>
                </button>
                <div class="sidebar-submenu">
                    <a class="<?= $activeCategorySlug === $group['slug'] ? 'active' : '' ?>" href="<?= e(url('category.php?slug=' . $group['slug'])) ?>">Ringkasan</a>
                    <?php foreach ($group['children'] as $child): ?>
                        <?php $href = $child['url'] ?? url('category.php?slug=' . $child['slug']); ?>
                        <?php $active = (isset($child['slug']) && $activeCategorySlug === $child['slug']) || (isset($child['page']) && $activePage === $child['page']); ?>
                        <a class="<?= $active ? 'active' : '' ?>" href="<?= e($href) ?>"><?= e($child['label']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </nav>
</aside>
