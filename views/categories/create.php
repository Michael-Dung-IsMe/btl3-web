<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thêm danh mục mới</h6>
    </div>
    <div class="card-body">
        <form action="<?= url('/categories/store') ?>" method="POST">
            <?php
                $isEdit = false;
                $category = [];
                require __DIR__ . '/_form.php';
            ?>
        </form>
    </div>
</div>
