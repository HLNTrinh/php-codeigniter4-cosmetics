<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$shop = config('Shop');

// Hiển thị 1 thẻ sản phẩm (partials/product_card.php)
$card = function (array $product, ?int $rank = null, ?string $badge = null) {
    $this->setVar('product', $product)->setVar('rank', $rank)->setVar('badge', $badge);

    return $this->include('partials/product_card');
};
?>

<h1 class="sr-only"><?= esc($shop->name . ' – ' . $shop->slogan) ?></h1>

<?php if (! empty($isDemo)): ?>
    <div class="container">
        <div class="demo-note">
            <i class="fa-solid fa-circle-info"></i>
            Chưa kết nối được cơ sở dữ liệu, trang đang hiển thị <strong>dữ liệu mẫu</strong>.
            Kiểm tra cấu hình <code>database.default.*</code> trong file <code>.env</code>.
        </div>
    </div>
<?php endif ?>

<!-- ============ BANNER CHÍNH ============ -->
<section class="hero container">
    <div class="slider" data-slider>
        <div class="slider__track">
            <a href="<?= site_url('products') ?>" class="slide slide--pink">
                <div class="slide__text">
                    <span class="slide__tag">Siêu sale cuối năm</span>
                    <h2>Giảm đến <strong>50%</strong></h2>
                    <p>Hàng ngàn sản phẩm chăm sóc da, trang điểm chính hãng</p>
                    <span class="btn btn--light">Mua ngay</span>
                </div>
                <div class="slide__art" aria-hidden="true"><i class="fa-solid fa-gift"></i></div>
            </a>
            <a href="<?= site_url('products?category=1') ?>" class="slide slide--lavender">
                <div class="slide__text">
                    <span class="slide__tag">Skincare chuẩn Hàn</span>
                    <h2>Mua 1 <strong>tặng 1</strong></h2>
                    <p>Áp dụng cho toner, serum, kem dưỡng các thương hiệu Hàn Quốc</p>
                    <span class="btn btn--light">Khám phá</span>
                </div>
                <div class="slide__art" aria-hidden="true"><i class="fa-solid fa-spa"></i></div>
            </a>
            <a href="<?= site_url('products?category=5') ?>" class="slide slide--peach">
                <div class="slide__text">
                    <span class="slide__tag">Bảo vệ da mỗi ngày</span>
                    <h2>Chống nắng <strong>-30%</strong></h2>
                    <p>Freeship toàn quốc cho đơn từ <?= format_vnd($shop->freeShipFrom) ?></p>
                    <span class="btn btn--light">Xem ngay</span>
                </div>
                <div class="slide__art" aria-hidden="true"><i class="fa-solid fa-sun"></i></div>
            </a>
        </div>
        <button class="slider__nav slider__nav--prev" type="button" aria-label="Banner trước" data-prev><i class="fa-solid fa-chevron-left"></i></button>
        <button class="slider__nav slider__nav--next" type="button" aria-label="Banner sau" data-next><i class="fa-solid fa-chevron-right"></i></button>
        <div class="slider__dots" data-dots></div>
    </div>

    <div class="hero__side">
        <a href="#voucher" class="side-banner side-banner--rose">
            <span class="side-banner__tag">Voucher “hot”</span>
            <strong>Nhập mã giảm<br>đến 20%</strong>
            <i class="fa-solid fa-ticket" aria-hidden="true"></i>
        </a>
        <a href="#hang-moi" class="side-banner side-banner--mint">
            <span class="side-banner__tag">Hàng mới về</span>
            <strong>Bộ sưu tập<br>mùa đông</strong>
            <i class="fa-solid fa-snowflake" aria-hidden="true"></i>
        </a>
    </div>
</section>

