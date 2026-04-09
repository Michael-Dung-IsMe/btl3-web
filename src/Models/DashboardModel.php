<?php

namespace App\Models;

class DashboardModel extends BaseModel
{
    // Cần khai báo table giả vì BaseModel bắt buộc có, dù Dashboard không gắn với 1 bảng cụ thể
    protected $table = 'orders'; 

    public function getMonthlyRevenue(string $year): array
    {
        $sql = "
            SELECT MONTH(created_at) as month, SUM(total_amount) as revenue
            FROM orders
            WHERE YEAR(created_at) = :year AND status IN ('delivered', 'shipped')
            GROUP BY MONTH(created_at)
            ORDER BY month ASC
        ";
        return $this->query($sql, [':year' => $year]);
    }

    public function getOrderStatusCounts(): array
    {
        $sql = "
            SELECT status, COUNT(*) as count
            FROM orders
            GROUP BY status
        ";
        return $this->query($sql);
    }

    public function getTotalUsers(): int
    {
        $sql = "SELECT COUNT(*) as c FROM users WHERE role = 'user'";
        $result = $this->query($sql);
        return (int) ($result[0]['c'] ?? 0);
    }

    public function getMonthlyTotalRevenue(): float
    {
        $sql = "
            SELECT SUM(total_amount) as s 
            FROM orders 
            WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) 
              AND YEAR(created_at) = YEAR(CURRENT_DATE())
              AND status IN ('delivered', 'shipped')
        ";
        $result = $this->query($sql);
        return (float) ($result[0]['s'] ?? 0);
    }

    public function getPendingOrdersCount(): int
    {
        $sql = "SELECT COUNT(*) as c FROM orders WHERE status = 'pending'";
        $result = $this->query($sql);
        return (int) ($result[0]['c'] ?? 0);
    }

    public function getTotalOrdersCount(): int
    {
        $sql = "SELECT COUNT(*) as c FROM orders";
        $result = $this->query($sql);
        return (int) ($result[0]['c'] ?? 0);
    }
}
