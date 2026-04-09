<?php
/**
 * pagination.php — Partial phân trang tái sử dụng.
 *
 * Biến nhận từ view cha:
 *   $page       (int)      — Trang hiện tại
 *   $totalPages (int)      — Tổng số trang
 *   $total      (int)      — Tổng số bản ghi
 *   $itemCount  (int)      — Số bản ghi trên trang hiện tại
 *   $baseUrl    (string)   — URL gốc cho phân trang (vd: '/users')
 *   $queryParams (array)   — Các query params cần giữ lại (sort, filter, ...)
 *   $itemLabel  (string)   — Tên đơn vị (mặc định: 'mục', có thể là 'người dùng', 'bài viết'...)
 *
 * Cách dùng trong view:
 *   <?php
 *       $paginationBaseUrl = '/users';
 *       $paginationParams  = ['sort' => $sort, 'role' => $roleFilter, 'status' => $statusFilter];
 *       $itemCount         = count($users);
 *       $itemLabel         = 'người dùng';
 *       require VIEW_DIR . '/partials/pagination.php';
 *   ?>
 */

// Đặt giá trị mặc định
$paginationBaseUrl = $paginationBaseUrl ?? '/';
$paginationParams  = $paginationParams  ?? [];
$itemCount         = $itemCount         ?? 0;
$itemLabel         = $itemLabel         ?? 'mục';

// Không hiển thị nếu chỉ có 1 trang
if ($totalPages <= 1) {
    return;
}

/**
 * Helper: Tạo URL phân trang (giữ nguyên các params khác, chỉ đổi page).
 */
$pageUrl = function (int $pageNum) use ($paginationBaseUrl, $paginationParams): string {
    $params = array_merge($paginationParams, ['page' => $pageNum]);
    return url($paginationBaseUrl, $params);
};
?>

<div class="d-flex justify-content-between align-items-center mt-3">
    <small class="text-muted">
        Trang <?= $page ?> / <?= $totalPages ?>
        &mdash; Hiển thị <?= $itemCount ?> / <?= $total ?> <?= $itemLabel ?>
    </small>
    <nav aria-label="Phân trang">
        <ul class="pagination pagination-sm mb-0">

            <!-- Nút Previous -->
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $pageUrl($page - 1) ?>" aria-label="Trang trước">&laquo;</a>
            </li>

            <?php
                // Hiển thị tối đa 5 trang xung quanh trang hiện tại
                $pStart = max(1, $page - 2);
                $pEnd   = min($totalPages, $page + 2);
            ?>

            <!-- Trang đầu + dấu ... -->
            <?php if ($pStart > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="<?= $pageUrl(1) ?>">1</a>
                </li>
                <?php if ($pStart > 2): ?>
                    <li class="page-item disabled"><span class="page-link">…</span></li>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Dãy trang chính -->
            <?php for ($i = $pStart; $i <= $pEnd; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $pageUrl($i) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <!-- Dấu ... + trang cuối -->
            <?php if ($pEnd < $totalPages): ?>
                <?php if ($pEnd < $totalPages - 1): ?>
                    <li class="page-item disabled"><span class="page-link">…</span></li>
                <?php endif; ?>
                <li class="page-item">
                    <a class="page-link" href="<?= $pageUrl($totalPages) ?>"><?= $totalPages ?></a>
                </li>
            <?php endif; ?>

            <!-- Nút Next -->
            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $pageUrl($page + 1) ?>" aria-label="Trang sau">&raquo;</a>
            </li>

        </ul>
    </nav>
</div>
