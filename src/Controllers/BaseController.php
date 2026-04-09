<?php

namespace App\Controllers;

abstract class BaseController
{
    // =========================================================
    //  Session
    // =========================================================

    /**
     * Khởi động session nếu chưa có.
     * Gọi sớm trong constructor của mỗi controller.
     */
    protected function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Lấy thông tin user đang đăng nhập từ session.
     *
     * @return array|null  Mảng ['id', 'name', 'email', 'role', 'status'] hoặc null
     */
    protected function currentUser(): ?array
    {
        $this->startSession();
        return $_SESSION['user'] ?? null;
    }

    // =========================================================
    //  Auth Guard
    // =========================================================

    /**
     * Bảo vệ controller — chỉ cho phép người dùng đã đăng nhập.
     * Nếu chưa đăng nhập → lưu flash message rồi redirect về trang Login.
     *
     * Cách dùng: gọi $this->requireAuth() trong __construct() của controller con.
     */
    protected function requireAuth(): void
    {
        $this->startSession();

        if (empty($_SESSION['user'])) {
            $_SESSION['login_error'] = 'Vui lòng đăng nhập để tiếp tục.';
            $this->redirect('login');
        }
    }

    /**
     * Kiểm tra role của user hiện tại.
     * Nếu không đủ quyền → redirect về Dashboard với thông báo lỗi.
     *
     * @param string|array $roles  Role được phép, ví dụ: 'admin' hoặc ['admin', 'moderator']
     */
    protected function requireRole($roles): void
    {
        $this->requireAuth();

        $user           = $_SESSION['user'];
        $allowedRoles   = (array) $roles;

        if (!in_array($user['role'], $allowedRoles, true)) {
            $this->flash('error', 'Bạn không có quyền thực hiện thao tác này.');
            $this->redirect('');
        }
    }

    // =========================================================
    //  Flash Messages
    // =========================================================

    /**
     * Lưu flash message vào session.
     * Flash message sẽ được hiển thị 1 lần duy nhất rồi tự xóa.
     *
     * @param string $type     'success' | 'error' | 'warning' | 'info'
     * @param string $message  Nội dung thông báo
     */
    protected function flash(string $type, string $message): void
    {
        $this->startSession();
        $key = 'flash_' . $type;
        $_SESSION[$key] = $message;
    }

    // =========================================================
    //  Render & Redirect
    // =========================================================

    /**
     * Render một view với layout chỉ định.
     *
     * @param string $viewPath  Đường dẫn view (ví dụ: 'auth/login', 'users/index')
     * @param array  $data      Dữ liệu truyền vào view
     * @param string $layout    Tên layout (mặc định: 'admin'; dùng 'auth' cho trang login)
     */
    protected function render(string $viewPath, array $data = [], string $layout = 'admin'): void
    {
        extract($data);

        $viewFile   = VIEW_DIR . '/' . $viewPath . '.php';
        $layoutFile = VIEW_DIR . '/layouts/' . $layout . '.php';

        if (!file_exists($viewFile)) {
            die("View file not found: " . $viewFile);
        }

        if (!file_exists($layoutFile)) {
            die("Layout file not found: " . $layoutFile);
        }

        $contentView = $viewFile;
        require_once $layoutFile;
    }

    /**
     * Chuyển hướng trang.
     *
     * @param string $path  Đường dẫn Clean URL (ví dụ: 'users', 'login', 'users/5/edit')
     */
    protected function redirect(string $path = ''): void
    {
        $base = rtrim(BASE_URL, '/');
        $path = ltrim($path, '/');
        $location = $path !== '' ? "{$base}/{$path}" : "{$base}/";

        header("Location: " . $location);
        exit();
    }
}

