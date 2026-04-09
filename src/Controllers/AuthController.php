<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * AuthController — Xử lý xác thực người dùng.
 *
 * 4.1: Hiển thị form đăng nhập (layout riêng).
 * 4.2: Xác thực email + password_verify(), khởi tạo Session.
 * 4.4: Đăng xuất — hủy toàn bộ session, redirect về Login.
 * 5.3: Clean URL — /login, /logout
 */
class AuthController extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        // AuthController KHÔNG gọi requireAuth() — đây là trang public
        $this->startSession();
        $this->userModel = new UserModel();
    }

    // =========================================================
    //  Helper nội bộ
    // =========================================================

    private function isLoggedIn(): bool
    {
        return !empty($_SESSION['user']);
    }

    // =========================================================
    //  GET  /login
    // =========================================================

    public function index(): void
    {
        $this->showLoginForm();
    }

    /**
     * Hiển thị trang Đăng nhập.
     * Nếu đã đăng nhập → redirect về Dashboard.
     */
    public function showLoginForm(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('');
            return;
        }

        $error   = $_SESSION['login_error']   ?? null;
        $success = $_SESSION['login_success']  ?? null;
        $errors  = $_SESSION['login_errors']   ?? [];
        $old     = $_SESSION['login_old']      ?? [];

        unset($_SESSION['login_error'], $_SESSION['login_success'], $_SESSION['login_errors'], $_SESSION['login_old']);

        $this->render('auth/login', [
            'title'   => 'Đăng nhập',
            'error'   => $error,
            'success' => $success,
            'errors'  => $errors,
            'old'     => $old,
        ], 'auth');
    }

    // =========================================================
    //  POST  /login
    // =========================================================

    /**
     * Xử lý POST từ form đăng nhập.
     *
     *   1. Chỉ chấp nhận POST
     *   2. Validate input
     *   3. findByEmail()
     *   4. password_verify()
     *   5. Kiểm tra status (banned / inactive)
     *   6. session_regenerate_id() + lưu $_SESSION['user']
     */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
            return;
        }

        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        // ── 2. Validate ──────────────────────────────────────
        $errors = [];

        if (empty($email)) {
            $errors['email'] = 'Email không được để trống.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Địa chỉ email không hợp lệ.';
        }

        if (empty($password)) {
            $errors['password'] = 'Mật khẩu không được để trống.';
        }

        if (!empty($errors)) {
            $_SESSION['login_errors'] = $errors;
            $_SESSION['login_old']    = ['email' => $email];
            $this->redirect('login');
            return;
        }

        // ── 3. Tìm user ───────────────────────────────────────
        $user = $this->userModel->findByEmail($email);

        // ── 4. Xác thực mật khẩu ─────────────────────────────
        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            $_SESSION['login_error'] = 'Email hoặc mật khẩu không chính xác.';
            $_SESSION['login_old']   = ['email' => $email];
            $this->redirect('login');
            return;
        }

        // ── 5. Kiểm tra trạng thái tài khoản ─────────────────
        if ($user['status'] === 'banned') {
            $_SESSION['login_error'] = 'Tài khoản của bạn đã bị khoá. Vui lòng liên hệ quản trị viên.';
            $this->redirect('login');
            return;
        }

        if ($user['status'] === 'inactive') {
            $_SESSION['login_error'] = 'Tài khoản chưa được kích hoạt.';
            $this->redirect('login');
            return;
        }

        // ── 6. Khởi tạo Session ───────────────────────────────
        session_regenerate_id(true); // chống Session Fixation Attack

        $_SESSION['user'] = [
            'id'     => $user['id'],
            'name'   => $user['name'],
            'email'  => $user['email'],
            'role'   => $user['role'],
            'status' => $user['status'],
        ];

        $this->flash('success', 'Chào mừng trở lại, ' . htmlspecialchars($user['name']) . '!');

        $this->redirect('');
    }

    // =========================================================
    //  GET  /logout
    // =========================================================

    /**
     * Đăng xuất — hủy toàn bộ session và redirect về trang Login.
     *
     * Quy trình:
     *   1. Xoá toàn bộ biến session
     *   2. Xoá cookie PHPSESSID trên trình duyệt
     *   3. Hủy phiên session trên server
     *   4. Redirect về trang Login với flash message
     */
    public function logout(): void
    {
        // 1. Xoá hết biến session
        $_SESSION = [];

        // 2. Xoá cookie phiên trên trình duyệt
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // 3. Hủy session trên server
        session_destroy();

        // 4. Khởi tạo session mới để lưu flash message
        session_start();
        $_SESSION['login_success'] = 'Bạn đã đăng xuất thành công.';

        $this->redirect('login');
    }
}
