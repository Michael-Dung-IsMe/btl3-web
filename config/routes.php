<?php
/**
 * config/routes.php — Bảng định tuyến cho ứng dụng.
 *
 * Biến $router được truyền từ index.php (instance của App\Kernel\Router).
 *
 * URL Structure:
 *   /                     → Dashboard
 *   /login                → Trang đăng nhập (GET: form, POST: xử lý)
 *   /logout               → Đăng xuất
 *   /users                → Danh sách người dùng
 *   /users/create         → Form tạo mới
 *   /users/store          → Xử lý tạo mới (POST)
 *   /users/{id}/edit      → Form chỉnh sửa
 *   /users/{id}/update    → Xử lý cập nhật (POST)
 *   /users/{id}/delete    → Xóa user
 */

// ── Dashboard ────────────────────────────────────────────────
$router->get('/',              'HomeController', 'index');

// ── Auth ─────────────────────────────────────────────────────
$router->get('/login',         'AuthController', 'showLoginForm');
$router->post('/login',        'AuthController', 'login');
$router->get('/logout',        'AuthController', 'logout');

// ── Users (CRUD) ─────────────────────────────────────────────
$router->get('/users',              'UserController', 'index');
$router->get('/users/create',       'UserController', 'create');
$router->post('/users/store',       'UserController', 'store');
$router->get('/users/{id}/edit',    'UserController', 'edit');
$router->post('/users/{id}/update', 'UserController', 'update');
// ── Categories (CRUD) ────────────────────────────────────────
$router->get('/categories',              'CategoryController', 'index');
$router->get('/categories/create',       'CategoryController', 'create');
$router->post('/categories/store',       'CategoryController', 'store');
$router->get('/categories/{id}/edit',    'CategoryController', 'edit');
$router->post('/categories/{id}/update', 'CategoryController', 'update');
$router->get('/categories/{id}/delete',  'CategoryController', 'delete');

// ── Products (CRUD) ──────────────────────────────────────────
$router->get('/products',              'ProductController', 'index');
$router->get('/products/create',       'ProductController', 'create');
$router->post('/products/store',       'ProductController', 'store');
$router->get('/products/{id}/edit',    'ProductController', 'edit');
$router->post('/products/{id}/update', 'ProductController', 'update');
$router->get('/products/{id}/delete',  'ProductController', 'delete');

// ── Orders (CRUD) ────────────────────────────────────────────
$router->get('/orders',                'OrderController', 'index');
$router->get('/orders/{id}',           'OrderController', 'show');
$router->post('/orders/{id}/status',   'OrderController', 'updateStatus');

// ── API ──────────────────────────────────────────────────────
$router->get('/api/dashboard/stats',   'DashboardApiController', 'stats');

