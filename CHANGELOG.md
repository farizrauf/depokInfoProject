# Changelog

All notable changes to InfoDepok project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.0] - 2026-05-26

### ✨ Added
- **Notifikasi Popup**: Modal sukses otomatis muncul setelah submit pengaduan
  - Menampilkan nomor laporan
  - Menampilkan status flow (Baru → Diproses → Selesai)
  - Tombol aksi (Tutup & Beranda)
  - Close on overlay click
- **Status Badge**: Badge berwarna untuk status pengaduan di admin dashboard
  - Baru (Biru): #0ea5e9
  - Diproses (Oranye): #f59e0b
  - Selesai (Hijau): #10b981
- **Status Counter**: Jumlah pengaduan per status di tombol filter admin
- **Status Description**: Deskripsi detail untuk setiap status pengaduan
- **Function complaint_statuses()**: Helper function untuk metadata status
- **Database Files**: 
  - `database/schema.sql` - Struktur database lengkap
  - `database/seed_content.sql` - Data awal untuk testing
  - `database/migrate_existing.sql` - Migration script
  - `database/import.sql` - One-click import file
- **Documentation**:
  - `README.md` - Dokumentasi lengkap project
  - `INSTALL.md` - Panduan instalasi step-by-step
  - `CHANGELOG.md` - Log perubahan versi
  - `.gitignore` - Git ignore configuration

### 🎨 Changed
- **Fixed Sidebar**: Sidebar tidak ikut scroll (position: fixed)
  - Public sidebar tetap di posisi saat user scroll
  - Admin sidebar juga fixed untuk konsistensi
  - Responsive tetap berfungsi di mobile
- **Button UI**: Button "Buat Pengaduan" di peta tidak pecah 2 baris (white-space: nowrap)
- **Admin Complaints**: Tampilan status lebih user-friendly
  - Badge berwarna dengan deskripsi
  - Tombol aksi yang lebih jelas (Proses/Selesaikan)
  - Filter dengan counter jumlah
  - Active state pada filter button

### 🐛 Fixed
- Fix UI button "Buat Pengaduan" di halaman peta
- Fix klik lokasi di peta interaktif
- Fix sidebar scroll behavior
- Fix modal close functionality

### 🔧 Technical
- Added modal overlay CSS with backdrop blur
- Added status badge styling
- Added JavaScript for modal handling
- Improved admin complaints query with status counts
- Enhanced CSS for fixed sidebar positioning

## [1.0.0] - 2026-05-20

### ✨ Initial Release

#### Frontend Features
- **Homepage**: Hero banner, quick access cards, latest articles
- **Articles System**: Full article management with categories
- **Interactive Map**: 85+ locations with category filters
- **Complaint Form**: Public complaint submission system
- **Search**: Article and content search functionality
- **Responsive Design**: Mobile-first responsive layout
- **Modern UI**: Clean design with Plus Jakarta Sans font

#### Backend Features
- **Admin Authentication**: Secure login with password hashing
- **Dashboard**: Statistics and overview
- **Article Management**: CRUD operations for articles
- **Category Management**: Hierarchical categories (parent-child)
- **Banner Management**: Hero banner with sorting
- **Complaint Management**: View and manage public complaints
- **User Management**: Add/remove admin users
- **Search**: Search functionality in all modules

#### Technical Stack
- PHP 8.0+ (Native PHP, no framework)
- MySQL 5.7+ / MariaDB 10.3+
- HTML5, CSS3, Vanilla JavaScript
- Plus Jakarta Sans font (Google Fonts)
- Custom SVG icons
- OpenStreetMap integration

#### Database Schema
- `categories` - Hierarchical category system
- `articles` - Article content management
- `banners` - Hero banner management
- `complaints` - Public complaint system
- `admins` - Admin user management

#### Security Features
- Password hashing with `password_hash()`
- Prepared statements (SQL injection prevention)
- HTML escaping with `htmlspecialchars()`
- Session-based authentication
- File upload validation
- Admin-only access control

#### UI/UX Features
- Sidebar navigation with collapsible groups
- Breadcrumb navigation
- Pagination for long lists
- Flash messages for user feedback
- Modal dialogs
- Loading states
- Empty states
- Error handling

## [Unreleased]

### 🚀 Planned Features
- [ ] API REST for mobile app integration
- [ ] Email notifications for complaints
- [ ] Export complaints to Excel/PDF
- [ ] Multi-language support (ID/EN)
- [ ] Dark mode theme
- [ ] PWA (Progressive Web App)
- [ ] WhatsApp Business integration
- [ ] Real-time notifications with WebSocket
- [ ] Advanced search with filters
- [ ] User registration and profile
- [ ] Comment system for articles
- [ ] Rating system for services
- [ ] Analytics dashboard
- [ ] Backup and restore functionality

### 🔧 Technical Improvements
- [ ] Implement caching system
- [ ] Add unit tests
- [ ] Add integration tests
- [ ] Optimize database queries
- [ ] Add database indexes
- [ ] Implement CDN for assets
- [ ] Add image optimization
- [ ] Implement lazy loading
- [ ] Add service worker
- [ ] Implement rate limiting

### 🎨 UI/UX Improvements
- [ ] Add loading animations
- [ ] Improve mobile navigation
- [ ] Add keyboard shortcuts
- [ ] Improve accessibility (WCAG 2.1)
- [ ] Add print styles
- [ ] Improve form validation
- [ ] Add inline editing
- [ ] Add drag-and-drop upload
- [ ] Add rich text editor
- [ ] Add image gallery

---

## Version History

| Version | Date | Description |
|---------|------|-------------|
| 1.1.0 | 2026-05-26 | Status improvements & documentation |
| 1.0.0 | 2026-05-20 | Initial release |

## Contributing

When contributing to this project, please:

1. Update the CHANGELOG.md with details of changes
2. Follow the format: Added, Changed, Deprecated, Removed, Fixed, Security
3. Use semantic versioning for version numbers
4. Include issue/PR numbers when applicable

## Links

- [README](README.md) - Project documentation
- [INSTALL](INSTALL.md) - Installation guide
- [GitHub Repository](repository-url)
- [Issue Tracker](repository-url/issues)

---

**InfoDepok** - Portal Informasi Kota Depok
