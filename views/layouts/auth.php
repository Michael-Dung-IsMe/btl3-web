<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?= APP_NAME ?> - Đăng nhập">
    <meta name="author" content="">

    <title><?= APP_NAME ?> — <?= $title ?? 'Đăng nhập' ?></title>

    <!-- Custom fonts -->
    <link href="<?= ASSET_URL ?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- SB Admin 2 CSS -->
    <link href="<?= ASSET_URL ?>css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            align-items: center;       /* căn giữa dọc */
            justify-content: center;   /* căn giữa ngang (dự phòng) */
            padding: 1rem 0;           /* khoảng thở trên/dưới cho mobile */
        }
        body > .container {
            width: 100%;
        }

        /* ── Ảnh nền cột trái (SB Admin 2 default) ── */
        .bg-login-image {
            background: url('<?= ASSET_URL ?>img/undraw_posting_photo.svg') center center no-repeat;
            background-size: cover;
            min-height: 300px;
        }

        /* ── Tinh chỉnh card cho mobile ── */
        @media (max-width: 575.98px) {
            .card.o-hidden { border-radius: 0.5rem; margin: 0 !important; }
            .p-5           { padding: 1.5rem !important; }
        }
    </style>
</head>

<body class="bg-gradient-primary">

    <div class="container">
        <?php
            if (isset($contentView) && file_exists($contentView)) {
                require_once $contentView;
            }
        ?>
    </div>

    <!-- Bootstrap core JS -->
    <script src="<?= ASSET_URL ?>vendor/jquery/jquery.min.js"></script>
    <script src="<?= ASSET_URL ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JS -->
    <script src="<?= ASSET_URL ?>vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts -->
    <script src="<?= ASSET_URL ?>js/sb-admin-2.min.js"></script>

</body>

</html>
