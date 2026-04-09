<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Kernel\Validator;

class OrderController extends BaseController
{
    private OrderModel $orderModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->orderModel = new OrderModel();
    }

    public function index()
    {
        $page    = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage = 10;
        
        $status  = $_GET['status'] ?? '';
        $keyword = mb_substr(strip_tags(trim($_GET['q'] ?? '')), 0, 100);

        $result = $this->orderModel->getFilteredList($page, $perPage, $status, $keyword);

        $this->render('orders/index', [
            'title'      => 'Quản lý Đơn hàng',
            'orders'     => $result['data'],
            'total'      => $result['total'],
            'totalPages' => $result['totalPages'],
            'page'       => $result['page'],
            'perPage'    => $result['perPage'],
            'status'     => $status,
            'keyword'    => $keyword,
        ]);
    }

    public function show()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $order = $this->orderModel->find($id);

        if (!$order) {
            $this->flash('error', 'Không tìm thấy đơn hàng.');
            $this->redirect('orders');
            return;
        }

        $details = $this->orderModel->getOrderDetails($id);

        $this->render('orders/show', [
            'title'   => 'Chi tiết Đơn hàng #' . $id,
            'order'   => $order,
            'details' => $details,
        ]);
    }

    public function updateStatus()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $order = $this->orderModel->find($id);

        if (!$order) {
            $this->flash('error', 'Không tìm thấy đơn hàng.');
            $this->redirect('orders');
            return;
        }

        $validator = new Validator($_POST, [
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);

        if ($validator->fails()) {
            $this->flash('error', 'Trạng thái không hợp lệ.');
        } else {
            $data = $validator->validated();
            $this->orderModel->update($id, ['status' => $data['status']]);
            $this->flash('success', 'Cập nhật trạng thái thành công!');
        }

        $this->redirect('orders/' . $id);
    }
}
