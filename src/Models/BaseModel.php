<?php

namespace App\Models;

use App\Kernel\Database;
use PDO;

/**
 * BaseModel — Lớp cha chứa các phương thức dùng chung cho mọi Model.
 *
 * Mỗi Model con kế thừa class này và khai báo:
 *   protected string $table    — Tên bảng trong DB
 *   protected string $pk = 'id' — Tên cột primary key (mặc định 'id')
 */
abstract class BaseModel
{
    /** @var \PDO */
    protected $db;

    /** @var string Tên bảng — bắt buộc khai báo ở class con */
    protected $table;

    /** @var string Tên cột primary key */
    protected $pk = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Lấy tất cả bản ghi, hỗ trợ sắp xếp.
     *
     * @param string $orderBy  Cột sắp xếp (ví dụ: 'created_at')
     * @param string $direction 'ASC' | 'DESC'
     * @return array
     */
    public function all(string $orderBy = 'id', string $direction = 'ASC'): array
    {
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        $sql = "SELECT * FROM `{$this->table}` ORDER BY `{$orderBy}` {$direction}";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Tìm một bản ghi theo primary key.
     *
     * @param int|string $id
     * @return array|false
     */
    public function find($id)
    {
        $sql  = "SELECT * FROM `{$this->table}` WHERE `{$this->pk}` = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Tìm bản ghi theo một cột bất kỳ.
     *
     * @param string     $column Tên cột
     * @param mixed      $value  Giá trị cần tìm
     * @param bool       $single true → trả về 1 row, false → trả về nhiều row
     * @return array|false
     */
    public function findBy(string $column, $value, bool $single = false)
    {
        $sql  = "SELECT * FROM `{$this->table}` WHERE `{$column}` = :value";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':value' => $value]);
        return $single ? $stmt->fetch() : $stmt->fetchAll();
    }

    /**
     * Thêm mới một bản ghi.
     *
     * @param array $data  Mảng ['cột' => 'giá trị']
     * @return int  ID của bản ghi vừa thêm
     */
    public function insert(array $data): int
    {
        $columns      = implode('`, `', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql  = "INSERT INTO `{$this->table}` (`{$columns}`) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);

        foreach ($data as $key => $value) {
            $stmt->bindValue(":{$key}", $value);
        }

        $stmt->execute();
        return (int) $this->db->lastInsertId();
    }

    /**
     * Cập nhật bản ghi theo primary key.
     *
     * @param int|string $id
     * @param array      $data  Mảng ['cột' => 'giá trị mới']
     * @return int  Số dòng bị ảnh hưởng
     */
    public function update($id, array $data): int
    {
        $setParts = [];
        foreach (array_keys($data) as $key) {
            $setParts[] = "`{$key}` = :{$key}";
        }
        $setClause = implode(', ', $setParts);

        $sql  = "UPDATE `{$this->table}` SET {$setClause} WHERE `{$this->pk}` = :__pk";
        $stmt = $this->db->prepare($sql);

        foreach ($data as $key => $value) {
            $stmt->bindValue(":{$key}", $value);
        }
        $stmt->bindValue(':__pk', $id);

        $stmt->execute();
        return $stmt->rowCount();
    }

    /**
     * Xóa bản ghi theo primary key.
     *
     * @param int|string $id
     * @return int  Số dòng bị xóa
     */
    public function delete($id): int
    {
        $sql  = "DELETE FROM `{$this->table}` WHERE `{$this->pk}` = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }

    /**
     * Đếm tổng số bản ghi trong bảng.
     *
     * @return int
     */
    public function count(): int
    {
        $sql  = "SELECT COUNT(*) FROM `{$this->table}`";
        $stmt = $this->db->query($sql);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Lấy bản ghi theo trang (phân trang).
     *
     * @param int    $page     Trang hiện tại (bắt đầu từ 1)
     * @param int    $perPage  Số bản ghi mỗi trang
     * @param string $orderBy  Cột sắp xếp
     * @param string $direction 'ASC' | 'DESC'
     * @return array
     */
    public function paginate(int $page = 1, int $perPage = 10, string $orderBy = 'id', string $direction = 'ASC'): array
    {
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        $offset    = ($page - 1) * $perPage;

        $sql  = "SELECT * FROM `{$this->table}` ORDER BY `{$orderBy}` {$direction} LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Chạy câu SQL tùy ý và trả về tất cả kết quả.
     * Dùng khi cần truy vấn phức tạp hơn ở class con.
     *
     * @param string $sql
     * @param array  $params
     * @return array
     */
    protected function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Chạy câu SQL tùy ý và trả về 1 dòng duy nhất.
     *
     * @param string $sql
     * @param array  $params
     * @return array|false
     */
    protected function queryOne(string $sql, array $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    /**
     * Chạy câu SQL không trả về dữ liệu (INSERT / UPDATE / DELETE tùy chỉnh).
     *
     * @param string $sql
     * @param array  $params
     * @return int  Số dòng bị ảnh hưởng
     */
    protected function execute(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
}
