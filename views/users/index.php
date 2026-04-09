<?php
/**
 * Helper: tạo URL giữ nguyên toàn bộ params hiện tại, chỉ thay thế key cần đổi.
 * Luôn reset về page=1 khi sort/filter/search thay đổi.
 */
function buildUrl(array $overrides = []): string
{
    $params = [
        'sort'   => $GLOBALS['sort']         ?? 'id',
        'role'   => $GLOBALS['roleFilter']   ?? '',
        'status' => $GLOBALS['statusFilter'] ?? '',
        'q'      => $GLOBALS['keyword']      ?? '',
        'page'   => $GLOBALS['page']         ?? 1,
    ];

    foreach ($overrides as $k => $v) {
        $params[$k] = $v;
    }

    return url('/users', $params);
}

/**
 * Helper: nổi bật từ khóa tìm kiếm trong chuỗi văn bản.
 * An toàn XSS: htmlspecialchars trước, bọc mark sau.
 */
function highlight(string $text, string $keyword): string
{
    $safe = htmlspecialchars($text);
    if ($keyword === '') {
        return $safe;
    }
    $escaped = preg_quote(htmlspecialchars($keyword), '/');
    return preg_replace(
        '/(' . $escaped . ')/i',
        '<mark class="search-highlight">$1</mark>',
        $safe
    );
}
?>

