<?php
/**
 * Cấu hình chung cho ứng dụng
 */

// 1. Tên ứng dụng (Hiển thị trên tiêu đề trình duyệt, Sidebar...)
define('APP_NAME', 'My Admin Dashboard');

// 2. BASE_URL (CỰC KỲ QUAN TRỌNG)
// Đây là đường dẫn thực tế để truy cập dự án từ trình duyệt.
define('BASE_URL', 'http://btl3.local/');

// 3. Đường dẫn thư mục Assets (CSS, JS, Vendor của SB Admin 2)
define('ASSET_URL', BASE_URL . 'public/');

// 4. Đường dẫn vật lý trên ổ đĩa (Dùng cho require, include)
define('ROOT_DIR', dirname(__DIR__)); // Trỏ về thư mục gốc btl3-ltw
define('VIEW_DIR', ROOT_DIR . '/views');

// =========================================================
//  URL Helper — Sinh Clean URL cho toàn bộ ứng dụng
// =========================================================

/**
 * Tạo URL đầy đủ từ đường dẫn tương đối.
 *
 * Cách dùng trong View / Controller:
 *   url('/users')            → http://btl3.local/users
 *   url('/users/5/edit')     → http://btl3.local/users/5/edit
 *   url('/login')            → http://btl3.local/login
 *   url('/')                 → http://btl3.local/
 *   url('/users', ['sort' => 'name', 'page' => 2])
 *       → http://btl3.local/users?sort=name&page=2
 *
 * @param string $path    Đường dẫn bắt đầu bằng '/'
 * @param array  $query   Query parameters tùy chọn
 * @return string         URL đầy đủ
 */
function url(string $path = '/', array $query = []): string
{
    $base = rtrim(BASE_URL, '/');
    $path = '/' . ltrim($path, '/');

    $url = $base . $path;

    if (!empty($query)) {
        // Loại bỏ params rỗng
        $query = array_filter($query, fn($v) => $v !== '' && $v !== null);
        if (!empty($query)) {
            $url .= '?' . http_build_query($query);
        }
    }

    return $url;
}
