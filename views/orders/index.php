<?php
function buildOrderUrl(array $overrides = []): string
{
    $params = [
        'status' => $GLOBALS['status']  ?? '',
        'q'      => $GLOBALS['keyword'] ?? '',
        'page'   => $GLOBALS['page']    ?? 1,
    ];
    foreach ($overrides as $k => $v) { $params[$k] = $v; }
    return url('/orders', $params);
}
?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Danh sách Đơn hàng <span class="text-muted">(<?= $total ?> Đơn)</span></h6>
    </div>

    <div class="card-body">
        <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between">
            <form method="GET" action="<?= url('/orders') ?>" class="mb-2">
                <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
                <div class="input-group input-group-sm">
                    <input type="text" name="q" class="form-control" placeholder="Mã KH / Tên KH / Email" value="<?= htmlspecialchars($keyword) ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </form>

            <div class="d-flex" style="gap: 8px;">
                <select class="form-control form-control-sm" onchange="window.location.href=this.value">
                    <option value="<?= buildOrderUrl(['status' => '']) ?>">Tất cả trạng thái</option>
                    <option value="<?= buildOrderUrl(['status' => 'pending']) ?>" <?= $status == 'pending' ? 'selected' : '' ?>>Chờ xử lý (Pending)</option>
                    <option value="<?= buildOrderUrl(['status' => 'processing']) ?>" <?= $status == 'processing' ? 'selected' : '' ?>>Đang xử lý (Processing)</option>
                    <option value="<?= buildOrderUrl(['status' => 'shipped']) ?>" <?= $status == 'shipped' ? 'selected' : '' ?>>Đang giao (Shipped)</option>
                    <option value="<?= buildOrderUrl(['status' => 'delivered']) ?>" <?= $status == 'delivered' ? 'selected' : '' ?>>Đã giao (Delivered)</option>
                    <option value="<?= buildOrderUrl(['status' => 'cancelled']) ?>" <?= $status == 'cancelled' ? 'selected' : '' ?>>Đã hủy (Cancelled)</option>
                </select>
                
                <?php if ($status || $keyword): ?>
                    <a href="<?= url('/orders') ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-times"></i> Xóa lọc</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th width="80">Mã ĐH</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th width="120" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orders)): ?>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td>#<?= $o['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($o['customer_name']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($o['customer_email']) ?></small>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                                <td class="font-weight-bold text-success">$<?= number_format($o['total_amount'], 2) ?></td>
                                <td>
                                    <?php
                                        $badgeColor = match($o['status']) {
                                            'pending'    => 'warning',
                                            'processing' => 'info',
                                            'shipped'    => 'primary',
                                            'delivered'  => 'success',
                                            'cancelled'  => 'danger',
                                            default      => 'secondary'
                                        };
                                    ?>
                                    <span class="badge badge-<?= $badgeColor ?>"><?= ucfirst($o['status']) ?></span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= url('/orders/' . $o['id']) ?>" class="btn btn-info btn-sm" title="Xem chi tiết"><i class="fas fa-eye"></i> Xem</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center">Không có đơn hàng nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php
            $paginationBaseUrl = '/orders';
            $paginationParams  = ['q' => $keyword, 'status' => $status];
            $itemCount = count($orders);
            $itemLabel = 'đơn hàng';
            require VIEW_DIR . '/partials/pagination.php';
        ?>
    </div>
</div>
