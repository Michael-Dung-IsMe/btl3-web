<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Chi tiết Đơn hàng #<?= $order['id'] ?></h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Đơn giá</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-right">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($details)): ?>
                                <?php foreach ($details as $d): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($d['product_name']) ?></td>
                                        <td class="text-center">$<?= number_format($d['price'], 2) ?></td>
                                        <td class="text-center"><?= $d['quantity'] ?></td>
                                        <td class="text-right">$<?= number_format($d['price'] * $d['quantity'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td colspan="3" class="text-right font-weight-bold">Tổng cộng:</td>
                                    <td class="text-right font-weight-bold text-success h5">$<?= number_format($order['total_amount'], 2) ?></td>
                                </tr>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center">Chi tiết đơn hàng trống.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Thông tin Khách hàng -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin Khách hàng</h6>
            </div>
            <div class="card-body">
                <p><strong>Họ tên:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($order['customer_email']) ?></p>
                <p><strong>Điện thoại:</strong> <?= htmlspecialchars($order['customer_phone'] ?? 'N/A') ?></p>
                <hr>
                <p><strong>Địa chỉ giao hàng:</strong><br><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
                <p class="mb-0"><small class="text-muted">Ngày đặt: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></small></p>
            </div>
        </div>

        <!-- Trạng thái Đơn hàng -->
        <div class="card shadow mb-4 border-left-info">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Cập nhật Trạng thái</h6>
            </div>
            <div class="card-body">
                <form action="<?= url('/orders/' . $order['id'] . '/status') ?>" method="POST">
                    <div class="form-group">
                        <select name="status" class="form-control">
                            <option value="pending"    <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Chờ xử lý (Pending)</option>
                            <option value="processing" <?= $order['status'] == 'processing' ? 'selected' : '' ?>>Đang xử lý (Processing)</option>
                            <option value="shipped"    <?= $order['status'] == 'shipped' ? 'selected' : '' ?>>Đang giao (Shipped)</option>
                            <option value="delivered"  <?= $order['status'] == 'delivered' ? 'selected' : '' ?>>Đã giao (Delivered)</option>
                            <option value="cancelled"  <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Đã hủy (Cancelled)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-info btn-block"><i class="fas fa-save"></i> Cập nhật</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="mb-4">
    <a href="<?= url('/orders') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại Danh sách</a>
</div>
