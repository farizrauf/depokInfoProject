<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/map_locations.php';

$pageTitle = 'Peta Interaktif';
$activePage = 'peta';
$activeCategorySlug = 'tentang-depok';
$mapCategories = map_location_categories();
$locations = map_locations();
$defaultLocation = $locations[0] ?? null;
$totalLocations = count($locations);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main class="app-layout">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <section class="main-content">
        <section class="content-panel service-panel map-page">
            <nav class="breadcrumb"><a href="<?= e(url('index.php')) ?>">Beranda</a><span>/</span><span>Peta</span></nav>
            <div class="service-heading">
                <div>
                    <h1>Peta Interaktif Kota Depok</h1>
                    <p class="muted">Jelajahi <?= $totalLocations ?> titik layanan penting di Kota Depok. Filter menurut kategori, lalu pilih lokasi untuk melihat peta.</p>
                </div>
                <a class="button" href="<?= e(url('pengaduan.php')) ?>">Buat Pengaduan</a>
            </div>

            <div class="map-filters" role="tablist" aria-label="Filter kategori peta">
                <?php foreach ($mapCategories as $index => $cat): ?>
                    <button
                        type="button"
                        class="map-filter-chip"
                        data-category="<?= e($cat['id']) ?>"
                        role="tab"
                        aria-selected="false">
                        <span class="map-filter-icon"><?= location_type_icon($cat['icon']) ?></span>
                        <?= e($cat['label']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <p class="filter-notice muted" id="mapFilterNotice">Silakan pilih filter terlebih dahulu.</p>

            <div class="map-layout">
                <div class="map-card">
                    <iframe
                        id="depokMap"
                        title="Peta Kota Depok"
                        src="https://www.openstreetmap.org/export/embed.html?bbox=106.733,-6.455,106.865,-6.345&amp;layer=mapnik&amp;marker=<?= e($defaultLocation['lat'] ?? '-6.4025') ?>,<?= e($defaultLocation['lng'] ?? '106.7942') ?>"
                        loading="lazy"></iframe>
                </div>
                <div class="location-panel">
                    <div class="location-search">
                        <input type="search" id="mapLocationSearch" placeholder="Cari nama lokasi..." aria-label="Cari lokasi di peta">
                    </div>
                    <p class="location-count muted" id="mapLocationCount"><?= $totalLocations ?> lokasi ditampilkan</p>
                    <div class="location-list" id="mapLocationList">
                        <?php foreach ($locations as $index => $location): ?>
                            <div
                                class="location-item <?= $index === 0 ? 'active' : '' ?>"
                                role="button"
                                tabindex="0"
                                data-lat="<?= e($location['lat']) ?>"
                                data-lng="<?= e($location['lng']) ?>"
                                data-category="<?= e($location['category']) ?>"
                                data-name="<?= e(mb_strtolower($location['name'])) ?>">
                                <span class="location-item-icon"><?= location_type_icon($location['icon']) ?></span>
                                <span class="location-item-body">
                                    <span class="location-type"><?= e($location['subtype']) ?></span>
                                    <strong><?= e($location['name']) ?></strong>
                                    <small><?= e($location['address']) ?></small>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="location-empty muted" id="mapLocationEmpty" hidden>Tidak ada lokasi yang cocok dengan filter atau pencarian.</p>
                </div>
            </div>
        </section>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
