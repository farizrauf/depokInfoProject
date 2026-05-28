<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
    return trim($text, '-') ?: 'item-' . time();
}

function excerpt(string $html, int $limit = 160): string
{
    $text = trim(preg_replace('/\s+/', ' ', strip_tags($html)) ?? '');
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return mb_substr($text, 0, $limit - 3) . '...';
}

function current_admin(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function require_admin(): void
{
    if (!current_admin()) {
        redirect('admin/login.php');
    }
}

function flash(?string $message = null, string $type = 'success'): ?array
{
    if ($message !== null) {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        return null;
    }

    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function unique_slug(string $table, string $name, ?int $ignoreId = null): string
{
    $base = slugify($name);
    $slug = $base;
    $i = 2;

    while (true) {
        $sql = "SELECT id FROM {$table} WHERE slug = ?";
        $params = [$slug];
        if ($ignoreId) {
            $sql .= ' AND id != ?';
            $params[] = $ignoreId;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        if (!$stmt->fetch()) {
            return $slug;
        }
        $slug = $base . '-' . $i++;
    }
}

function all_categories(): array
{
    return db()->query('SELECT * FROM categories ORDER BY COALESCE(parent_id, 0), name')->fetchAll();
}

function build_category_tree(array $categories, ?int $parentId = null): array
{
    $branch = [];
    foreach ($categories as $category) {
        $categoryParent = empty($category['parent_id']) ? null : (int) $category['parent_id'];
        if ($categoryParent === $parentId) {
            $category['children'] = build_category_tree($categories, (int) $category['id']);
            $branch[] = $category;
        }
    }
    return $branch;
}

function render_category_tree(array $tree, ?string $activeSlug = null): string
{
    if (!$tree) {
        return '<p class="muted">Belum ada kategori.</p>';
    }

    $html = '<ul class="category-tree">';
    foreach ($tree as $category) {
        $active = $category['slug'] === $activeSlug ? ' class="active"' : '';
        $html .= '<li>';
        $html .= '<a' . $active . ' href="' . e(url('category.php?slug=' . $category['slug'])) . '">' . e($category['name']) . '</a>';
        if (!empty($category['children'])) {
            $html .= render_category_tree($category['children'], $activeSlug);
        }
        $html .= '</li>';
    }
    return $html . '</ul>';
}

function category_options(?int $selected = null, ?int $excludeId = null): string
{
    $tree = build_category_tree(all_categories());
    return category_options_from_tree($tree, $selected, $excludeId);
}

function category_options_from_tree(array $tree, ?int $selected, ?int $excludeId, int $depth = 0): string
{
    $html = '';
    foreach ($tree as $category) {
        if ($excludeId && (int) $category['id'] === $excludeId) {
            continue;
        }
        $prefix = str_repeat('-- ', $depth);
        $isSelected = $selected && (int) $category['id'] === $selected ? ' selected' : '';
        $html .= '<option value="' . (int) $category['id'] . '"' . $isSelected . '>' . e($prefix . $category['name']) . '</option>';
        if (!empty($category['children'])) {
            $html .= category_options_from_tree($category['children'], $selected, $excludeId, $depth + 1);
        }
    }
    return $html;
}

function category_breadcrumbs(int $categoryId): array
{
    $items = [];
    while ($categoryId > 0) {
        $stmt = db()->prepare('SELECT id, parent_id, name, slug FROM categories WHERE id = ?');
        $stmt->execute([$categoryId]);
        $category = $stmt->fetch();
        if (!$category) {
            break;
        }
        array_unshift($items, $category);
        $categoryId = (int) ($category['parent_id'] ?? 0);
    }
    return $items;
}

function upload_image(string $field): ?string
{
    if (empty($_FILES[$field]['name'])) {
        return null;
    }

    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gambar gagal.');
    }

    $maxSize = 2 * 1024 * 1024;
    if ($_FILES[$field]['size'] > $maxSize) {
        throw new RuntimeException('Ukuran gambar maksimal 2MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES[$field]['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
    }

    if (!is_dir(UPLOAD_PATH)) {
        mkdir(UPLOAD_PATH, 0775, true);
    }

    $filename = date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
    move_uploaded_file($_FILES[$field]['tmp_name'], UPLOAD_PATH . '/' . $filename);

    return $filename;
}

function article_image(?string $filename): string
{
    if (!$filename) {
        return url('assets/img/placeholder.svg');
    }
    if (str_starts_with($filename, 'assets/') || str_starts_with($filename, 'uploads/')) {
        return url($filename);
    }
    return UPLOAD_URL . '/' . $filename;
}

function location_type_icon(string $theme): string
{
    $attrs = 'xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';

    return match ($theme) {
        'government' => "<svg {$attrs}><path d=\"M3 21h18\"/><path d=\"M6 21V7l6-4 6 4v14\"/><path d=\"M10 21v-4h4v4\"/><path d=\"M10 11h4\"/></svg>",
        'service' => "<svg {$attrs}><path d=\"M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2\"/><rect x=\"9\" y=\"3\" width=\"6\" height=\"4\" rx=\"1\"/><path d=\"M9 12h6\"/><path d=\"M9 16h4\"/></svg>",
        'health' => "<svg {$attrs}><path d=\"M12 6v12\"/><path d=\"M6 12h12\"/><path d=\"M20 12a8 8 0 1 1-16 0 8 8 0 0 1 16 0z\"/></svg>",
        'transport' => "<svg {$attrs}><rect x=\"4\" y=\"10\" width=\"16\" height=\"8\" rx=\"2\"/><path d=\"M4 14h16\"/><path d=\"M8 18v2\"/><path d=\"M16 18v2\"/><path d=\"M8 10V7a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v3\"/></svg>",
        'education' => "<svg {$attrs}><path d=\"M22 10v6M2 10l10-5 10 5-10 5z\"/><path d=\"M6 12v5c0 1 2 3 6 3s6-2 6-3v-5\"/></svg>",
        'facility' => "<svg {$attrs}><path d=\"M3 21h18\"/><path d=\"M5 21V7l8-4v18\"/><path d=\"M19 21V11l-6-3\"/><path d=\"M9 9h1\"/><path d=\"M9 13h1\"/><path d=\"M9 17h1\"/></svg>",
        'tourism' => "<svg {$attrs}><path d=\"M3 21h18\"/><path d=\"M5 21V9l7-4 7 4v12\"/><path d=\"M9 21v-6h6v6\"/></svg>",
        'commerce' => "<svg {$attrs}><path d=\"M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z\"/><path d=\"M3 6h18\"/><path d=\"M16 10a4 4 0 0 1-8 0\"/></svg>",
        'all' => "<svg {$attrs}><circle cx=\"12\" cy=\"12\" r=\"9\"/><path d=\"M8 12h8\"/><path d=\"M12 8v8\"/></svg>",
        default => "<svg {$attrs}><path d=\"M12 21s7-4.35 7-10a7 7 0 1 0-14 0c0 5.65 7 10 7 10z\"/><circle cx=\"12\" cy=\"11\" r=\"2.5\"/></svg>",
    };
}

function complaint_statuses(): array
{
    return [
        'baru' => [
            'label' => 'Baru',
            'color' => '#0ea5e9',
            'description' => 'Laporan baru masuk, menunggu ditinjau admin',
        ],
        'diproses' => [
            'label' => 'Diproses',
            'color' => '#f59e0b',
            'description' => 'Sedang ditindaklanjuti oleh tim terkait',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'color' => '#10b981',
            'description' => 'Pengaduan telah selesai ditangani',
        ],
    ];
}

function sidebar_icon(string $type): string
{
    $attrs = 'xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';

    return match ($type) {
        'info' => "<svg {$attrs}><path d=\"M3 21h18\"/><path d=\"M6 21V7l6-4 6 4v14\"/><path d=\"M10 21v-4h4v4\"/><path d=\"M10 11h4\"/></svg>",
        'service' => "<svg {$attrs}><path d=\"M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2\"/><rect x=\"9\" y=\"3\" width=\"6\" height=\"4\" rx=\"1\"/><path d=\"M9 12h6\"/><path d=\"M9 16h4\"/></svg>",
        'business' => "<svg {$attrs}><path d=\"M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z\"/><path d=\"M3 6h18\"/><path d=\"M16 10a4 4 0 0 1-8 0\"/></svg>",
        'tourism' => "<svg {$attrs}><path d=\"M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z\"/><path d=\"M12 7h.01\"/></svg>",
        'facility' => "<svg {$attrs}><path d=\"M3 21h18\"/><path d=\"M5 21V7l8-4v18\"/><path d=\"M19 21V11l-6-3\"/><path d=\"M9 9h1\"/><path d=\"M9 13h1\"/><path d=\"M9 17h1\"/></svg>",
        'contact' => "<svg {$attrs}><path d=\"M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z\"/></svg>",
        default => "<svg {$attrs}><path d=\"M3 21h18\"/></svg>",
    };
}


