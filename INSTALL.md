# 🚀 Panduan Instalasi InfoDepok

Panduan lengkap instalasi aplikasi InfoDepok untuk development dan production.

## 📋 Prasyarat

Pastikan sistem Anda sudah terinstall:

- ✅ PHP 8.0 atau lebih tinggi
- ✅ MySQL 5.7+ atau MariaDB 10.3+
- ✅ Apache/Nginx dengan mod_rewrite
- ✅ Web Server (Laragon/XAMPP/WAMP/MAMP)

## 🎯 Instalasi Cepat (Laragon)

### 1. Download & Extract

```bash
# Extract project ke folder Laragon
C:\laragon\www\projectDepok
```

### 2. Import Database

**Cara 1: Via phpMyAdmin**
1. Buka `http://localhost/phpmyadmin`
2. Klik tab "Import"
3. Pilih file `database/import.sql`
4. Klik "Go"

**Cara 2: Via Command Line**
```bash
cd C:\laragon\www\projectDepok
mysql -u root -p < database/import.sql
```

**Cara 3: Via Laragon Menu**
1. Klik kanan icon Laragon di system tray
2. MySQL > Create Database > Buat database "infodepok"
3. Klik kanan database > Import > Pilih `database/import.sql`

### 3. Konfigurasi (Opsional)

File `config/config.php` sudah dikonfigurasi untuk Laragon default:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'infodepok');
define('DB_USER', 'root');
define('DB_PASS', '');  // Kosong untuk Laragon default
```

Jika menggunakan password MySQL, edit nilai `DB_PASS`.

### 4. Akses Aplikasi

- **Frontend**: http://localhost/projectDepok
- **Admin Panel**: http://localhost/projectDepok/admin

### 5. Login Admin

```
Email: admin@infodepok.id
Password: admin123
```

⚠️ **PENTING**: Ganti password setelah login pertama!

## 🔧 Instalasi Manual (XAMPP/WAMP)

### 1. Extract Project

```bash
# XAMPP
C:\xampp\htdocs\projectDepok

# WAMP
C:\wamp64\www\projectDepok
```

### 2. Start Services

- Start Apache
- Start MySQL

### 3. Import Database

1. Buka http://localhost/phpmyadmin
2. Klik "New" untuk membuat database baru
3. Nama database: `infodepok`
4. Collation: `utf8mb4_unicode_ci`
5. Klik tab "Import"
6. Pilih file `database/import.sql`
7. Klik "Go"

### 4. Konfigurasi Database

Edit `config/config.php` sesuai setup Anda:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'infodepok');
define('DB_USER', 'root');
define('DB_PASS', '');  // Isi jika ada password
```

### 5. Set Permissions

Pastikan folder berikut writable:

```bash
chmod 755 storage/sessions/
chmod 755 uploads/
```

Di Windows, klik kanan folder > Properties > Security > Edit > Allow Full Control

### 6. Test Aplikasi

Buka browser dan akses:
- http://localhost/projectDepok

## 🐳 Instalasi dengan Docker (Advanced)

### 1. Buat docker-compose.yml

```yaml
version: '3.8'
services:
  web:
    image: php:8.1-apache
    ports:
      - "8080:80"
    volumes:
      - ./:/var/www/html
    depends_on:
      - db
  db:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: infodepok
    volumes:
      - ./database/import.sql:/docker-entrypoint-initdb.d/import.sql
```

### 2. Jalankan Container

```bash
docker-compose up -d
```

### 3. Akses Aplikasi

http://localhost:8080

## 🌐 Setup Virtual Host (Opsional)

### Laragon

1. Klik kanan icon Laragon > Apache > sites-enabled
2. Buat file `infodepok.conf`:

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

3. Edit `C:\Windows\System32\drivers\etc\hosts`:
```
127.0.0.1 infodepok.local
```

4. Restart Apache
5. Akses: http://infodepok.local

### XAMPP

1. Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    ServerName infodepok.local
    DocumentRoot "C:/xampp/htdocs/projectDepok"
    <Directory "C:/xampp/htdocs/projectDepok">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

2. Edit `C:\Windows\System32\drivers\etc\hosts`:
```
127.0.0.1 infodepok.local
```

3. Restart Apache

## 🔍 Verifikasi Instalasi

### Checklist

