<?php
declare(strict_types=1);

/**
 * Data titik peta Kota Depok - Dibatasi 5 lokasi per kategori
 */
function map_location_categories(): array
{
    return [
        ['id' => 'pemerintahan', 'label' => 'Pemerintahan', 'icon' => 'government'],
        ['id' => 'layanan-publik', 'label' => 'Layanan Publik', 'icon' => 'service'],
        ['id' => 'kesehatan', 'label' => 'Kesehatan', 'icon' => 'health'],
        ['id' => 'transportasi', 'label' => 'Transportasi', 'icon' => 'transport'],
        ['id' => 'pendidikan', 'label' => 'Pendidikan', 'icon' => 'education'],
        ['id' => 'fasilitas-umum', 'label' => 'Fasilitas Umum', 'icon' => 'facility'],
        ['id' => 'wisata', 'label' => 'Pariwisata', 'icon' => 'tourism'],
        ['id' => 'ekonomi', 'label' => 'UMKM & Ekonomi', 'icon' => 'commerce'],
    ];
}

function map_locations(): array
{
    return [
        // Pemerintahan (5)
        ['category' => 'pemerintahan', 'subtype' => 'Pemerintah Kota', 'icon' => 'government', 'name' => 'Balai Kota Depok', 'address' => 'Jl. Margonda Raya No. 54', 'lat' => '-6.4025', 'lng' => '106.7942'],
        ['category' => 'pemerintahan', 'subtype' => 'Pemerintah Kota', 'icon' => 'government', 'name' => 'Gedung DPRD Kota Depok', 'address' => 'Kompleks Pemkot Depok', 'lat' => '-6.4028', 'lng' => '106.7938'],
        ['category' => 'pemerintahan', 'subtype' => 'Kecamatan', 'icon' => 'government', 'name' => 'Kecamatan Beji', 'address' => 'Jl. Depok Indah II, Beji', 'lat' => '-6.3697', 'lng' => '106.8312'],
        ['category' => 'pemerintahan', 'subtype' => 'Kecamatan', 'icon' => 'government', 'name' => 'Kecamatan Pancoran Mas', 'address' => 'Jl. Kartini No. 9', 'lat' => '-6.4010', 'lng' => '106.8180'],
        ['category' => 'pemerintahan', 'subtype' => 'Kecamatan', 'icon' => 'government', 'name' => 'Kecamatan Cipayung', 'address' => 'Jl. Raya Cipayung', 'lat' => '-6.4300', 'lng' => '106.7750'],

        // Layanan Publik (5)
        ['category' => 'layanan-publik', 'subtype' => 'MPP', 'icon' => 'service', 'name' => 'Mal Pelayanan Publik', 'address' => 'Gedung Dibaleka, Balai Kota', 'lat' => '-6.4029', 'lng' => '106.7947'],
        ['category' => 'layanan-publik', 'subtype' => 'Kependudukan', 'icon' => 'service', 'name' => 'Disdukcapil Kota Depok', 'address' => 'Jl. Margonda Raya No. 54', 'lat' => '-6.4032', 'lng' => '106.7945'],
        ['category' => 'layanan-publik', 'subtype' => 'Perizinan', 'icon' => 'service', 'name' => 'DPMPTSP Kota Depok', 'address' => 'Gedung Dibaleka', 'lat' => '-6.4030', 'lng' => '106.7940'],
        ['category' => 'layanan-publik', 'subtype' => 'Kendaraan', 'icon' => 'service', 'name' => 'SAMSAT Kota Depok', 'address' => 'Jl. Margonda Raya', 'lat' => '-6.3985', 'lng' => '106.8005'],
        ['category' => 'layanan-publik', 'subtype' => 'BPJS', 'icon' => 'service', 'name' => 'BPJS Kesehatan Depok', 'address' => 'Jl. Margonda Raya', 'lat' => '-6.3978', 'lng' => '106.8020'],

        // Kesehatan (5)
        ['category' => 'kesehatan', 'subtype' => 'RSUD', 'icon' => 'health', 'name' => 'RSUD Kota Depok', 'address' => 'Jl. Raya Sawangan', 'lat' => '-6.4075', 'lng' => '106.7469'],
        ['category' => 'kesehatan', 'subtype' => 'Rumah Sakit', 'icon' => 'health', 'name' => 'RS Harapan Depok', 'address' => 'Jl. Margonda Raya', 'lat' => '-6.3955', 'lng' => '106.8125'],
        ['category' => 'kesehatan', 'subtype' => 'Rumah Sakit', 'icon' => 'health', 'name' => 'RS Permata Depok', 'address' => 'Jl. Raya Sawangan', 'lat' => '-6.4120', 'lng' => '106.7520'],
        ['category' => 'kesehatan', 'subtype' => 'Puskesmas', 'icon' => 'health', 'name' => 'Puskesmas Beji', 'address' => 'Kecamatan Beji', 'lat' => '-6.3710', 'lng' => '106.8295'],
        ['category' => 'kesehatan', 'subtype' => 'Puskesmas', 'icon' => 'health', 'name' => 'Puskesmas Pancoran Mas', 'address' => 'Kecamatan Pancoran Mas', 'lat' => '-6.3995', 'lng' => '106.8165'],

        // Transportasi (5)
        ['category' => 'transportasi', 'subtype' => 'Stasiun KRL', 'icon' => 'transport', 'name' => 'Stasiun UI', 'address' => 'Kampus UI, Pondok Cina', 'lat' => '-6.3647', 'lng' => '106.8314'],
        ['category' => 'transportasi', 'subtype' => 'Stasiun KRL', 'icon' => 'transport', 'name' => 'Stasiun Depok Baru', 'address' => 'Jl. Stasiun Depok Baru', 'lat' => '-6.3917', 'lng' => '106.8214'],
        ['category' => 'transportasi', 'subtype' => 'Stasiun KRL', 'icon' => 'transport', 'name' => 'Stasiun Depok', 'address' => 'Jl. Stasiun Depok', 'lat' => '-6.4028', 'lng' => '106.8164'],
        ['category' => 'transportasi', 'subtype' => 'Stasiun LRT', 'icon' => 'transport', 'name' => 'LRT Harjamukti', 'address' => 'Jl. Tole Iskandar', 'lat' => '-6.3842', 'lng' => '106.8406'],
        ['category' => 'transportasi', 'subtype' => 'Terminal', 'icon' => 'transport', 'name' => 'Terminal Depok', 'address' => 'Jl. Gedoran, Pancoran Mas', 'lat' => '-6.3916', 'lng' => '106.8247'],

        // Pendidikan (5)
        ['category' => 'pendidikan', 'subtype' => 'Universitas', 'icon' => 'education', 'name' => 'Universitas Indonesia', 'address' => 'Kampus UI, Pondok Cina', 'lat' => '-6.3625', 'lng' => '106.8285'],
        ['category' => 'pendidikan', 'subtype' => 'Universitas', 'icon' => 'education', 'name' => 'Universitas Gunadarma', 'address' => 'Jl. Margonda Raya', 'lat' => '-6.3780', 'lng' => '106.8265'],
        ['category' => 'pendidikan', 'subtype' => 'SMA Negeri', 'icon' => 'education', 'name' => 'SMAN 2 Depok', 'address' => 'Jl. Tole Iskandar', 'lat' => '-6.3810', 'lng' => '106.8385'],
        ['category' => 'pendidikan', 'subtype' => 'SMA Negeri', 'icon' => 'education', 'name' => 'SMAN 8 Depok', 'address' => 'Jl. Raya Sawangan', 'lat' => '-6.4085', 'lng' => '106.7585'],
        ['category' => 'pendidikan', 'subtype' => 'Perguruan Tinggi', 'icon' => 'education', 'name' => 'STT Nurul Fikri', 'address' => 'Jl. Raya Bogor, Cimanggis', 'lat' => '-6.3555', 'lng' => '106.8655'],

        // Fasilitas Umum (5)
        ['category' => 'fasilitas-umum', 'subtype' => 'Perpustakaan', 'icon' => 'facility', 'name' => 'Perpustakaan Umum Depok', 'address' => 'Jl. Margonda Raya No. 54', 'lat' => '-6.4023', 'lng' => '106.7948'],
        ['category' => 'fasilitas-umum', 'subtype' => 'Pasar', 'icon' => 'facility', 'name' => 'Pasar Depok Jaya', 'address' => 'Kemiri Muka, Beji', 'lat' => '-6.3726', 'lng' => '106.8317'],
        ['category' => 'fasilitas-umum', 'subtype' => 'Pasar', 'icon' => 'facility', 'name' => 'Pasar Agung', 'address' => 'Jl. Raya Nusantara', 'lat' => '-6.3985', 'lng' => '106.8095'],
        ['category' => 'fasilitas-umum', 'subtype' => 'Olahraga', 'icon' => 'facility', 'name' => 'GOR Merpati', 'address' => 'Jl. Merpati, Pancoran Mas', 'lat' => '-6.4055', 'lng' => '106.8085'],
        ['category' => 'fasilitas-umum', 'subtype' => 'Taman Kota', 'icon' => 'facility', 'name' => 'Taman Kota Depok', 'address' => 'Jl. Margonda Raya', 'lat' => '-6.4005', 'lng' => '106.7975'],

        // Pariwisata (5)
        ['category' => 'wisata', 'subtype' => 'Taman Wisata', 'icon' => 'tourism', 'name' => 'Taman Wisata Mekarsari', 'address' => 'Jl. Raya Cileduk, Cimanggis', 'lat' => '-6.3455', 'lng' => '106.8925'],
        ['category' => 'wisata', 'subtype' => 'Danau & Alam', 'icon' => 'tourism', 'name' => 'Situ Rawa Gede', 'address' => 'Cipayung', 'lat' => '-6.4415', 'lng' => '106.7625'],
        ['category' => 'wisata', 'subtype' => 'Agrowisata', 'icon' => 'tourism', 'name' => "D'Kandang Happy Farm", 'address' => 'Jl. Raya Cinere, Limo', 'lat' => '-6.3385', 'lng' => '106.7725'],
        ['category' => 'wisata', 'subtype' => 'Religi', 'icon' => 'tourism', 'name' => 'Masjid Agung Baitul Kamal', 'address' => 'Kompleks Balai Kota', 'lat' => '-6.4020', 'lng' => '106.7955'],
        ['category' => 'wisata', 'subtype' => 'Hutan Kota', 'icon' => 'tourism', 'name' => 'Hutan Kota UI', 'address' => 'Kampus UI, Beji', 'lat' => '-6.3565', 'lng' => '106.8310'],

        // UMKM & Ekonomi (5)
        ['category' => 'ekonomi', 'subtype' => 'Mall', 'icon' => 'commerce', 'name' => 'Margo City', 'address' => 'Jl. Margonda Raya', 'lat' => '-6.3720', 'lng' => '106.8305'],
        ['category' => 'ekonomi', 'subtype' => 'Mall', 'icon' => 'commerce', 'name' => 'D Mall Depok', 'address' => 'Jl. Margonda Raya', 'lat' => '-6.3935', 'lng' => '106.8195'],
        ['category' => 'ekonomi', 'subtype' => 'Mall', 'icon' => 'commerce', 'name' => 'Depok Town Square', 'address' => 'Jl. Margonda No. 1', 'lat' => '-6.3726', 'lng' => '106.8317'],
        ['category' => 'ekonomi', 'subtype' => 'Mall', 'icon' => 'commerce', 'name' => 'ITC Depok', 'address' => 'Jl. Margonda Raya', 'lat' => '-6.3765', 'lng' => '106.8275'],
        ['category' => 'ekonomi', 'subtype' => 'Pusat UMKM', 'icon' => 'commerce', 'name' => 'Sentra UMKM Margonda', 'address' => 'Jl. Margonda Raya', 'lat' => '-6.3785', 'lng' => '106.8260'],
    ];
}
