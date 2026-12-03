<?php $shop = config('Shop'); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Quản trị') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
    <?php /* TODO - Dashboard thống kê: doanh thu, số đơn hàng, sản phẩm.
             Các trang quản trị khác: Quản lý sản phẩm, danh mục, đơn hàng, khách hàng */ ?>
    <div class="container">
        <div class="coming-soon">
            <span class="coming-soon__icon"><i class="fa-solid fa-chart-line"></i></span>
            <h1>Trang quản trị <?= esc($shop->name) ?></h1>
            <p>Dashboard thống kê, quản lý sản phẩm, danh mục, đơn hàng và khách hàng.</p>
            <a href="<?= site_url('/') ?>" class="btn btn--outline"><i class="fa-solid fa-store"></i> Xem cửa hàng</a>
        </div>
    </div>
</body>
</html>