<!-- ============ CAM KẾT ============ -->
<section class="container">
    <ul class="trust">
        <li><i class="fa-solid fa-shield-heart"></i><div><strong>100% chính hãng</strong><span>Xuất hóa đơn VAT theo yêu cầu</span></div></li>
        <li><i class="fa-solid fa-gem"></i><div><strong>Sản phẩm độc quyền</strong><span>Chỉ có tại <?= esc($shop->name) ?></span></div></li>
        <li><i class="fa-solid fa-truck-fast"></i><div><strong>Miễn phí vận chuyển</strong><span>Toàn quốc cho đơn từ <?= format_vnd($shop->freeShipFrom) ?></span></div></li>
        <li><i class="fa-solid fa-rotate-left"></i><div><strong>Đổi trả 7 ngày</strong><span>Thủ tục nhanh gọn</span></div></li>
    </ul>
</section>

<!-- ============ Ô TIỆN ÍCH ============ -->
<section class="container">
    <div class="quick">
        <a href="<?= site_url('products') ?>" class="quick__item"><span class="quick__icon q1"><i class="fa-solid fa-bolt"></i></span>Flash sale</a>
        <a href="<?= site_url('products') ?>" class="quick__item"><span class="quick__icon q2"><i class="fa-solid fa-gift"></i></span>Mua 1 tặng 1</a>
        <a href="#voucher" class="quick__item"><span class="quick__icon q3"><i class="fa-solid fa-ticket"></i></span>Voucher “hot”</a>
        <a href="#" class="quick__item"><span class="quick__icon q4"><i class="fa-solid fa-coins"></i></span>Sử dụng điểm</a>
        <a href="<?= site_url('products') ?>" class="quick__item"><span class="quick__icon q5"><i class="fa-solid fa-crown"></i></span>Thương hiệu</a>
        <a href="<?= site_url('register') ?>" class="quick__item"><span class="quick__icon q6"><i class="fa-solid fa-heart"></i></span>Beauty Club</a>
    </div>
</section>

<!-- ============ VOUCHER ============ -->
<?php if (! empty($vouchers)): ?>
<section class="section container" id="voucher">
    <div class="section__head">
        <h2 class="section__title"><i class="fa-solid fa-ticket"></i> Voucher “hot” hôm nay</h2>
    </div>
    <div class="vouchers">
        <?php foreach ($vouchers as $v): ?>
            <div class="voucher">
                <div class="voucher__left"><?= esc(voucher_label($v)) ?></div>
                <div class="voucher__right">
                    <strong><?= esc($v['PromotionName']) ?></strong>
                    <span>HSD: <?= esc(date('d/m/Y', strtotime($v['EndDate']))) ?></span>
                    <div class="voucher__code">
                        <code><?= esc($v['PromotionCode']) ?></code>
                        <button type="button" data-copy="<?= esc($v['PromotionCode'], 'attr') ?>">Sao chép</button>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>

<!-- ============ TOP BÁN CHẠY ============ -->
<section class="section section--pink" id="ban-chay">
    <div class="container">
        <div class="section__head">
            <h2 class="section__title section__title--light"><i class="fa-solid fa-fire"></i> Top bán chạy</h2>
            <a href="<?= site_url('products?sort=best-selling') ?>" class="section__more section__more--light">Xem thêm <i class="fa-solid fa-angle-right"></i></a>
        </div>
        <div class="carousel" data-carousel>
            <button class="carousel__btn carousel__btn--prev" type="button" aria-label="Trước" data-prev><i class="fa-solid fa-chevron-left"></i></button>
            <div class="carousel__track">
                <?php foreach ($bestSellers as $i => $p): ?>
                    <?= $card($p, $i + 1) ?>
                <?php endforeach ?>
            </div>
            <button class="carousel__btn carousel__btn--next" type="button" aria-label="Sau" data-next><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </div>
</section>

