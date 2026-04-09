<?php

namespace App\Models;

class OrderModel extends BaseModel
{
    protected $table = 'orders';
    protected $pk    = 'id';

    /**
     * Lấy danh sách phân trang + filter + search
     */
    public function getFilteredList(
        int    $page    = 1,
        int    $perPage = 10,
        string $status  = '',
        string $keyword = ''
    ): array {
        $where  = [];
        $params = [];

        if ($keyword !== '') {
            $where[] = '(`customer_name` LIKE :keyword OR `customer_email` LIKE :keyword OR `id` = :id_kw)';
            $params[':keyword'] = '%' . $keyword . '%';
            $params[':id_kw']   = (int) $keyword;
        }

        if ($status !== '') {
            $where[] = '`status` = :status';
            $params[':status'] = $status;
        }

        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        // Đếm tổng
        $countSql = "SELECT COUNT(*) FROM `{$this->table}` {$whereClause}";
        $stmt = $this->db->prepare($countSql);
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();

        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;
        $offset = ($page - 1) * $perPage;

        // Query
        $dataSql = "
            SELECT * FROM `{$this->table}`
            {$whereClause}
            ORDER BY `id` DESC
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

    /**
     * Lấy chi tiết order
     */
    public function getOrderDetails(int $orderId): array
    {
        $sql = "SELECT * FROM `order_details` WHERE `order_id` = :order_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll();
    }
}
