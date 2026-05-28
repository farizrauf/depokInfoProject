# InfoDepok - Portal Informasi Kota Depok

Portal informasi layanan dan potensi Kota Depok yang menyediakan akses mudah ke berbagai informasi publik, layanan, UMKM, pariwisata, dan sistem pengaduan warga.

![InfoDepok](assets/img/hero-depok.svg)

## 📋 Deskripsi

InfoDepok adalah aplikasi web berbasis PHP yang dirancang untuk memudahkan warga Kota Depok dalam mengakses informasi dan layanan publik. Aplikasi ini menyediakan:

- **Portal Informasi**: Artikel dan konten informatif tentang Kota Depok
- **Peta Interaktif**: Lokasi layanan publik, fasilitas umum, dan tempat penting
- **Sistem Pengaduan**: Platform untuk warga melaporkan keluhan dan masalah
- **Dashboard Admin**: Panel administrasi untuk mengelola konten dan pengaduan
- **Kategori Terstruktur**: Organisasi konten yang mudah dinavigasi

## ✨ Fitur Utama

### Frontend (User)
- 🏠 **Halaman Beranda**: Hero banner, quick access cards, artikel terbaru
- 📰 **Artikel & Berita**: Sistem artikel dengan kategori hierarkis
- 🗺️ **Peta Interaktif**: 85+ lokasi layanan dengan filter kategori
- 📝 **Form Pengaduan**: Sistem pelaporan dengan tracking status
- 🔍 **Pencarian**: Fitur pencarian artikel dan konten
- 📱 **Responsive Design**: Tampilan optimal di semua perangkat
- 🎨 **UI Modern**: Desain clean dengan Plus Jakarta Sans font

### Backend (Admin)
- 🔐 **Autentikasi Admin**: Login aman dengan password hashing
- 📊 **Dashboard**: Overview statistik dan data
- 📝 **Manajemen Artikel**: CRUD artikel dengan editor rich text
- 🏷️ **Manajemen Kategori**: Kategori hierarkis (parent-child)
- 🎯 **Manajemen Banner**: Hero banner dengan sorting
- 📋 **Manajemen Pengaduan**: 
  - Status tracking (Baru → Diproses → Selesai)
  - Badge berwarna untuk setiap status
  - Counter jumlah per status
  - Filter berdasarkan status
- 👥 **Manajemen Admin**: Tambah/hapus user admin
- 🔍 **Pencarian**: Search functionality di semua modul

### Fitur Terbaru (Update)
- ✅ **Notifikasi Popup**: Modal sukses saat submit pengaduan
- 🎨 **Status Badge**: Visual indicator berwarna untuk status pengaduan
- 📌 **Fixed Sidebar**: Sidebar tidak ikut scroll untuk navigasi lebih mudah
- 🔢 **Status Counter**: Jumlah pengaduan per status di dashboard admin
- 📝 **Deskripsi Status**: Penjelasan detail untuk setiap status pengaduan

## 🛠️ Teknologi

- **Backend**: PHP 8.0+ (Native PHP, no framework)
- **Database**: MySQL 5.7+ / MariaDB 10.3+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Font**: Plus Jakarta Sans (Google Fonts)
- **Icons**: Custom SVG icons
- **Map**: OpenStreetMap embed

## 📦 Struktur Project

```
projectDepok/
├── admin/                      # Panel administrasi
│   ├── article-*.php          # CRUD artikel
│   ├── category-*.php         # CRUD kategori
│   ├── banner-*.php           # CRUD banner
│   ├── complaint-*.php        # Manajemen pengaduan
│   ├── user-*.php             # Manajemen admin
│   ├── login.php              # Halaman login
│   ├── index.php              # Dashboard admin
│   ├── _header.php            # Header admin
│   └── _footer.php            # Footer admin
├── assets/                     # Asset statis
│   ├── css/
│   │   └── style.css          # Stylesheet utama
│   ├── js/
│   │   └── app.js             # JavaScript utama
│   └── img/                   # Gambar dan SVG
├── config/
│   └── config.php             # Konfigurasi aplikasi
├── database/                   # SQL files
│   ├── schema.sql             # Struktur database
│   ├── seed_content.sql       # Data awal
│   └── migrate_existing.sql   # Migration script
├── includes/                   # File include
│   ├── db.php                 # Database connection
│   ├── functions.php          # Helper functions
│   ├── header.php             # Header frontend
│   ├── footer.php             # Footer frontend
│   ├── navbar.php             # Navigation bar
│   ├── sidebar.php            # Sidebar menu
│   └── map_locations.php      # Data lokasi peta
├── storage/
│   └── sessions/              # PHP sessions
├── uploads/                    # Upload directory
├── index.php                   # Halaman utama
├── article.php                 # Detail artikel
├── category.php                # Halaman kategori
├── pengaduan.php               # Form pengaduan
├── peta.php                    # Peta interaktif
├── .htaccess                   # Apache config
└── README.md                   # Dokumentasi ini
```