<!-- ============ DANH MỤC NỔI BẬT ============ -->
<?php if (! empty($categories)): ?>
<section class="section container">
    <div class="section__head">
        <h2 class="section__title">Danh mục nổi bật</h2>
    </div>
    <div class="cats">
        <?php foreach ($categories as $cat): ?>
            <a href="<?= site_url('products?category=' . $cat['CategoryID']) ?>" class="cat">
                <span class="cat__icon"><i class="fa-solid <?= category_icon($cat['CategoryName']) ?>"></i></span>
                <strong><?= esc($cat['CategoryName']) ?></strong>
                <small><?= (int) $cat['ProductCount'] ?> sản phẩm</small>
            </a>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>

<!-- ============ BANNER COMBO ============ -->
<section class="container">
    <a href="<?= site_url('products') ?>" class="wide-banner">
        <div>
            <span class="wide-banner__tag">Chốt đơn ẵm quà liền tay</span>
            <h2>Combo chăm da mùa đông – tặng kèm túi mỹ phẩm</h2>
            <p>Mua combo sữa rửa mặt + toner + kem dưỡng, nhận quà ngay khi đặt hàng.</p>
        </div>
        <span class="btn btn--white">Săn combo <i class="fa-solid fa-arrow-right"></i></span>
    </a>
</section>

<!-- ============ HÀNG MỚI VỀ ============ -->
<section class="section container" id="hang-moi">
    <div class="section__head">
        <h2 class="section__title"><i class="fa-solid fa-star"></i> Hàng mới về</h2>
        <a href="<?= site_url('products?sort=newest') ?>" class="section__more">Xem thêm <i class="fa-solid fa-angle-right"></i></a>
    </div>
    <div class="carousel" data-carousel>
        <button class="carousel__btn carousel__btn--prev" type="button" aria-label="Trước" data-prev><i class="fa-solid fa-chevron-left"></i></button>
        <div class="carousel__track">
            <?php foreach ($newArrivals as $p): ?>
                <?= $card($p, null, 'Mới') ?>
            <?php endforeach ?>
        </div>
        <button class="carousel__btn carousel__btn--next" type="button" aria-label="Sau" data-next><i class="fa-solid fa-chevron-right"></i></button>
    </div>
</section>

<!-- ============ THƯƠNG HIỆU ============ -->
<?php if (! empty($brands)): ?>
<section class="section container">
    <div class="section__head">
        <h2 class="section__title">Deal hời giá tốt – thương hiệu nổi bật</h2>
        <a href="<?= site_url('products') ?>" class="section__more">Tất cả thương hiệu <i class="fa-solid fa-angle-right"></i></a>
    </div>
    <div class="brands">
        <?php foreach ($brands as $brand): ?>
            <a href="<?= site_url('products?brand=' . $brand['BrandID']) ?>" class="brand" title="<?= esc($brand['BrandName'], 'attr') ?>">
                <?php if (! empty($brand['Logo']) && is_file(FCPATH . 'uploads/brands/' . $brand['Logo'])): ?>
                    <img src="<?= base_url('uploads/brands/' . $brand['Logo']) ?>" alt="<?= esc($brand['BrandName'], 'attr') ?>" loading="lazy">
                <?php else: ?>
                    <span class="brand__name"><?= esc($brand['BrandName']) ?></span>
                <?php endif ?>
                <?php if (! empty($brand['Country'])): ?>
                    <small><?= esc($brand['Country']) ?></small>
                <?php endif ?>
            </a>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>

<!-- ============ GỢI Ý HÔM NAY ============ -->
<section class="section container" id="goi-y">
    <div class="section__head section__head--center">
        <h2 class="section__title">Gợi ý hôm nay</h2>
    </div>
    <div class="grid">
        <?php foreach ($suggestions as $p): ?>
            <?= $card($p) ?>
        <?php endforeach ?>
    </div>
    <div class="section__foot">
        <a href="<?= site_url('products') ?>" class="btn btn--outline">Xem thêm sản phẩm <i class="fa-solid fa-angle-down"></i></a>
    </div>
</section>

<?= $this->endSection() ?>
