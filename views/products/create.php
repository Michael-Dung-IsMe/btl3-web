<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Thêm sản phẩm mới</h6>
    </div>
    <div class="card-body">
        <form action="<?= url('/products/store') ?>" method="POST">
            <?php
                $isEdit = false;
                $product = [];
                require __DIR__ . '/_form.php';
            ?>
        </form>
    </div>
</div>
