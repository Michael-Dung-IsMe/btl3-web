<?php
function buildUrl(array $overrides = []): string
{
    $params = [
        'q'      => $GLOBALS['keyword'] ?? '',
        'page'   => $GLOBALS['page']    ?? 1,
    ];
    foreach ($overrides as $k => $v) { $params[$k] = $v; }
    return url('/categories', $params);
}
?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Danh sách Danh mục</h6>
        <a href="<?= url('/categories/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Thêm mới
        </a>
    </div>

    <div class="card-body">
        <!-- Search -->
        <form method="GET" action="<?= url('/categories') ?>" class="mb-3 d-inline-block">
            <div class="input-group input-group-sm" style="width: 300px;">
                <input type="text" name="q" class="form-control" placeholder="Tìm danh mục..." value="<?= htmlspecialchars($keyword) ?>">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                    <?php if ($keyword !== ''): ?>
                        <a href="<?= url('/categories') ?>" class="btn btn-secondary"><i class="fas fa-times"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th width="50">ID</th>
                        <th>Tên danh mục</th>
                        <th>Slug</th>
                        <th width="120" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $c): ?>
                            <tr>
                                <td><?= $c['id'] ?></td>
                                <td><?= htmlspecialchars($c['name']) ?></td>
                                <td><?= htmlspecialchars($c['slug']) ?></td>
                                <td class="text-center">
                                    <a href="<?= url('/categories/' . $c['id'] . '/edit') ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                    <a href="<?= url('/categories/' . $c['id'] . '/delete') ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">Không có danh mục nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php
            $paginationBaseUrl = '/categories';
            $paginationParams  = ['q' => $keyword];
            $itemCount = count($categories);
            $itemLabel = 'danh mục';
            require VIEW_DIR . '/partials/pagination.php';
        ?>
    </div>
</div>
