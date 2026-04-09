<?php

namespace App\Models;

/**
 * UserModel — Xử lý mọi thao tác CRUD với bảng `users`.
 *
 * Kế thừa toàn bộ phương thức chung từ BaseModel.
 * Chỉ định nghĩa thêm các nghiệp vụ đặc thù của bảng users.
 */
class UserModel extends BaseModel
{
    protected $table = 'users';
    protected $pk    = 'id';
    /**
     * Lấy danh sách users có phân trang + tìm kiếm + filter + sort.
     *
     * @param int    $page
     * @param int    $perPage
     * @param string $sort    'id' | 'name'  — luôn ASC
     * @param string $role    '' | 'admin' | 'user' | 'moderator'
     * @param string $status  '' | 'active' | 'inactive' | 'banned'
     * @param string $keyword Từ khóa tìm kiếm theo tên hoặc email (LIKE)
     * @return array ['data', 'total', 'totalPages', 'page', 'perPage']
     */
    public function getFilteredList(
        int    $page    = 1,
        int    $perPage = 10,
        string $sort    = 'id',
        string $role    = '',
        string $status  = '',
        string $keyword = ''
    ): array {
        // Whitelist cột sort
        $sortCol = in_array($sort, ['id', 'name']) ? $sort : 'id';

        // Xây dựng WHERE động
        $where  = [];
        $params = [];

        // Tìm kiếm theo tên HOẶC email
        if ($keyword !== '') {
            $where[]            = '(`name` LIKE :keyword OR `email` LIKE :keyword)';
            $params[':keyword'] = '%' . $keyword . '%';
        }

        if ($role !== '') {
            $where[]         = '`role` = :role';
            $params[':role'] = $role;
        }

        if ($status !== '') {
            $where[]           = '`status` = :status';
            $params[':status'] = $status;
        }

        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        // Đếm tổng (theo filter + search)
        $countSql = "SELECT COUNT(*) FROM `users` {$whereClause}";
        $stmt     = $this->db->prepare($countSql);
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();

        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;
        $offset     = ($page - 1) * $perPage;

        // Lấy dữ liệu
        $dataSql = "SELECT * FROM `users` {$whereClause}
                    ORDER BY `{$sortCol}` ASC
                    LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($dataSql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit',  $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'       => $stmt->fetchAll(),
            'total'      => $total,
            'totalPages' => $totalPages,
            'page'       => $page,
            'perPage'    => $perPage,
        ];
    }

    /**
     * Tìm user theo email (dùng cho đăng nhập / kiểm tra trùng).
     *
     * @param string $email
     * @return array|false
     */
    public function findByEmail(string $email)
    {
        return $this->findBy('email', $email, true);
    }

    /**
     * Lấy danh sách users theo role.
     *
     * @param string $role  'admin' | 'user' | 'moderator'
     * @return array
     */
    public function getByRole(string $role): array
    {
        return $this->findBy('role', $role);
    }

    /**
     * Lấy danh sách users theo trạng thái.
     *
     * @param string $status 'active' | 'inactive' | 'banned'
     * @return array
     */
    public function getByStatus(string $status): array
    {
        return $this->findBy('status', $status);
    }

    /**
     * Tìm kiếm user theo tên hoặc email (LIKE).
     *
     * @param string $keyword Từ khóa tìm kiếm
     * @return array
     */
    public function search(string $keyword): array
    {
        $keyword = '%' . trim($keyword) . '%';
        $sql = "SELECT * FROM `users`
                WHERE `name` LIKE :keyword OR `email` LIKE :keyword
                ORDER BY `created_at` DESC";
        return $this->query($sql, [':keyword' => $keyword]);
    }

    /**
     * Thống kê số lượng user theo từng role.
     * Trả về: [['role' => 'admin', 'total' => 3], ...]
     *
     * @return array
     */
    public function countByRole(): array
    {
        $sql = "SELECT `role`, COUNT(*) as `total` FROM `users` GROUP BY `role`";
        return $this->query($sql);
    }

    /**
     * Thống kê số lượng user theo từng status.
     *
     * @return array
     */
    public function countByStatus(): array
    {
        $sql = "SELECT `status`, COUNT(*) as `total` FROM `users` GROUP BY `status`";
        return $this->query($sql);
    }
    /**
     * Tạo user mới — tự động hash mật khẩu.
     *
     * @param array $data  ['name', 'email', 'password', 'role', 'status']
     * @return int  ID của user vừa tạo
     */
    public function createUser(array $data): int
    {
        return $this->insert([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'password'   => password_hash($data['password'], PASSWORD_BCRYPT),
            'role'       => $data['role']   ?? 'user',
            'status'     => $data['status'] ?? 'active',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
    /**
     * Cập nhật thông tin cơ bản của user (không đổi mật khẩu).
     *
     * @param int   $id
     * @param array $data  ['name', 'email', 'role', 'status']
     * @return int  Số dòng bị ảnh hưởng
     */
    public function updateInfo(int $id, array $data): int
    {
        return $this->update($id, [
            'name'   => $data['name'],
            'email'  => $data['email'],
            'role'   => $data['role'],
            'status' => $data['status'],
        ]);
    }

    /**
     * Đổi mật khẩu user — tự động hash mật khẩu mới.
     *
     * @param int    $id
     * @param string $newPassword  Mật khẩu mới (plain text)
     * @return int  Số dòng bị ảnh hưởng
     */
    public function updatePassword(int $id, string $newPassword): int
    {
        return $this->update($id, [
            'password' => password_hash($newPassword, PASSWORD_BCRYPT),
        ]);
    }

    /**
     * Cập nhật trạng thái user.
     *
     * @param int    $id
     * @param string $status  'active' | 'inactive' | 'banned'
     * @return int
     */
    public function updateStatus(int $id, string $status): int
    {
        return $this->update($id, ['status' => $status]);
    }
    /**
     * Kiểm tra email đã tồn tại hay chưa (dùng khi tạo mới hoặc cập nhật).
     *
     * @param string   $email
     * @param int|null $excludeId  Bỏ qua ID này (dùng khi update)
     * @return bool
     */
    public function isEmailTaken(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $sql  = "SELECT COUNT(*) FROM `users` WHERE `email` = :email AND `id` != :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':email' => $email, ':id' => $excludeId]);
        } else {
            $sql  = "SELECT COUNT(*) FROM `users` WHERE `email` = :email";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':email' => $email]);
        }

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Xác thực mật khẩu của user (dùng cho đăng nhập).
     *
     * @param string $plainPassword  Mật khẩu người dùng nhập
     * @param string $hashedPassword Mật khẩu đã hash trong DB
     * @return bool
     */
    public function verifyPassword(string $plainPassword, string $hashedPassword): bool
    {
        return password_verify($plainPassword, $hashedPassword);
    }
}