## 🚀 Instalasi

### Prasyarat

- PHP 8.0 atau lebih tinggi
- MySQL 5.7+ atau MariaDB 10.3+
- Apache/Nginx dengan mod_rewrite
- Composer (opsional)

### Langkah Instalasi

1. **Clone atau Download Project**
   ```bash
   git clone <repository-url> projectDepok
   cd projectDepok
   ```

2. **Konfigurasi Database**
   
   Edit file `config/config.php`:
   ```php
   define('DB_HOST', '127.0.0.1');
   define('DB_NAME', 'infodepok');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

3. **Import Database**
   
   Jalankan SQL files secara berurutan:
   ```bash
   # 1. Buat struktur database
   mysql -u root -p < database/schema.sql
   
   # 2. Import data awal (opsional)
   mysql -u root -p infodepok < database/seed_content.sql
   ```
   
   Atau melalui phpMyAdmin:
   - Buat database `infodepok`
   - Import `database/schema.sql`
   - Import `database/seed_content.sql` (opsional)

4. **Set Permissions**
   ```bash
   chmod -R 755 storage/
   chmod -R 755 uploads/
   ```

5. **Konfigurasi Virtual Host (Opsional)**
   
   Untuk Apache:
   ```apache
   <VirtualHost *:80>
       ServerName infodepok.local
       DocumentRoot "C:/laragon/www/projectDepok"
       <Directory "C:/laragon/www/projectDepok">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

6. **Akses Aplikasi**
   - Frontend: `http://localhost/projectDepok`
   - Admin: `http://localhost/projectDepok/admin`

## 🔑 Login Admin

Setelah import `seed_content.sql`, gunakan kredensial berikut:

- **Email**: `admin@infodepok.id`
- **Password**: `admin123`

⚠️ **PENTING**: Segera ganti password setelah login pertama!

## 📊 Struktur Database

### Tabel Utama

#### `categories`
Menyimpan kategori artikel dengan struktur hierarkis (parent-child).

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| parent_id | INT | ID kategori parent (nullable) |
| name | VARCHAR(255) | Nama kategori |
| slug | VARCHAR(255) | URL-friendly identifier |
| description | TEXT | Deskripsi kategori |

#### `articles`
Menyimpan artikel dan konten informasi.

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| category_id | INT | Foreign key ke categories |
| title | VARCHAR(255) | Judul artikel |
| slug | VARCHAR(255) | URL-friendly identifier |
| content | LONGTEXT | Konten artikel (HTML) |
| thumbnail | VARCHAR(255) | Path gambar thumbnail |
| status | ENUM | draft/published |

#### `complaints`
Menyimpan pengaduan warga.

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| name | VARCHAR(255) | Nama pelapor |
| email | VARCHAR(255) | Email pelapor |
| phone | VARCHAR(50) | Nomor telepon |
| category | VARCHAR(100) | Kategori pengaduan |
| location | VARCHAR(255) | Lokasi kejadian |
| message | TEXT | Isi pengaduan |
| status | ENUM | baru/diproses/selesai |

#### `banners`
Menyimpan banner hero untuk homepage.

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| title | VARCHAR(255) | Judul banner |
| subtitle | VARCHAR(255) | Subtitle banner |
| image | VARCHAR(255) | Path gambar |
| link_url | VARCHAR(255) | URL tujuan (opsional) |
| sort_order | INT | Urutan tampil |
| is_active | TINYINT | Status aktif |

#### `admins`
Menyimpan user admin.

| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| name | VARCHAR(255) | Nama admin |
| email | VARCHAR(255) | Email (unique) |
| password | VARCHAR(255) | Password (hashed) |

## 🎨 Kustomisasi

### Mengubah Warna Tema

Edit file `assets/css/style.css`:

