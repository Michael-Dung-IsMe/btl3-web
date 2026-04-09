<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Chỉnh sửa sản phẩm</h6>
    </div>
    <div class="card-body">
        <form action="<?= url('/products/' . $product['id'] . '/update') ?>" method="POST">
            <?php
                $isEdit = true;
                require __DIR__ . '/_form.php';
            ?>
        </form>
    </div>
</div>
