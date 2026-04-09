<?php
/**
 * View: Trang Đăng Nhập
 * Layout: views/layouts/auth.php
 */
?>

<div class="row justify-content-center">

    <div class="col-xl-10 col-lg-12 col-md-9">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">

                <div class="row">

                    <!-- Cột ảnh minh hoạ — chỉ hiện trên lg+ -->
                    <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>

                    <!-- Cột Form — full-width trên mobile, half trên lg+ -->
                    <div class="col-lg-6 col-12">
                        <div class="p-5">

                            <!-- Logo / Tiêu đề -->
                            <div class="text-center">
                                <div class="mb-3">
                                    <i class="fas fa-laugh-wink fa-3x text-primary"></i>
                                </div>
                                <h1 class="h4 text-gray-900 mb-1"><?= APP_NAME ?></h1>
                                <p class="text-muted mb-4">Đăng nhập để tiếp tục</p>
                            </div>

                            <!-- Thông báo thành công (vd: đăng xuất) -->
                            <?php if (!empty($success)): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <?= htmlspecialchars($success) ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php endif; ?>

                            <!-- Thông báo lỗi -->
                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    <?= htmlspecialchars($error) ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php endif; ?>

                            <!-- Form -->
                            <form id="loginForm" class="user" method="POST"
                                  action="<?= url('/login') ?>">

                                <!-- Email -->
                                <div class="form-group">
                                    <label for="loginEmail" class="sr-only">Email</label>
                                    <input
                                        type="email"
                                        id="loginEmail"
                                        name="email"
                                        class="form-control form-control-user <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                                        value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                                        placeholder="Địa chỉ Email..."
                                        required
                                        autofocus>
                                    <?php if (!empty($errors['email'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- Mật khẩu -->
                                <div class="form-group">
                                    <label for="loginPassword" class="sr-only">Mật khẩu</label>
                                    <div class="input-group">
                                        <input
                                            type="password"
                                            id="loginPassword"
                                            name="password"
                                            class="form-control form-control-user <?= !empty($errors['password']) ? 'is-invalid' : '' ?>"
                                            placeholder="Mật khẩu..."
                                            required>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary px-3"
                                                    type="button"
                                                    id="togglePassword"
                                                    title="Hiện / Ẩn mật khẩu">
                                                <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                            </button>
                                        </div>
                                        <?php if (!empty($errors['password'])): ?>
                                            <div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Ghi nhớ đăng nhập -->
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox small">
                                        <input type="checkbox" class="custom-control-input" id="rememberMe" name="remember">
                                        <label class="custom-control-label" for="rememberMe">Ghi nhớ đăng nhập</label>
                                    </div>
                                </div>

                                <!-- Submit -->
                                <button type="submit" id="loginSubmitBtn" class="btn btn-primary btn-user btn-block">
                                    <i class="fas fa-sign-in-alt mr-2"></i> Đăng nhập
                                </button>

                            </form>

                            <hr>

                            <div class="text-center">
                                <small class="text-muted">
                                    <i class="fas fa-lock mr-1"></i>
                                    Chỉ quản trị viên được phép truy cập
                                </small>
                            </div>

                        </div><!-- /.p-5 -->
                    </div><!-- /.col -->

                </div><!-- /.row -->

            </div><!-- /.card-body -->
        </div><!-- /.card -->

    </div><!-- /.col -->

</div><!-- /.row -->

<script>
    // Toggle hiện / ẩn mật khẩu
    document.getElementById('togglePassword').addEventListener('click', function () {
        var input  = document.getElementById('loginPassword');
        var icon   = document.getElementById('togglePasswordIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
</script>

