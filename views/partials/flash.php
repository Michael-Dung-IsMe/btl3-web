<?php
/**
 * flash.php — Hiển thị Flash Messages từ Session.
 *
 * Sử dụng session keys:
 *   $_SESSION['flash_success'] → Alert xanh (thành công)
 *   $_SESSION['flash_error']   → Alert đỏ (lỗi)
 *   $_SESSION['flash_warning'] → Alert vàng (cảnh báo)
 *   $_SESSION['flash_info']    → Alert xanh dương (thông tin)
 *
 * Partial này sẽ tự động đọc → hiển thị → xóa khỏi session.
 * Include trong admin layout, TRƯỚC nội dung động.
 */

$flashTypes = [
    'flash_success' => ['class' => 'success', 'icon' => 'fa-check-circle'],
    'flash_error'   => ['class' => 'danger',  'icon' => 'fa-exclamation-circle'],
    'flash_warning' => ['class' => 'warning', 'icon' => 'fa-exclamation-triangle'],
    'flash_info'    => ['class' => 'info',    'icon' => 'fa-info-circle'],
];

foreach ($flashTypes as $sessionKey => $config):
    if (!empty($_SESSION[$sessionKey])):
        $message = $_SESSION[$sessionKey];
        unset($_SESSION[$sessionKey]);
?>
    <div class="alert alert-<?= $config['class'] ?> alert-dismissible fade show shadow-sm"
         role="alert" id="flash-<?= $config['class'] ?>">
        <i class="fas <?= $config['icon'] ?> mr-2"></i>
        <?= htmlspecialchars($message) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php
    endif;
endforeach;
?>

<script>
// Tự động ẩn flash message sau 5 giây
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[id^="flash-"]').forEach(function(alert) {
        setTimeout(function() {
            $(alert).fadeOut(400, function() { $(this).remove(); });
        }, 5000);
    });
});
</script>