- [ ] Database `infodepok` sudah dibuat
- [ ] Semua tabel sudah ada (5 tabel)
- [ ] Data awal sudah terisi
- [ ] Frontend bisa diakses
- [ ] Admin panel bisa diakses
- [ ] Login admin berhasil
- [ ] Folder `storage/sessions/` writable
- [ ] Folder `uploads/` writable

### Test Database

Jalankan query ini di phpMyAdmin:

```sql
USE infodepok;
SHOW TABLES;
SELECT COUNT(*) FROM categories;
SELECT COUNT(*) FROM articles;
SELECT * FROM admins;
```

Hasil yang diharapkan:
- 5 tabel: admins, articles, banners, categories, complaints
- 24 kategori
- 4 artikel
- 1 admin user

## 🐛 Troubleshooting

### Error: "Access denied for user 'root'@'localhost'"

**Solusi:**
1. Periksa password MySQL di `config/config.php`
2. Test koneksi MySQL:
   ```bash
   mysql -u root -p
   ```

### Error: "Table 'infodepok.categories' doesn't exist"

**Solusi:**
1. Import ulang database:
   ```bash
   mysql -u root -p infodepok < database/import.sql
   ```

### Error: "Warning: session_start()"

**Solusi:**
1. Buat folder `storage/sessions/` jika belum ada
2. Set permission 755:
   ```bash
   mkdir -p storage/sessions
   chmod 755 storage/sessions
   ```

### Error: "404 Not Found" saat akses admin

**Solusi:**
1. Pastikan mod_rewrite enabled
2. Periksa file `.htaccess` ada di root folder
3. Restart Apache

### Upload gambar gagal

**Solusi:**
1. Buat folder `uploads/` jika belum ada
2. Set permission 755
3. Periksa `php.ini`:
   ```ini
   upload_max_filesize = 2M
   post_max_size = 8M
   ```

### Halaman blank/putih

**Solusi:**
1. Enable error reporting di `php.ini`:
   ```ini
   display_errors = On
   error_reporting = E_ALL
   ```
2. Periksa PHP error log
3. Pastikan PHP versi 8.0+

## 📊 Struktur Database

Setelah import, database akan memiliki:

### Tabel
- `admins` - User admin (1 record)
- `categories` - Kategori artikel (24 records)
- `articles` - Artikel (4 records)
- `banners` - Banner hero (1 record)
- `complaints` - Pengaduan (3 records)

### Relasi
- `articles.category_id` → `categories.id`
- `categories.parent_id` → `categories.id` (self-referencing)

## 🔐 Keamanan

### Setelah Instalasi

1. **Ganti Password Admin**
   - Login ke admin panel
   - Ganti password default

2. **Hapus Data Sample** (Production)
   ```sql
   DELETE FROM complaints WHERE id IN (1,2,3);
   DELETE FROM articles WHERE id IN (1,2,3,4);
   ```

3. **Disable Error Display** (Production)
   Edit `php.ini`:
   ```ini
   display_errors = Off
   log_errors = On
   ```

4. **Set Proper Permissions**
   ```bash
   chmod 644 config/config.php
   chmod 755 storage/
   chmod 755 uploads/
   ```

## 📚 Langkah Selanjutnya

Setelah instalasi berhasil:

1. ✅ Baca [README.md](README.md) untuk dokumentasi lengkap
2. ✅ Ganti password admin
3. ✅ Tambah kategori dan artikel baru
4. ✅ Kustomisasi warna dan logo
5. ✅ Upload banner hero
6. ✅ Test form pengaduan
7. ✅ Explore peta interaktif

## 💡 Tips

- Gunakan browser modern (Chrome, Firefox, Edge)
- Clear cache browser jika ada masalah tampilan
- Backup database secara berkala
- Test di localhost sebelum deploy ke production
- Gunakan HTTPS di production

## 🆘 Butuh Bantuan?

Jika mengalami masalah:

1. Periksa [Troubleshooting](#-troubleshooting) di atas
2. Periksa PHP error log
3. Periksa Apache error log
4. Buka issue di GitHub repository

## 📞 Support

- **Email**: admin@infodepok.id
- **Documentation**: [README.md](README.md)
- **GitHub**: [repository-url]

---

**InfoDepok** - Portal Informasi Kota Depok
Happy Coding! 🚀
