# Icon Guide - InfoDepok

Dokumentasi icon SVG yang digunakan di aplikasi InfoDepok.

## 📍 Sidebar Navigation Icons

Icon sidebar menggunakan SVG dengan stroke-based design yang konsisten dengan tema aplikasi.

### Icon yang Tersedia

| Icon Type | Kategori | Deskripsi | Preview |
|-----------|----------|-----------|---------|
| `info` | Tentang Depok | Circle dengan info symbol (i) | ℹ️ |
| `service` | Layanan Publik | Clipboard dengan checklist | 📋 |
| `business` | UMKM | Shopping bag | 🛍️ |
| `tourism` | Pariwisata | Map pin/location marker | 📍 |
| `facility` | Fasilitas Umum | Building/warehouse | 🏢 |
| `contact` | Kontak | Phone/telephone | 📞 |

### Spesifikasi Teknis

```
Width: 18px
Height: 18px
ViewBox: 0 0 24 24
Stroke Width: 2
Stroke Linecap: round
Stroke Linejoin: round
Fill: none
Color: currentColor (inherit dari parent)
```

### Penggunaan

Icon dipanggil melalui helper function `sidebar_icon()`:

```php
// Di sidebar.php
sidebar_icon('info')      // Icon info circle
sidebar_icon('service')   // Icon clipboard
sidebar_icon('business')  // Icon shopping bag
sidebar_icon('tourism')   // Icon map pin
sidebar_icon('facility')  // Icon building
sidebar_icon('contact')   // Icon phone
```

### CSS Styling

```css
.nav-icon {
  display: grid;
  place-items: center;
  width: 20px;
  height: 20px;
  flex-shrink: 0;
}

.nav-icon svg {
  width: 18px;
  height: 18px;
  display: block;
}
```

Icon akan mengikuti warna dari parent element (currentColor), sehingga:
- Normal state: warna default
- Hover state: warna berubah sesuai hover
- Active state: warna berubah sesuai active

## 🗺️ Map Location Icons

Icon untuk peta interaktif menggunakan sistem yang berbeda dengan ukuran lebih besar.

### Icon yang Tersedia

| Icon Type | Kategori | Ukuran |
|-----------|----------|--------|
| `government` | Pemerintahan | 22x22px |
| `service` | Layanan Publik | 22x22px |
| `health` | Kesehatan | 22x22px |
| `transport` | Transportasi | 22x22px |
| `education` | Pendidikan | 22x22px |
| `facility` | Fasilitas | 22x22px |
| `tourism` | Wisata | 22x22px |
| `commerce` | Komersial | 22x22px |
| `all` | Semua Kategori | 22x22px |

### Penggunaan

Icon dipanggil melalui helper function `location_type_icon()`:

```php
// Di peta.php atau map_locations.php
location_type_icon('government')
location_type_icon('health')
location_type_icon('tourism')
```

## 🎨 Menambah Icon Baru

### 1. Tambahkan ke Helper Function

Edit `includes/functions.php`:

```php
function sidebar_icon(string $type): string
{
    $attrs = 'xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';

    return match ($type) {
        // ... existing icons
        'new_icon' => "<svg {$attrs}><path d=\"...\"/></svg>",
        default => "<svg {$attrs}><circle cx=\"12\" cy=\"12\" r=\"10\"/></svg>",
    };
}
```

### 2. Gunakan di Sidebar

Edit `includes/sidebar.php`:

```php
[
    'label' => 'Kategori Baru',
    'slug' => 'kategori-baru',
    'icon' => 'new_icon',  // Gunakan nama icon baru
    'children' => [...]
]
```

## 📦 Sumber Icon

Icon menggunakan style dari **Lucide Icons** (https://lucide.dev/):
- Open source
- MIT License
- Konsisten dengan design system modern
- Mudah dikustomisasi

### Cara Mendapatkan Icon Baru

1. Kunjungi https://lucide.dev/icons
2. Cari icon yang diinginkan
3. Copy SVG code
4. Paste ke helper function dengan format yang sesuai
5. Sesuaikan width, height, dan attributes

### Contoh Konversi

**Original dari Lucide:**
```html
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
  <circle cx="12" cy="12" r="10"/>
  <path d="M12 16v-4"/>
  <path d="M12 8h.01"/>
</svg>
```

**Converted untuk InfoDepok:**
```php
'info' => "<svg {$attrs}><circle cx=\"12\" cy=\"12\" r=\"10\"/><path d=\"M12 16v-4\"/><path d=\"M12 8h.01\"/></svg>"
```

## 🎯 Best Practices

### DO ✅
- Gunakan icon yang konsisten dengan tema
- Pastikan icon mudah dikenali
- Gunakan stroke-based icon (bukan fill)
- Test icon di berbagai ukuran layar
- Gunakan currentColor untuk warna

### DON'T ❌
- Jangan gunakan icon yang terlalu kompleks
- Jangan mix style icon (stroke vs fill)
- Jangan hardcode warna di SVG
- Jangan gunakan icon yang terlalu besar
- Jangan lupa accessibility (aria-hidden)

## 🔍 Troubleshooting

### Icon tidak muncul
- Periksa nama icon di helper function
- Pastikan SVG syntax benar
- Check browser console untuk error

### Icon terlalu besar/kecil
- Sesuaikan width/height di CSS `.nav-icon svg`
- Jangan ubah viewBox SVG

### Icon warna tidak berubah saat hover
- Pastikan menggunakan `stroke="currentColor"`
- Jangan gunakan `fill` untuk stroke-based icon
- Check CSS parent element

### Icon tidak center
- Pastikan `.nav-icon` menggunakan `display: grid`
- Gunakan `place-items: center`
- Set `flex-shrink: 0` untuk prevent shrinking

## 📊 Icon Mapping

### Sidebar Menu → Icon

```
Tentang Depok      → info      (ℹ️ Info circle)
Layanan Publik     → service   (📋 Clipboard)
UMKM               → business  (🛍️ Shopping bag)
Pariwisata         → tourism   (📍 Map pin)
Fasilitas Umum     → facility  (🏢 Building)
Kontak             → contact   (📞 Phone)
```

### Map Categories → Icon

```
Pemerintahan       → government  (🏛️ Government building)
Layanan Publik     → service     (📋 Clipboard)
Kesehatan          → health      (➕ Medical cross)
Transportasi       → transport   (🚌 Bus)
Pendidikan         → education   (🎓 Graduation cap)
Fasilitas          → facility    (🏢 Building)
Wisata             → tourism     (🏠 House)
Komersial          → commerce    (🛍️ Shopping bag)
Semua              → all         (➕ Plus in circle)
```

## 🔄 Update History

### Version 1.1.0 (Current)
- ✅ Replaced text-based icons (i, L, U, P, F, K) with SVG icons
- ✅ Added `sidebar_icon()` helper function
- ✅ Updated CSS for SVG icon display
- ✅ Improved visual consistency

### Version 1.0.0
- ⚪ Used text-based icons in circles
- ⚪ Limited customization options

## 📞 Support

Jika ada pertanyaan tentang icon:
- Check dokumentasi Lucide: https://lucide.dev
- Lihat `includes/functions.php` untuk implementasi
- Lihat `includes/sidebar.php` untuk penggunaan

---

**InfoDepok** - Portal Informasi Kota Depok
Icon System Documentation
