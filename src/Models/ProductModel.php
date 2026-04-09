<?php

namespace App\Models;

/**
 * ProductModel — Xử lý bảng products
 */
class ProductModel extends BaseModel
{
    protected $table = 'products';
    protected $pk    = 'id';

    /**
     * Lấy danh sách sản phẩm có phân trang, tìm kiếm, lọc theo category, status
     */
    public function getFilteredList(
        int    $page       = 1,
        int    $perPage    = 10,
        string $sort       = 'id',
        string $categoryId = '',
        string $status     = '',
        string $keyword    = ''
    ): array {
        $sortCol = in_array($sort, ['id', 'name', 'price', 'quantity']) ? $sort : 'id';

        $where  = [];
        $params = [];

        if ($keyword !== '') {
            $where[] = '(`p`.`name` LIKE :keyword OR `p`.`description` LIKE :keyword)';
            $params[':keyword'] = '%' . $keyword . '%';
        }

        if ($categoryId !== '') {
            $where[] = '`p`.`category_id` = :category_id';
            $params[':category_id'] = $categoryId;
        }

        if ($status !== '') {
            $where[] = '`p`.`status` = :status';
            $params[':status'] = $status;
        }

        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        // Đếm tổng
        $countSql = "SELECT COUNT(*) FROM `products` p {$whereClause}";
        $stmt = $this->db->prepare($countSql);
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();

        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;
        $offset = ($page - 1) * $perPage;

        // Query join với category để lấy tên cate
        $dataSql = "
            SELECT p.*, c.name as category_name
            FROM `products` p
            LEFT JOIN `categories` c ON p.category_id = c.id
            {$whereClause}
            ORDER BY p.`{$sortCol}` DESC
            LIMIT :limit OFFSET :offset
        ";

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
}
