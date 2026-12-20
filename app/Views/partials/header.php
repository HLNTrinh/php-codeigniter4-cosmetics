<?php $shop = config('Shop'); ?>
<div class="topbar">
    <div class="container topbar__inner">
        <p class="topbar__msg">
            <i class="fa-solid fa-truck-fast"></i>
            Miễn phí vận chuyển toàn quốc cho đơn từ <strong><?= format_vnd($shop->freeShipFrom) ?></strong>
        </p>
        <div class="topbar__links">
            <a href="tel:<?= esc(str_replace(' ', '', $shop->hotline), 'attr') ?>"><i class="fa-solid fa-phone"></i> Hotline: <?= esc($shop->hotline) ?></a>
            <a href="#"><i class="fa-solid fa-receipt"></i> Tra cứu đơn hàng</a>
        </div>
    </div>
</div>

<header class="header" id="header">
    <div class="container header__inner">
        <button class="header__burger" type="button" aria-label="Mở menu" data-toggle-menu>
            <i class="fa-solid fa-bars"></i>
        </button>

        <a href="<?= site_url('/') ?>" class="logo" aria-label="<?= esc($shop->name, 'attr') ?> - Trang chủ">
            <span class="logo__mark"><i class="fa-solid fa-spa"></i></span>
            <span class="logo__text"><?= esc($shop->name) ?></span>
        </a>

        <form class="search" action="<?= site_url('products') ?>" method="get" role="search">
            <input type="search" name="q" placeholder="Bạn tìm gì hôm nay? Kem chống nắng, son, toner..." aria-label="Tìm kiếm sản phẩm" value="<?= esc(service('request')->getGet('q') ?? '', 'attr') ?>">
            <button type="submit" aria-label="Tìm kiếm"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>

        <nav class="header__actions" aria-label="Tài khoản">
            <a href="#" class="action action--hide-sm">
                <i class="fa-solid fa-store"></i>
                <span>Hệ thống<br>cửa hàng</span>
            </a>
            <?php if (session()->has('user')): ?>
                <?php $user = session()->get('user'); ?>
                <div class="account-menu">
                    <button class="action account-menu__trigger" type="button" aria-expanded="false">
                        <i class="fa-regular fa-user"></i>
                        <span class="action__label"><?= esc($user['name']) ?><br><small><?= $user['role'] === 'admin' ? 'Quản trị viên' : 'Khách hàng' ?></small></span>
                        <i class="fa-solid fa-chevron-down account-menu__chevron"></i>
                    </button>
                    <div class="account-menu__dropdown">
                        <?php if ($user['role'] === 'admin'): ?>
                            <a href="<?= site_url('admin') ?>"><i class="fa-solid fa-chart-pie"></i> Trang quản trị</a>
                        <?php endif ?>
                        <a href="<?= site_url('checkout') ?>"><i class="fa-solid fa-clock-rotate-left"></i> Đơn hàng của tôi</a>
                        <a class="account-menu__logout" href="<?= site_url('logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= site_url('login') ?>" class="action">
                    <i class="fa-regular fa-user"></i>
                    <span class="action__label">Đăng nhập<br>Đăng ký</span>
                </a>
            <?php endif ?>
            <a href="<?= site_url('cart') ?>" class="action action--cart">
                <span class="action__icon">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span class="cart-count" id="cartCount"><?= (int) ($cartCount ?? 0) ?></span>
                </span>
                <span class="action__label">Giỏ hàng</span>
            </a>
        </nav>
    </div>

    <nav class="menu" id="mainMenu" aria-label="Danh mục chính">
        <div class="container">
            <ul class="menu__list">
                <li><a href="<?= site_url('products') ?>" class="menu__hot">🔥 Siêu ưu đãi 🔥</a></li>
                <li><a href="<?= site_url('products?sort=best-selling') ?>">Bán chạy</a></li>
                <li class="menu__has-drop">
                    <a href="<?= site_url('products') ?>">Thương hiệu <i class="fa-solid fa-chevron-down"></i></a>
                    <?php if (! empty($brands)): ?>
                        <div class="dropdown">
                            <?php foreach ($brands as $brand): ?>
                                <a href="<?= site_url('products?brand=' . $brand['BrandID']) ?>"><?= esc($brand['BrandName']) ?></a>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                </li>
                <?php foreach ($categories ?? [] as $cat): ?>
                    <li><a href="<?= site_url('products?category=' . $cat['CategoryID']) ?>"><?= esc($cat['CategoryName']) ?></a></li>
                <?php endforeach ?>
                <li><a href="#">Blogs</a></li>
            </ul>
        </div>
    </nav>
</header>
<div class="menu-overlay" data-toggle-menu></div>
