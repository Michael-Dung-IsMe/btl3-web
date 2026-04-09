<?php
$val = fn(string $field, string $default = '') => htmlspecialchars($old[$field] ?? $product[$field] ?? $default);
?>

<div class="form-group row">
    <label class="col-sm-2 col-form-label">Tên sản phẩm <span class="text-danger">*</span></label>
    <div class="col-sm-10">
        <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" name="name" value="<?= $val('name') ?>">
        <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= $errors['name'] ?></div><?php endif; ?>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-2 col-form-label">Danh mục <span class="text-danger">*</span></label>
    <div class="col-sm-4">
        <select class="form-control <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" name="category_id">
            <option value="">-- Chọn danh mục --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $val('category_id') == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['category_id'])): ?><div class="invalid-feedback"><?= $errors['category_id'] ?></div><?php endif; ?>
    </div>

    <label class="col-sm-2 col-form-label">Trạng thái <span class="text-danger">*</span></label>
    <div class="col-sm-4">
        <select class="form-control <?= isset($errors['status']) ? 'is-invalid' : '' ?>" name="status">
            <option value="active" <?= $val('status', 'active') == 'active' ? 'selected' : '' ?>>Hiển thị</option>
            <option value="inactive" <?= $val('status') == 'inactive' ? 'selected' : '' ?>>Ẩn</option>
        </select>
        <?php if (isset($errors['status'])): ?><div class="invalid-feedback"><?= $errors['status'] ?></div><?php endif; ?>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-2 col-form-label">Giá (USD) <span class="text-danger">*</span></label>
    <div class="col-sm-4">
        <input type="number" step="0.01" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" name="price" value="<?= $val('price', '0.00') ?>">
        <?php if (isset($errors['price'])): ?><div class="invalid-feedback"><?= $errors['price'] ?></div><?php endif; ?>
    </div>

    <label class="col-sm-2 col-form-label">Tồn kho <span class="text-danger">*</span></label>
    <div class="col-sm-4">
        <input type="number" class="form-control <?= isset($errors['quantity']) ? 'is-invalid' : '' ?>" name="quantity" value="<?= $val('quantity', '0') ?>">
        <?php if (isset($errors['quantity'])): ?><div class="invalid-feedback"><?= $errors['quantity'] ?></div><?php endif; ?>
    </div>
</div>

<div class="form-group row">
    <label class="col-sm-2 col-form-label">Mô tả</label>
    <div class="col-sm-10">
        <textarea class="form-control" name="description" rows="4"><?= $val('description') ?></textarea>
    </div>
</div>

<hr>
<div class="form-group row mb-0">
    <div class="col-sm-10 offset-sm-2">
        <button type="submit" class="btn <?= $isEdit ? 'btn-warning' : 'btn-primary' ?>">
            <i class="fas <?= $isEdit ? 'fa-edit' : 'fa-save' ?>"></i> Lựu thông tin
        </button>
        <a href="<?= url('/products') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
</div>
