-- InfoDepok Seed Data
-- Data awal untuk testing dan development

USE `infodepok`;

-- Insert Admin User (password: admin123)
INSERT INTO `admins` (`name`, `email`, `password`) VALUES
('Administrator', 'admin@infodepok.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert Kategori Utama
INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`) VALUES
(1, NULL, 'Tentang Depok', 'tentang-depok', 'Informasi umum tentang Kota Depok'),
(2, NULL, 'Layanan Publik', 'layanan-publik', 'Layanan publik yang tersedia di Kota Depok'),
(3, NULL, 'UMKM & Ekonomi', 'umkm-ekonomi', 'Informasi UMKM dan ekonomi lokal'),
(4, NULL, 'Pariwisata & Hiburan', 'pariwisata-hiburan', 'Destinasi wisata dan hiburan di Depok'),
(5, NULL, 'Fasilitas Umum', 'fasilitas-umum', 'Fasilitas umum yang tersedia'),
(6, NULL, 'Kontak & Pengaduan', 'kontak-pengaduan', 'Informasi kontak dan pengaduan warga');

-- Insert Sub-Kategori Tentang Depok
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(1, 'Sejarah', 'sejarah', 'Sejarah Kota Depok'),
(1, 'Profil', 'profil', 'Profil Kota Depok'),
(1, 'Geografi', 'geografi', 'Kondisi geografis Kota Depok');

-- Insert Sub-Kategori Layanan Publik
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(2, 'Catatan Sipil', 'catatan-sipil', 'Layanan kependudukan dan catatan sipil'),
(2, 'Kesehatan', 'kesehatan', 'Layanan kesehatan publik'),
(2, 'Pendidikan', 'pendidikan', 'Informasi pendidikan'),
(2, 'Transportasi', 'transportasi', 'Transportasi publik'),
(2, 'Sosial', 'sosial', 'Layanan sosial');

-- Insert Sub-Kategori UMKM
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(3, 'Daftar UMKM', 'daftar-umkm', 'Direktori UMKM di Depok'),
(3, 'Kuliner UMKM', 'kuliner-umkm', 'UMKM kuliner'),
(3, 'Fashion', 'fashion', 'UMKM fashion dan pakaian'),
(3, 'Promosi', 'promosi', 'Promosi produk UMKM');

-- Insert Sub-Kategori Pariwisata
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(4, 'Tempat Wisata', 'tempat-wisata', 'Destinasi wisata di Depok'),
(4, 'Event', 'event', 'Event dan acara'),
(4, 'Rekomendasi Kuliner', 'rekomendasi-kuliner', 'Rekomendasi tempat makan');

-- Insert Sub-Kategori Fasilitas Umum
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(5, 'Pasar', 'pasar', 'Pasar tradisional dan modern'),
(5, 'Olahraga', 'olahraga', 'Fasilitas olahraga'),
(5, 'Perpustakaan', 'perpustakaan', 'Perpustakaan umum');

-- Insert Sub-Kategori Kontak
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(6, 'Kontak Kota', 'kontak-kota', 'Kontak pemerintah kota');

-- Insert Sample Banner
INSERT INTO `banners` (`title`, `subtitle`, `image`, `link_url`, `sort_order`, `is_active`) VALUES
('Selamat Datang di Portal InfoDepok', 'Akses informasi layanan dan potensi Kota Depok dalam satu platform', 'assets/img/hero-depok.svg', NULL, 1, 1);

-- Insert Sample Articles
INSERT INTO `articles` (`category_id`, `title`, `slug`, `content`, `thumbnail`, `status`) VALUES
(2, 'Sejarah Kota Depok', 'sejarah-kota-depok', '<p>Kota Depok adalah sebuah kota di Provinsi Jawa Barat, Indonesia. Kota ini terletak di sebelah selatan Jakarta dan berbatasan langsung dengan DKI Jakarta.</p><p>Depok awalnya merupakan bagian dari Kabupaten Bogor, namun pada tanggal 27 April 1999, Depok resmi menjadi kota administratif dan kemudian menjadi kota otonom.</p>', 'assets/img/placeholder.svg', 'published'),
(3, 'Layanan Kesehatan di Depok', 'layanan-kesehatan-di-depok', '<p>Kota Depok memiliki berbagai fasilitas kesehatan yang melayani masyarakat, mulai dari Puskesmas hingga Rumah Sakit.</p><p>Beberapa rumah sakit terkemuka di Depok antara lain RS Universitas Indonesia, RS Hermina Depok, dan RSUD Kota Depok.</p>', 'assets/img/placeholder.svg', 'published'),
(4, 'UMKM Kuliner Khas Depok', 'umkm-kuliner-khas-depok', '<p>Depok memiliki berbagai UMKM kuliner yang menawarkan makanan khas dan modern.</p><p>Dari makanan tradisional hingga kuliner kekinian, semua bisa ditemukan di Kota Depok.</p>', 'assets/img/placeholder.svg', 'published'),
(5, 'Destinasi Wisata di Depok', 'destinasi-wisata-di-depok', '<p>Meskipun dikenal sebagai kota penyangga Jakarta, Depok memiliki beberapa destinasi wisata menarik.</p><p>Beberapa tempat wisata populer antara lain Taman Lembah Gurame, Situ Pengasinan, dan D\'Kandang Amazing Farm.</p>', 'assets/img/placeholder.svg', 'published');

-- Insert Sample Complaints (untuk testing)
INSERT INTO `complaints` (`name`, `email`, `phone`, `category`, `location`, `message`, `status`) VALUES
('Budi Santoso', 'budi@example.com', '081234567890', 'Infrastruktur', 'Jl. Margonda Raya', 'Jalan berlubang di depan kampus UI perlu segera diperbaiki', 'baru'),
('Siti Aminah', 'siti@example.com', '082345678901', 'Kebersihan', 'Kelurahan Pancoran Mas', 'Sampah menumpuk di TPS dekat pasar', 'diproses'),
('Ahmad Fauzi', 'ahmad@example.com', '083456789012', 'Layanan Publik', 'Kecamatan Beji', 'Pelayanan di kantor kelurahan sangat lambat', 'selesai');