```css
:root {
  --primary: #003F87;        /* Warna utama */
  --primary-dark: #002c5f;   /* Warna gelap */
  --accent: #ff9700;         /* Warna aksen */
  --bg: #f6f8fb;             /* Background */
  --surface: #ffffff;        /* Surface */
}
```

### Menambah Lokasi Peta

Edit file `includes/map_locations.php` dan tambahkan data lokasi baru:

```php
[
    'name' => 'Nama Lokasi',
    'lat' => '-6.4025',
    'lng' => '106.7942',
    'category' => 'government',
    'icon' => 'government',
    'subtype' => 'PEMERINTAH KOTA',
    'address' => 'Alamat lengkap'
]
```

### Mengubah Logo/Brand

Edit file `includes/navbar.php` dan `admin/_header.php` untuk mengubah nama aplikasi dan logo.

## 🔧 Konfigurasi

### Upload File

Konfigurasi upload di `includes/functions.php`:

```php
$maxSize = 2 * 1024 * 1024;  // 2MB
$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];
```

### Session

Session disimpan di `storage/sessions/`. Konfigurasi di `config/config.php`:

```php
$sessionPath = ROOT_PATH . '/storage/sessions';
session_save_path($sessionPath);
```

### Timezone

Default timezone: `Asia/Jakarta`. Ubah di `config/config.php`:

```php
date_default_timezone_set('Asia/Jakarta');
```

## 📱 Responsive Breakpoints

- **Desktop**: > 860px
- **Tablet**: 560px - 860px
- **Mobile**: < 560px

## 🔒 Keamanan

### Implementasi Keamanan

- ✅ Password hashing dengan `password_hash()`
- ✅ Prepared statements untuk mencegah SQL injection
- ✅ HTML escaping dengan `htmlspecialchars()`
- ✅ CSRF protection (session-based)
- ✅ File upload validation (type & size)
- ✅ Admin authentication required

### Best Practices

1. Ganti password admin default
2. Gunakan HTTPS di production
3. Set permission folder yang tepat
4. Backup database secara berkala
5. Update PHP ke versi terbaru

## 🐛 Troubleshooting

### Error: "Access denied for user"
- Periksa kredensial database di `config/config.php`
- Pastikan MySQL service berjalan

### Error: "Table doesn't exist"
- Import `database/schema.sql` terlebih dahulu
- Periksa nama database sudah benar

### Upload gambar gagal
- Periksa permission folder `uploads/` (755)
- Periksa ukuran file (max 2MB)
- Periksa format file (JPG, PNG, WEBP)

### Session tidak tersimpan
- Periksa permission folder `storage/sessions/` (755)
- Pastikan PHP session enabled

### Sidebar tidak muncul di mobile
- Klik tombol hamburger menu di header
- Periksa JavaScript sudah load dengan benar

## 📈 Roadmap

- [ ] API REST untuk mobile app
- [ ] Notifikasi email untuk pengaduan
- [ ] Export data pengaduan ke Excel
- [ ] Multi-language support
- [ ] Dark mode
- [ ] PWA (Progressive Web App)
- [ ] Integration dengan WhatsApp Business
- [ ] Real-time notification dengan WebSocket

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan:

1. Fork repository
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📝 Changelog

### Version 1.1.0 (Latest)
- ✨ Notifikasi popup sukses submit pengaduan
- 🎨 Status badge berwarna di dashboard admin
- 📌 Fixed sidebar (tidak ikut scroll)
- 🔢 Counter jumlah pengaduan per status
- 📝 Deskripsi detail untuk setiap status
- 🐛 Fix UI button "Buat Pengaduan" di peta
- 🐛 Fix klik lokasi di peta interaktif

### Version 1.0.0
- 🎉 Initial release
- ✨ Portal informasi dengan artikel
- 🗺️ Peta interaktif 85+ lokasi
- 📝 Sistem pengaduan warga
- 🔐 Dashboard admin lengkap
- 📱 Responsive design

## 📄 Lisensi

Project ini dibuat untuk keperluan edukasi dan pengembangan sistem informasi publik.

## 👥 Tim Pengembang

- **Developer**: [Your Name]
- **Designer**: [Your Name]
- **Project Manager**: [Your Name]

## 📞 Kontak

Untuk pertanyaan atau dukungan:

- **Email**: admin@infodepok.id
- **Website**: http://infodepok.local
- **GitHub**: [repository-url]

---

**InfoDepok** - Portal Informasi Kota Depok
Dibuat dengan ❤️ untuk warga Kota Depok
