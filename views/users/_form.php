<?php
/**
 * _form.php — Form dùng chung cho Create và Edit
 *
 * Biến nhận từ controller:
 *   $isEdit  (bool)   — true: đang chỉnh sửa, false: đang tạo mới
 *   $user    (array)  — dữ liệu user hiện tại (chỉ dùng khi $isEdit = true)
 *   $errors  (array)  — danh sách lỗi validation ['field' => 'message']
 *   $old     (array)  — giá trị cũ để giữ lại khi có lỗi
 *
 * Ưu tiên hiển thị: $old (khi validation fail) > $user (dữ liệu DB) > '' (mặc định)
 */

// Helper: lấy giá trị ưu tiên old > user > default
$val = fn(string $field, string $default = '') =>
    htmlspecialchars($old[$field] ?? $user[$field] ?? $default);
?>

<!-- Họ và tên -->
<div class="form-group row">
    <label for="name" class="col-sm-2 col-form-label">
        Họ và tên <span class="text-danger">*</span>
    </label>
    <div class="col-sm-10">
        <input type="text"
               class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
               id="name" name="name"
               placeholder="Nhập họ và tên"
               value="<?= $val('name') ?>">
        <?php if (isset($errors['name'])): ?>
            <div class="invalid-feedback"><?= $errors['name'] ?></div>
        <?php endif; ?>
    </div>
</div>

<!-- Email -->
<div class="form-group row">
    <label for="email" class="col-sm-2 col-form-label">
        Email <span class="text-danger">*</span>
    </label>
    <div class="col-sm-10">
        <input type="email"
               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
               id="email" name="email"
               placeholder="Nhập địa chỉ email"
               value="<?= $val('email') ?>">
        <?php if (isset($errors['email'])): ?>
            <div class="invalid-feedback"><?= $errors['email'] ?></div>
        <?php endif; ?>
    </div>
</div>

<!-- Mật khẩu -->
<div class="form-group row">
    <label for="password" class="col-sm-2 col-form-label">
        <?= $isEdit ? 'Mật khẩu mới' : 'Mật khẩu' ?>
        <?php if (!$isEdit): ?><span class="text-danger">*</span><?php endif; ?>
    </label>
    <div class="col-sm-10">
        <input type="password"
               class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
               id="password" name="password"
               placeholder="<?= $isEdit ? 'Bỏ trống nếu không muốn đổi mật khẩu' : 'Tối thiểu 8 ký tự' ?>">
        <?php if ($isEdit): ?>
            <small class="form-text text-muted">Chỉ nhập nếu muốn đổi mật khẩu mới.</small>
        <?php endif; ?>
        <?php if (isset($errors['password'])): ?>
            <div class="invalid-feedback"><?= $errors['password'] ?></div>
        <?php endif; ?>
    </div>
</div>

<!-- Vai trò & Trạng thái -->
<div class="form-group row">
    <label for="role" class="col-sm-2 col-form-label">Vai trò</label>
    <div class="col-sm-4">
        <select class="form-control" id="role" name="role">
            <?php
                $roles       = ['user' => 'User', 'moderator' => 'Moderator', 'admin' => 'Admin'];
                $currentRole = $old['role'] ?? $user['role'] ?? 'user';
            ?>
            <?php foreach ($roles as $value => $label): ?>
                <option value="<?= $value ?>" <?= $currentRole === $value ? 'selected' : '' ?>>
                    <?= $label ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <label for="status" class="col-sm-2 col-form-label">Trạng thái</label>
    <div class="col-sm-4">
        <select class="form-control" id="status" name="status">
            <?php
                $statuses      = ['active' => 'Active', 'inactive' => 'Inactive', 'banned' => 'Banned'];
                $currentStatus = $old['status'] ?? $user['status'] ?? 'active';
            ?>
            <?php foreach ($statuses as $value => $label): ?>
                <option value="<?= $value ?>" <?= $currentStatus === $value ? 'selected' : '' ?>>
                    <?= $label ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<hr>

<!-- Nút hành động -->
<div class="form-group row mb-0">
    <div class="col-sm-10 offset-sm-2">
        <button type="submit" class="btn <?= $isEdit ? 'btn-warning' : 'btn-primary' ?>">
            <i class="fas <?= $isEdit ? 'fa-edit' : 'fa-save' ?>"></i>
            <?= $isEdit ? 'Cập nhật thông tin' : 'Lưu thông tin' ?>
        </button>
        <a href="<?= url('/users') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>
