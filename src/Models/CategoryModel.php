<?php

namespace App\Models;

/**
 * CategoryModel — Xử lý bảng categories
 */
class CategoryModel extends BaseModel
{
    protected $table = 'categories';
    protected $pk    = 'id';

    /**
     * Lấy toàn bộ danh mục để hiển thị trong select dropdown
     */
    public function getAllCategories(): array
    {
        $sql = "SELECT id, name FROM {$this->table} ORDER BY name ASC";
        return $this->query($sql);
    }

    /**
     * Lấy danh sách có phân trang và tìm kiếm (nếu cần)
     */
    public function getPaginatedList(int $page = 1, int $perPage = 10, string $keyword = ''): array
    {
        $where = '';
        $params = [];
        if ($keyword !== '') {
            $where = "WHERE `name` LIKE :keyword";
            $params[':keyword'] = '%' . $keyword . '%';
        }

        $countSql = "SELECT COUNT(*) FROM {$this->table} {$where}";
        $stmt = $this->db->prepare($countSql);
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();

        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;
        $offset = ($page - 1) * $perPage;

        $dataSql = "SELECT * FROM {$this->table} {$where} ORDER BY id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($dataSql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'       => $stmt->fetchAll(),
            'total'      => $total,
            'totalPages' => $totalPages,
            'page'       => $page,
            'perPage'    => $perPage,
        ];
    }
}
