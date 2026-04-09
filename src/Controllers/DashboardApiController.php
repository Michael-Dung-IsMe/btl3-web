<?php

namespace App\Controllers;

use App\Models\DashboardModel;

class DashboardApiController extends BaseController
{
    private DashboardModel $dashboardModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->dashboardModel = new DashboardModel();
    }

    public function stats()
    {
        header('Content-Type: application/json');

        try {
            $year = date('Y');

            // 1. Dữ liệu cho Area Chart
            $revenueRows = $this->dashboardModel->getMonthlyRevenue($year);
            $monthlyRevenue = array_fill(1, 12, 0);
            foreach ($revenueRows as $row) {
                $monthlyRevenue[(int)$row['month']] = (float)$row['revenue'];
            }

            // 2. Dữ liệu cho Pie Chart
            $statusRows = $this->dashboardModel->getOrderStatusCounts();
            $statusMap = [
                'pending' => 0, 'processing' => 0, 'shipped' => 0, 'delivered' => 0, 'cancelled' => 0
            ];
            foreach ($statusRows as $row) {
                $statusMap[$row['status']] = (int)$row['count'];
            }

            // 3. Số liệu tổng quan (Cards)
            $totalUsers = $this->dashboardModel->getTotalUsers();
            $monthlyTotal = $this->dashboardModel->getMonthlyTotalRevenue();
            $pendingOrders = $this->dashboardModel->getPendingOrdersCount();
            $totalOrders = $this->dashboardModel->getTotalOrdersCount();
            
            $completionRate = $totalOrders > 0 ? round((($statusMap['delivered'] ?? 0) / $totalOrders) * 100) : 0;

            echo json_encode([
                'success' => true,
                'data' => [
                    'cards' => [
                        'totalUsers'     => $totalUsers,
                        'monthlyRevenue' => $monthlyTotal,
                        'completionRate' => $completionRate,
                        'pendingOrders'  => $pendingOrders
                    ],
                    'areaChart' => [
                        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        'data'   => array_values($monthlyRevenue)
                    ],
                    'pieChart' => [
                        'labels' => ['Chờ xử lý', 'Đang xử lý', 'Đang giao', 'Đã giao', 'Đã hủy'],
                        'data'   => [
                            $statusMap['pending'], 
                            $statusMap['processing'], 
                            $statusMap['shipped'], 
                            $statusMap['delivered'], 
                            $statusMap['cancelled']
                        ]
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
