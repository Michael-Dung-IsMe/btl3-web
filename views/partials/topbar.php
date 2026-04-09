<?php
// Lấy thông tin user hiện tại từ session (session đã start ở controller)
$_topbarUser = $_SESSION['user'] ?? ['name' => 'Admin', 'role' => ''];
?>
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">
        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                    <?= htmlspecialchars($_topbarUser['name']) ?>
                </span>
                <img class="img-profile rounded-circle"
                     src="<?= ASSET_URL ?>img/undraw_profile.svg"
                     alt="Avatar">
            </a>

            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                 aria-labelledby="userDropdown">

                <!-- Thông tin tài khoản -->
                <div class="dropdown-header py-2">
                    <strong><?= htmlspecialchars($_topbarUser['name']) ?></strong>
                    <div class="small text-muted"><?= htmlspecialchars($_topbarUser['role'] ?? '') ?></div>
                </div>

                <div class="dropdown-divider"></div>

                <!-- Đăng xuất — mở modal xác nhận -->
                <a class="dropdown-item text-danger" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i>
                    Đăng xuất
                </a>
            </div>
        </li>

    </ul>

</nav>

<!-- ─── Modal Xác Nhận Đăng Xuất ─── -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog"
     aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0">

            <div class="modal-header bg-gradient-primary text-white border-0">
                <h5 class="modal-title" id="logoutModalLabel">
                    <i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất
                </h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Đóng">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body text-center py-4">
                <p class="mb-0">Bạn có chắc muốn đăng xuất?</p>
            </div>

            <div class="modal-footer border-0 justify-content-center">
                <button class="btn btn-secondary btn-sm px-4" type="button" data-dismiss="modal">
                    Huỷ
                </button>
                <a class="btn btn-danger btn-sm px-4"
                   href="<?= url('/logout') ?>">
                    <i class="fas fa-sign-out-alt mr-1"></i> Đăng xuất
                </a>
            </div>

        </div>
    </div>
</div>
<!-- ─── End Modal ─── -->

