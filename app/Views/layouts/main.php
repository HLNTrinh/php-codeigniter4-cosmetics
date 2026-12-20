<?php $shop = config('Shop'); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <meta name="csrf-value" content="<?= csrf_hash() ?>">
    <meta name="cart-add-url" content="<?= site_url('cart/add') ?>">
    <meta name="cart-update-url" content="<?= site_url('cart/update') ?>">
    <meta name="cart-remove-url" content="<?= site_url('cart/remove') ?>">
    <meta name="cart-buy-now-url" content="<?= site_url('cart/buy-now') ?>">
    <title><?= esc($title ?? $shop->name) ?></title>
    <meta name="description" content="<?= esc($shop->name . ' - ' . $shop->slogan) ?>">
    <link rel="icon" href="<?= base_url('favicon.ico') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <?= $this->include('partials/header') ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('partials/footer') ?>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <script src="<?= base_url('assets/js/main.js') ?>?v=<?= is_file(FCPATH . 'assets/js/main.js') ? filemtime(FCPATH . 'assets/js/main.js') : 1 ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
