<?php
$val = fn(string $field, string $default = '') => htmlspecialchars($old[$field] ?? $category[$field] ?? $default);
?>

<div class="form-group row">
    <label for="name" class="col-sm-2 col-form-label">Tên danh mục <span class="text-danger">*</span></label>
    <div class="col-sm-10">
        <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= $val('name') ?>">
        <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= $errors['name'] ?></div><?php endif; ?>
    </div>
</div>

<div class="form-group row">
    <label for="slug" class="col-sm-2 col-form-label">Slug <span class="text-danger">*</span></label>
    <div class="col-sm-10">
        <input type="text" class="form-control <?= isset($errors['slug']) ? 'is-invalid' : '' ?>" id="slug" name="slug" value="<?= $val('slug') ?>">
        <?php if (isset($errors['slug'])): ?><div class="invalid-feedback"><?= $errors['slug'] ?></div><?php endif; ?>
    </div>
</div>

<div class="form-group row">
    <label for="description" class="col-sm-2 col-form-label">Mô tả</label>
    <div class="col-sm-10">
        <textarea class="form-control" id="description" name="description" rows="3"><?= $val('description') ?></textarea>
    </div>
</div>

<hr>
<div class="form-group row mb-0">
    <div class="col-sm-10 offset-sm-2">
        <button type="submit" class="btn <?= $isEdit ? 'btn-warning' : 'btn-primary' ?>">
            <i class="fas <?= $isEdit ? 'fa-edit' : 'fa-save' ?>"></i> Lựu thông tin
        </button>
        <a href="<?= url('/categories') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
    </div>
</div>

<script>
// Auto-generate slug from name
document.getElementById('name').addEventListener('input', function() {
    let slug = this.value.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
    document.getElementById('slug').value = slug;
});
</script>
