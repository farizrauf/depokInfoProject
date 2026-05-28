-- InfoDepok - Complete Database Import
-- Jalankan file ini untuk setup database lengkap dengan data awal
-- 
-- Cara import:
-- 1. Via Command Line: mysql -u root -p < import.sql
-- 2. Via phpMyAdmin: Import file ini
-- 3. Via Laragon: Klik kanan database > Import > Pilih file ini

-- ============================================
-- STEP 1: CREATE DATABASE & TABLES
-- ============================================

CREATE DATABASE IF NOT EXISTS `infodepok` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `infodepok`;

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Artikel
CREATE TABLE IF NOT EXISTS `articles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  KEY `status` (`status`),
  CONSTRAINT `articles_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Banner
CREATE TABLE IF NOT EXISTS `banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `is_active` (`is_active`),
  KEY `sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Pengaduan
CREATE TABLE IF NOT EXISTS `complaints` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `category` varchar(100) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('baru','diproses','selesai') NOT NULL DEFAULT 'baru',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- STEP 2: INSERT DATA AWAL
-- ============================================

-- Admin User (Email: admin@infodepok.id, Password: admin123)
INSERT INTO `admins` (`name`, `email`, `password`) VALUES
('Administrator', 'admin@infodepok.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Kategori Utama
INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`) VALUES
(1, NULL, 'Tentang Depok', 'tentang-depok', 'Informasi umum tentang Kota Depok'),
(2, NULL, 'Layanan Publik', 'layanan-publik', 'Layanan publik yang tersedia di Kota Depok'),
(3, NULL, 'UMKM & Ekonomi', 'umkm-ekonomi', 'Informasi UMKM dan ekonomi lokal'),
(4, NULL, 'Pariwisata & Hiburan', 'pariwisata-hiburan', 'Destinasi wisata dan hiburan di Depok'),
(5, NULL, 'Fasilitas Umum', 'fasilitas-umum', 'Fasilitas umum yang tersedia'),
(6, NULL, 'Kontak & Pengaduan', 'kontak-pengaduan', 'Informasi kontak dan pengaduan warga');

-- Sub-Kategori Tentang Depok
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(1, 'Sejarah', 'sejarah', 'Sejarah Kota Depok'),
(1, 'Profil', 'profil', 'Profil Kota Depok'),
(1, 'Geografi', 'geografi', 'Kondisi geografis Kota Depok');

-- Sub-Kategori Layanan Publik
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(2, 'Catatan Sipil', 'catatan-sipil', 'Layanan kependudukan dan catatan sipil'),
(2, 'Kesehatan', 'kesehatan', 'Layanan kesehatan publik'),
(2, 'Pendidikan', 'pendidikan', 'Informasi pendidikan'),
(2, 'Transportasi', 'transportasi', 'Transportasi publik'),
(2, 'Sosial', 'sosial', 'Layanan sosial');

-- Sub-Kategori UMKM
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(3, 'Daftar UMKM', 'daftar-umkm', 'Direktori UMKM di Depok'),
(3, 'Kuliner UMKM', 'kuliner-umkm', 'UMKM kuliner'),
(3, 'Fashion', 'fashion', 'UMKM fashion dan pakaian'),
(3, 'Promosi', 'promosi', 'Promosi produk UMKM');

-- Sub-Kategori Pariwisata
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(4, 'Tempat Wisata', 'tempat-wisata', 'Destinasi wisata di Depok'),
(4, 'Event', 'event', 'Event dan acara'),
(4, 'Rekomendasi Kuliner', 'rekomendasi-kuliner', 'Rekomendasi tempat makan');

-- Sub-Kategori Fasilitas Umum
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(5, 'Pasar', 'pasar', 'Pasar tradisional dan modern'),
(5, 'Olahraga', 'olahraga', 'Fasilitas olahraga'),
(5, 'Perpustakaan', 'perpustakaan', 'Perpustakaan umum');

-- Sub-Kategori Kontak
INSERT INTO `categories` (`parent_id`, `name`, `slug`, `description`) VALUES
(6, 'Kontak Kota', 'kontak-kota', 'Kontak pemerintah kota');

-- Banner
INSERT INTO `banners` (`title`, `subtitle`, `image`, `link_url`, `sort_order`, `is_active`) VALUES
('Selamat Datang di Portal InfoDepok', 'Akses informasi layanan dan potensi Kota Depok dalam satu platform', 'assets/img/hero-depok.svg', NULL, 1, 1);

-- Artikel Sample
INSERT INTO `articles` (`category_id`, `title`, `slug`, `content`, `thumbnail`, `status`) VALUES
(2, 'Sejarah Kota Depok', 'sejarah-kota-depok', '<p>Kota Depok adalah sebuah kota di Provinsi Jawa Barat, Indonesia. Kota ini terletak di sebelah selatan Jakarta dan berbatasan langsung dengan DKI Jakarta.</p><p>Depok awalnya merupakan bagian dari Kabupaten Bogor, namun pada tanggal 27 April 1999, Depok resmi menjadi kota administratif dan kemudian menjadi kota otonom.</p><h3>Asal Usul Nama</h3><p>Nama Depok berasal dari kata "De Eerste Protestante Organisatie Kerk" yang merupakan gereja Protestan pertama di wilayah ini.</p>', 'assets/img/placeholder.svg', 'published'),
(3, 'Layanan Kesehatan di Depok', 'layanan-kesehatan-di-depok', '<p>Kota Depok memiliki berbagai fasilitas kesehatan yang melayani masyarakat, mulai dari Puskesmas hingga Rumah Sakit.</p><h3>Rumah Sakit Utama</h3><ul><li>RS Universitas Indonesia</li><li>RS Hermina Depok</li><li>RSUD Kota Depok</li><li>RS Melia</li></ul><p>Selain itu, terdapat 31 Puskesmas yang tersebar di 11 kecamatan untuk melayani kesehatan masyarakat.</p>', 'assets/img/placeholder.svg', 'published'),
(4, 'UMKM Kuliner Khas Depok', 'umkm-kuliner-khas-depok', '<p>Depok memiliki berbagai UMKM kuliner yang menawarkan makanan khas dan modern.</p><h3>Kuliner Populer</h3><ul><li>Soto Mie Bogor</li><li>Asinan Depok</li><li>Roti Unyil</li><li>Kerak Telor</li></ul><p>Dari makanan tradisional hingga kuliner kekinian, semua bisa ditemukan di Kota Depok, terutama di sepanjang Jl. Margonda Raya.</p>', 'assets/img/placeholder.svg', 'published'),
(5, 'Destinasi Wisata di Depok', 'destinasi-wisata-di-depok', '<p>Meskipun dikenal sebagai kota penyangga Jakarta, Depok memiliki beberapa destinasi wisata menarik.</p><h3>Tempat Wisata Populer</h3><ul><li>Taman Lembah Gurame</li><li>Situ Pengasinan</li><li>D\'Kandang Amazing Farm</li><li>Godong Ijo</li><li>Kampung 99 Pepohonan</li></ul><p>Destinasi wisata ini cocok untuk rekreasi keluarga dan menikmati suasana alam di tengah kota.</p>', 'assets/img/placeholder.svg', 'published');

-- Pengaduan Sample
INSERT INTO `complaints` (`name`, `email`, `phone`, `category`, `location`, `message`, `status`) VALUES
('Budi Santoso', 'budi@example.com', '081234567890', 'Infrastruktur', 'Jl. Margonda Raya', 'Jalan berlubang di depan kampus UI perlu segera diperbaiki. Lubang cukup besar dan berbahaya untuk pengendara motor.', 'baru'),
('Siti Aminah', 'siti@example.com', '082345678901', 'Kebersihan', 'Kelurahan Pancoran Mas', 'Sampah menumpuk di TPS dekat pasar. Sudah beberapa hari tidak diangkut dan menimbulkan bau tidak sedap.', 'diproses'),
('Ahmad Fauzi', 'ahmad@example.com', '083456789012', 'Layanan Publik', 'Kecamatan Beji', 'Pelayanan di kantor kelurahan sangat lambat. Antrian panjang dan hanya ada 1 loket yang buka.', 'selesai');

-- ============================================
-- SETUP COMPLETE!
-- ============================================
-- Database 'infodepok' berhasil dibuat dengan data awal
-- 
-- Login Admin:
-- Email: admin@infodepok.id
-- Password: admin123
-- 
-- Akses aplikasi di: http://localhost/projectDepok
-- Akses admin di: http://localhost/projectDepok/admin
-- ============================================
