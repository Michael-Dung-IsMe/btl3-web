<?php
function buildProductUrl(array $overrides = []): string
{
    $params = [
        'sort'        => $GLOBALS['sort']       ?? 'id',
        'category_id' => $GLOBALS['categoryId'] ?? '',
        'status'      => $GLOBALS['status']     ?? '',
        'q'           => $GLOBALS['keyword']    ?? '',
        'page'        => $GLOBALS['page']       ?? 1,
    ];
    foreach ($overrides as $k => $v) { $params[$k] = $v; }
    return url('/products', $params);
}
?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Danh sách Sản phẩm <span class="text-muted">(<?= $total ?> SP)</span></h6>
        <a href="<?= url('/products/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Thêm mới
        </a>
    </div>

    <div class="card-body">
        <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between">
            <form method="GET" action="<?= url('/products') ?>" class="mb-2">
                <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
                <input type="hidden" name="category_id" value="<?= htmlspecialchars($categoryId) ?>">
                <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
                <div class="input-group input-group-sm">
                    <input type="text" name="q" class="form-control" placeholder="Tìm sản phẩm..." value="<?= htmlspecialchars($keyword) ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </form>

            <div class="d-flex" style="gap: 8px;">
                <select class="form-control form-control-sm" onchange="window.location.href=this.value">
                    <option value="<?= buildProductUrl(['category_id' => '']) ?>">Tất cả Danh mục</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= buildProductUrl(['category_id' => $c['id']]) ?>" <?= $categoryId == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select class="form-control form-control-sm" onchange="window.location.href=this.value">
                    <option value="<?= buildProductUrl(['status' => '']) ?>">Trạng thái</option>
                    <option value="<?= buildProductUrl(['status' => 'active']) ?>" <?= $status == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="<?= buildProductUrl(['status' => 'inactive']) ?>" <?= $status == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
                
                <?php if ($categoryId || $status || $keyword): ?>
                    <a href="<?= url('/products') ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-times"></i> Xóa lọc</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th width="50"><a href="<?= buildProductUrl(['sort' => 'id']) ?>">ID</a></th>
                        <th><a href="<?= buildProductUrl(['sort' => 'name']) ?>">Tên sản phẩm</a></th>
                        <th>Danh mục</th>
                        <th><a href="<?= buildProductUrl(['sort' => 'price']) ?>">Giá</a></th>
                        <th>SL</th>
                        <th>Trạng thái</th>
                        <th width="120" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><?= htmlspecialchars($p['name']) ?></td>
                                <td><?= htmlspecialchars($p['category_name'] ?? 'N/A') ?></td>
                                <td>$<?= number_format($p['price'], 2) ?></td>
                                <td><?= $p['quantity'] ?></td>
                                <td><span class="badge badge-<?= $p['status'] == 'active' ? 'success' : 'secondary' ?>"><?= $p['status'] ?></span></td>
                                <td class="text-center">
                                    <a href="<?= url('/products/' . $p['id'] . '/edit') ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                    <a href="<?= url('/products/' . $p['id'] . '/delete') ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">Không có sản phẩm nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php
            $paginationBaseUrl = '/products';
            $paginationParams  = ['q' => $keyword, 'category_id' => $categoryId, 'status' => $status, 'sort' => $sort];
            $itemCount = count($products);
            $itemLabel = 'sản phẩm';
            require VIEW_DIR . '/partials/pagination.php';
        ?>
    </div>
</div>
