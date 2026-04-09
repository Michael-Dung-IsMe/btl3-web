<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Kernel\Validator;

/**
 * UserController — Quản lý CRUD người dùng.
 *
 * 5.1: Sử dụng Flash Messages (session-based) thay vì query-string.
 * 5.2: Sử dụng Validator class để validate & sanitize input.
 * 5.3: Clean URL routing (/users, /users/create, /users/{id}/edit...)
 */
class UserController extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->userModel = new UserModel();
    }

    // =========================================================
    //  Validation Rules
    // =========================================================

    /**
     * Rules dùng chung cho create & update.
     * Update sẽ override password rule thành nullable.
     */
    private function baseRules(): array
    {
        return [
            'name'     => 'required|min:2|max:100',
            'email'    => 'required|email|max:255|unique',
            'password' => 'required|min:8|strong_password',
            'role'     => 'required|in:admin,user,moderator',
            'status'   => 'required|in:active,inactive,banned',
        ];
    }

    // =========================================================
    //  INDEX — Danh sách người dùng
    // =========================================================

    public function index()
    {
        $page    = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage = 10;

        // Sort: 'id' (mặc định) | 'name'
        $sort = in_array($_GET['sort'] ?? '', ['id', 'name']) ? $_GET['sort'] : 'id';

        // Filter
        $roleFilter   = in_array($_GET['role']   ?? '', ['admin', 'user', 'moderator']) ? $_GET['role']   : '';
        $statusFilter = in_array($_GET['status'] ?? '', ['active', 'inactive', 'banned']) ? $_GET['status'] : '';

        // Tìm kiếm — sanitize: trim + strip_tags, tối đa 100 ký tự
        $keyword = mb_substr(strip_tags(trim($_GET['q'] ?? '')), 0, 100);

        $result = $this->userModel->getFilteredList($page, $perPage, $sort, $roleFilter, $statusFilter, $keyword);

        $this->render('users/index', [
            'title'        => 'Quản lý người dùng',
            'users'        => $result['data'],
            'total'        => $result['total'],
            'totalPages'   => $result['totalPages'],
            'page'         => $result['page'],
            'perPage'      => $result['perPage'],
            // Giữ lại state cho UI
            'sort'         => $sort,
            'roleFilter'   => $roleFilter,
            'statusFilter' => $statusFilter,
            'keyword'      => $keyword,
        ]);
    }

    // =========================================================
    //  CREATE — Hiển thị form thêm mới
    // =========================================================

    public function create()
    {
        $this->render('users/create', [
            'title'  => 'Thêm tài khoản mới',
            'errors' => [],
            'old'    => [],
        ]);
    }

    // =========================================================
    //  STORE — Xử lý POST tạo mới user
    // =========================================================

    public function store()
    {
        // --- Validate & Sanitize ---
        $validator = new Validator($_POST, $this->baseRules());

        // Đăng ký kiểm tra email unique (không exclude ai)
        $validator->setUniqueChecker(function (string $field, string $value): bool {
            if ($field === 'email') {
                return $this->userModel->isEmailTaken($value);
            }
            return false;
        });

        // --- Nếu có lỗi → render lại form ---
        if ($validator->fails()) {
            $this->render('users/create', [
                'title'  => 'Thêm tài khoản mới',
                'errors' => $validator->errors(),
                'old'    => $validator->old(),
            ]);
            return;
        }

        // --- Tạo user ---
        $data = $validator->validated();
        $this->userModel->createUser($data);

        // --- Flash message & redirect ---
        $this->flash('success', 'Tạo tài khoản mới thành công!');
        $this->redirect('users');
    }

    // =========================================================
    //  EDIT — Hiển thị form chỉnh sửa
    // =========================================================

    public function edit()
    {
        $id   = (int) ($_GET['id'] ?? 0);
        $user = $this->userModel->find($id);

        if (!$user) {
            $this->flash('error', 'Không tìm thấy tài khoản.');
            $this->redirect('users');
        }

        $this->render('users/edit', [
            'title'  => 'Chỉnh sửa tài khoản',
            'user'   => $user,
            'errors' => [],
            'old'    => [],
        ]);
    }

    // =========================================================
    //  UPDATE — Xử lý POST cập nhật user
    // =========================================================

    public function update()
    {
        $id   = (int) ($_GET['id'] ?? 0);
        $user = $this->userModel->find($id);

        if (!$user) {
            $this->flash('error', 'Không tìm thấy tài khoản.');
            $this->redirect('users');
        }

        // --- Rules cho update: password là nullable ---
        $rules = $this->baseRules();
        $rules['password'] = 'nullable|min:8|strong_password';

        $validator = new Validator($_POST, $rules);

        // Kiểm tra email unique, bỏ qua user hiện tại
        $validator->setUniqueChecker(function (string $field, string $value) use ($id): bool {
            if ($field === 'email') {
                return $this->userModel->isEmailTaken($value, $id);
            }
            return false;
        });

        // --- Nếu có lỗi → render lại form ---
        if ($validator->fails()) {
            $this->render('users/edit', [
                'title'  => 'Chỉnh sửa tài khoản',
                'user'   => $user,
                'errors' => $validator->errors(),
                'old'    => $validator->old(),
            ]);
            return;
        }

        // --- Cập nhật thông tin cơ bản ---
        $data = $validator->validated();
        $this->userModel->updateInfo($id, $data);

        // --- Nếu có nhập mật khẩu mới → đổi thêm ---
        if (!empty($data['password'])) {
            $this->userModel->updatePassword($id, $data['password']);
        }

        // --- Flash message & redirect ---
        $this->flash('success', 'Cập nhật tài khoản thành công!');
        $this->redirect('users');
    }

    // =========================================================
    //  DELETE — Xóa user
    // =========================================================

    public function delete()
    {
        $id   = (int) ($_GET['id'] ?? 0);
        $user = $this->userModel->find($id);

        // Không tìm thấy user
        if (!$user) {
            $this->flash('error', 'Không tìm thấy tài khoản cần xóa.');
            $this->redirect('users');
        }

        // Không được tự xóa chính mình
        $currentUser = $this->currentUser();
        if ($id === (int) $currentUser['id']) {
            $this->flash('warning', 'Bạn không thể xóa chính tài khoản của mình.');
            $this->redirect('users');
        }

        $this->userModel->delete($id);

        $this->flash('success', 'Đã xóa tài khoản thành công.');
        $this->redirect('users');
    }
}
