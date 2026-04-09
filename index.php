<?php
/**
 * index.php — Front Controller (Điểm vào duy nhất).
 *
 * Mọi request đều được .htaccess chuyển hướng về đây.
 * Router sẽ phân tích URI và dispatch đến Controller tương ứng.
 */

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/app.php';

use App\Kernel\Router;

// Khởi tạo Router
$router = new Router();

// Nạp bảng định tuyến
require_once __DIR__ . '/config/routes.php';

// Dispatch — Phân tích URL và thực thi controller
$router->dispatch();
