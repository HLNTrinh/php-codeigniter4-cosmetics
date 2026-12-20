<?php
$shop = config('Shop');
$stats = $stats ?? [];
$stats['revenue'] = $stats['revenue'] ?? 0;
$stats['orders'] = $stats['orders'] ?? 0;
$stats['products'] = $stats['products'] ?? 0;
$stats['pendingOrders'] = $stats['pendingOrders'] ?? 0;
$recentOrders = $recentOrders ?? [];
$topProducts = $topProducts ?? [];
$monthlyRevenue = $monthlyRevenue ?? [];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard quản trị') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="<?= site_url('admin') ?>">
                <span class="admin-brand__icon"><i class="fa-solid fa-spa"></i></span>
                <span><strong>Bloom</strong><small>ADMIN PANEL</small></span>
            </a>

            <p class="admin-nav__label">TỔNG QUAN</p>
            <nav class="admin-nav" aria-label="Điều hướng quản trị">
                <a class="admin-nav__link is-active" href="<?= site_url('admin') ?>" aria-current="page">
                    <i class="fa-solid fa-chart-pie"></i><span>Dashboard</span>
                </a>
                
                <a class="admin-nav__link" href="<?= site_url('admin/orders') ?>">
                    <i class="fa-solid fa-bag-shopping"></i><span>Đơn hàng</span>
                </a>
                <a class="admin-nav__link" href="<?= site_url('admin/products') ?>">
                    <i class="fa-solid fa-cubes-stacked"></i><span>Sản phẩm</span>  
                </a>
                <a class="admin-nav__link" href="<?= site_url('admin/customers') ?>">
                    <i class="fa-solid fa-users"></i><span>Khách hàng</span> 
                </a>
                
            </nav>

            <div class="admin-sidebar__bottom">
                <a class="admin-nav__link" href="<?= site_url('/') ?>">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i><span>Xem cửa hàng</span>
                </a>
                <a class="admin-nav__link" href="<?= site_url('logout') ?>">
                    <i class="fa-solid fa-right-from-bracket"></i><span>Đăng xuất</span>
                </a>
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <div>
                    <span class="admin-eyebrow">QUẢN LÝ CỬA HÀNG</span>
                    <h1>Dashboard</h1>
                </div>
                <div class="admin-topbar__right">
                    <span class="admin-date"><i class="fa-regular fa-calendar"></i> <?= esc(date('d/m/Y')) ?></span>
                    <a class="admin-store-link" href="<?= site_url('/') ?>"><i class="fa-solid fa-store"></i><span>Vào cửa hàng</span></a>
                </div>
            </header>

            <section class="admin-welcome">
                <div>
                    <p class="admin-eyebrow">TỔNG QUAN HOẠT ĐỘNG</p>
                    <h2>Chào mừng đến với <?= esc($shop->name) ?></h2>
                    <p>Theo dõi doanh thu, đơn hàng và hiệu quả kinh doanh của cửa hàng.</p>
                </div>
                <span class="admin-welcome__decoration"><i class="fa-solid fa-chart-line"></i></span>
            </section>

            <section class="admin-stats" aria-label="Chỉ số kinh doanh">
                <article class="admin-stat-card">
                    <div class="admin-stat-card__top"><span>Doanh thu đã thanh toán</span><i class="fa-solid fa-wallet stat-icon--pink"></i></div>
                    <strong class="admin-stat-card__value"><?= number_format($stats['revenue'], 0, ',', '.') ?><small>đ</small></strong>
                    <span class="admin-stat-card__note"><i class="fa-solid fa-circle-check"></i> Tổng các giao dịch đã thanh toán</span>
                </article>
                <article class="admin-stat-card">
                    <div class="admin-stat-card__top"><span>Tổng đơn hàng</span><i class="fa-solid fa-bag-shopping stat-icon--purple"></i></div>
                    <strong class="admin-stat-card__value"><?= number_format($stats['orders']) ?></strong>
                    <span class="admin-stat-card__note">Tất cả trạng thái đơn hàng</span>
                </article>
                <article class="admin-stat-card">
                    <div class="admin-stat-card__top"><span>Sản phẩm đang bán</span><i class="fa-solid fa-cubes-stacked stat-icon--blue"></i></div>
                    <strong class="admin-stat-card__value"><?= number_format($stats['products']) ?></strong>
                    <span class="admin-stat-card__note">Sản phẩm đang được kích hoạt</span>
                </article>
                <article class="admin-stat-card">
                    <div class="admin-stat-card__top"><span>Chờ xác nhận</span><i class="fa-solid fa-clock stat-icon--orange"></i></div>
                    <strong class="admin-stat-card__value"><?= number_format($stats['pendingOrders']) ?></strong>
                    <span class="admin-stat-card__note">Đơn cần được xử lý</span>
                </article>
            </section>

            <section class="admin-panel admin-revenue">
                <div class="admin-panel__heading">
                    <div>
                        <h2>Doanh thu theo tháng</h2>
                        <p>Chỉ tính giao dịch đã thanh toán · 6 tháng gần nhất</p>
                    </div>
                    <span class="admin-panel__badge"><i class="fa-solid fa-arrow-trend-up"></i> Doanh thu</span>
                </div>
                <?php $hasRevenue = array_sum(array_column($monthlyRevenue, 'revenue')) > 0; ?>
                <div class="admin-chart" role="img" aria-label="Biểu đồ doanh thu 6 tháng gần nhất">
                    <?php foreach ($monthlyRevenue as $month): ?>
                        <div class="admin-chart__column">
                            <strong><?= number_format($month['revenue'], 0, ',', '.') ?>đ</strong>
                            <div class="admin-chart__track">
                                <span style="height: <?= (int) $month['height'] ?>%"></span>
                            </div>
                            <small><?= esc($month['label']) ?></small>
                        </div>
                    <?php endforeach ?>
                </div>
                <?php if (! $hasRevenue): ?>
                    <p class="admin-empty-note">Chưa có giao dịch thanh toán trong khoảng thời gian này.</p>
                <?php endif ?>
            </section>

            <div class="admin-lower-grid">
                <section class="admin-panel" id="orders">
                    <div class="admin-panel__heading">
                        <div><h2>Đơn hàng gần đây</h2><p>Cập nhật mới nhất từ cửa hàng</p></div>
                        <span class="admin-panel__count"><?= count($recentOrders) ?> đơn</span>
                    </div>
                    <?php if ($recentOrders === []): ?>
                        <p class="admin-empty-note">Chưa có đơn hàng nào.</p>
                    <?php else: ?>
                        <div class="admin-table-wrap">
                            <table class="admin-table">
                                <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order): ?>
                                        <?php
                                        $statusClass = match ($order['StatusName'] ?? '') {
                                            'Đã giao hàng' => 'status--success',
                                            'Đã hủy' => 'status--danger',
                                            'Chờ xác nhận' => 'status--warning',
                                            default => 'status--info',
                                        };
                                        ?>
                                        <tr>
                                            <td><strong>#<?= (int) $order['OrderID'] ?></strong></td>
                                            <td><?= esc($order['CustomerName'] ?: 'Khách hàng') ?></td>
                                            <td><?= esc(date('d/m/Y', strtotime($order['OrderDate']))) ?></td>
                                            <td class="admin-table__amount"><?= number_format((float) $order['TotalAmount'], 0, ',', '.') ?>đ</td>
                                            <td><span class="admin-status <?= $statusClass ?>"><?= esc($order['StatusName'] ?? 'Chưa cập nhật') ?></span></td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif ?>
                </section>

                <section class="admin-panel" id="products">
                    <div class="admin-panel__heading">
                        <div><h2>Sản phẩm bán chạy</h2><p>Số lượng đã bán, không tính đơn hủy</p></div>
                    </div>
                    <?php if ($topProducts === []): ?>
                        <p class="admin-empty-note">Chưa có dữ liệu bán hàng.</p>
                    <?php else: ?>
                        <ol class="admin-product-list">
                            <?php foreach ($topProducts as $index => $product): ?>
                                <li>
                                    <span class="admin-product-list__rank"><?= $index + 1 ?></span>
                                    <span class="admin-product-list__name"><?= esc($product['ProductName']) ?></span>
                                    <strong><?= number_format((int) $product['quantitySold']) ?><small> sp</small></strong>
                                </li>
                            <?php endforeach ?>
                        </ol>
                    <?php endif ?>
                </section>
            </div>

            <footer class="admin-footer">© <?= esc(date('Y')) ?> <?= esc($shop->name) ?> · Khu vực quản trị</footer>
        </main>
    </div>
</body>
</html>