<div class="card shadow mb-4">
    <!-- Card Header -->
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            Danh sách Tài khoản
            <span class="text-muted font-weight-normal ml-1">(<?= $total ?> người dùng)</span>
        </h6>
        <a href="<?= url('/users/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Thêm mới
        </a>
    </div>

    <div class="card-body">

        <!-- ===== TOOLBAR: Search + Sort + Filter ===== -->
        <div class="mb-3">

            <!-- Hàng 1: Ô tìm kiếm -->
            <form id="searchForm" method="GET" action="<?= url('/users') ?>" class="mb-2">
                <!-- Giữ nguyên sort/filter khi submit search -->
                <input type="hidden" name="sort"   value="<?= htmlspecialchars($sort) ?>">
                <input type="hidden" name="role"   value="<?= htmlspecialchars($roleFilter) ?>">
                <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
                <input type="hidden" name="page"   value="1">

                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-right-0">
                            <i class="fas fa-search text-gray-400"></i>
                        </span>
                    </div>
                    <input type="text"
                           id="searchInput"
                           name="q"
                           class="form-control border-left-0"
                           placeholder="Tìm kiếm theo tên hoặc email..."
                           value="<?= htmlspecialchars($keyword) ?>"
                           autocomplete="off"
                           style="max-width: 400px;">

                    <?php if ($keyword !== ''): ?>
                        <div class="input-group-append">
                            <a href="<?= buildUrl(['q' => '', 'page' => 1]) ?>"
                               class="btn btn-outline-secondary" title="Xóa tìm kiếm">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">Tìm</button>
                        </div>
                    <?php endif; ?>
                </div>
            </form>

            <!-- Hàng 2: Sort + Filter -->
            <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 8px;">

                <!-- Sort buttons -->
                <div class="btn-group btn-group-sm" role="group" aria-label="Sắp xếp">
                    <a href="<?= buildUrl(['sort' => 'id',   'page' => 1]) ?>"
                       class="btn <?= $sort === 'id'   ? 'btn-primary' : 'btn-outline-primary' ?>">
                        <i class="fas fa-sort-numeric-down"></i> ID
                    </a>
                    <a href="<?= buildUrl(['sort' => 'name', 'page' => 1]) ?>"
                       class="btn <?= $sort === 'name' ? 'btn-primary' : 'btn-outline-primary' ?>">
                        <i class="fas fa-sort-alpha-down"></i> Tên (A→Z)
                    </a>
                </div>

                <!-- Filter dropdowns -->
                <div class="d-flex align-items-center" style="gap: 8px;">

                    <!-- Filter: Vai trò -->
                    <select id="filterRole" class="form-control form-control-sm"
                            onchange="applyFilter()" style="width: auto; min-width: 130px;">
                        <option value="">Tất cả vai trò</option>
                        <?php foreach (['admin' => 'Admin', 'moderator' => 'Moderator', 'user' => 'User'] as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $roleFilter === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <!-- Filter: Trạng thái -->
                    <select id="filterStatus" class="form-control form-control-sm"
                            onchange="applyFilter()" style="width: auto; min-width: 140px;">
                        <option value="">Tất cả trạng thái</option>
                        <?php foreach (['active' => 'Active', 'inactive' => 'Inactive', 'banned' => 'Banned'] as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $statusFilter === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <!-- Nút reset filter (chỉ hiện khi đang filter) -->
                    <?php if ($roleFilter !== '' || $statusFilter !== ''): ?>
                        <a href="<?= buildUrl(['role' => '', 'status' => '', 'page' => 1]) ?>"
                           class="btn btn-sm btn-outline-secondary" title="Xóa bộ lọc">
                            <i class="fas fa-filter"></i> Xóa lọc
                        </a>
                    <?php endif; ?>

                </div>
            </div>

        </div>

        <!-- Thông báo khi đang tìm kiếm -->
        <?php if ($keyword !== ''): ?>
            <div class="alert alert-info py-2 mb-3 d-flex align-items-center justify-content-between">
                <span>
                    <i class="fas fa-search mr-2"></i>
                    Kết quả tìm kiếm cho <strong>"<?= htmlspecialchars($keyword) ?>"</strong>
                    — tìm thấy <strong><?= $total ?></strong> người dùng
                </span>
                <a href="<?= buildUrl(['q' => '', 'page' => 1]) ?>"
                   class="btn btn-sm btn-outline-secondary ml-3">
                    <i class="fas fa-times mr-1"></i>Xóa tìm kiếm
                </a>
            </div>
        <?php endif; ?>

        <!-- ===== TABLE ===== -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="50">ID</th>
                        <th>Họ và tên</th>
                        <th>Email</th>
                        <th width="110">Vai trò</th>
                        <th width="110">Trạng thái</th>
                        <th width="120" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= htmlspecialchars($u['id']) ?></td>

                                <!-- Nổi bật từ khóa tìm kiếm trong tên và email -->
                                <td><?= highlight($u['name'],  $keyword) ?></td>
                                <td><?= highlight($u['email'], $keyword) ?></td>

                                <td>
                                    <?php $roleBadge = match($u['role']) {
                                        'admin'     => 'danger',
                                        'moderator' => 'warning',
                                        default     => 'info',
                                    }; ?>
                                    <span class="badge badge-<?= $roleBadge ?>">
                                        <?= htmlspecialchars($u['role']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?php $statusBadge = match($u['status']) {
                                        'active'   => 'success',
                                        'inactive' => 'secondary',
                                        'banned'   => 'dark',
                                        default    => 'light',
                                    }; ?>
                                    <span class="badge badge-<?= $statusBadge ?>">
                                        <?= htmlspecialchars($u['status']) ?>
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a href="<?= url('/users/' . $u['id'] . '/edit') ?>"
                                       class="btn btn-warning btn-sm" title="Sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= url('/users/' . $u['id'] . '/delete') ?>"
                                       class="btn btn-danger btn-sm" title="Xóa"
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fas fa-search fa-2x mb-2 d-block text-gray-300"></i>
                                <?php if ($keyword !== ''): ?>
                                    Không tìm thấy người dùng nào khớp với
                                    <strong>"<?= htmlspecialchars($keyword) ?>"</strong>.
                                    <br>
                                    <a href="<?= url('/users') ?>" class="btn btn-sm btn-outline-primary mt-2">
                                        <i class="fas fa-list mr-1"></i> Xem tất cả
                                    </a>
                                <?php else: ?>
                                    Không có người dùng nào.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- ===== PHÂN TRANG (Partial tái sử dụng) ===== -->
        <?php
            $paginationBaseUrl = '/users';
            $paginationParams  = [
                'sort'   => $sort,
                'role'   => $roleFilter,
                'status' => $statusFilter,
                'q'      => $keyword,
            ];
            $itemCount = count($users);
            $itemLabel = 'người dùng';
            require VIEW_DIR . '/partials/pagination.php';
        ?>

    </div>
</div>

<!-- CSS: highlight từ khóa tìm kiếm -->
<style>
mark.search-highlight {
    background-color: #fff3cd;
    color: inherit;
    padding: 0 2px;
    border-radius: 2px;
    font-weight: 600;
}
</style>

<!-- JS: áp dụng filter bằng cách điều hướng URL -->
<script>
function applyFilter() {
    const role    = document.getElementById('filterRole').value;
    const status  = document.getElementById('filterStatus').value;
    const sort    = '<?= htmlspecialchars($sort, ENT_QUOTES) ?>';
    const keyword = '<?= htmlspecialchars($keyword, ENT_QUOTES) ?>';

    const params = new URLSearchParams({ sort, page: 1 });
    if (keyword) params.set('q', keyword);
    if (role)    params.set('role', role);
    if (status)  params.set('status', status);

    window.location.href = '<?= url('/users') ?>?' + params.toString();
}

// Submit form tìm kiếm khi nhấn Enter
document.getElementById('searchInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('searchForm').submit();
    }
});
</script>
