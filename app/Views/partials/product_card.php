<?php
/**
 * Thẻ sản phẩm dùng chung.
 * Biến: $product (mảng 1 sản phẩm), $rank (tuỳ chọn - thứ hạng bán chạy), $badge (tuỳ chọn - nhãn góc).
 */
$id       = (int) $product['ProductID'];
$rating   = $product['AvgRating'] !== null ? (float) $product['AvgRating'] : null;
$sold     = (int) ($product['SoldQty'] ?? 0);
$outStock = (int) ($product['StockQuantity'] ?? 0) <= 0;
?>
<article class="card<?= $outStock ? ' card--out' : '' ?>">
    <a href="<?= product_url($id) ?>" class="card__thumb">
        <img src="<?= product_image_url($product['ImageFile'] ?? null) ?>"
             alt="<?= esc($product['ProductName'], 'attr') ?>" loading="lazy">
        <?php if (! empty($rank)): ?>
            <span class="card__rank card__rank--<?= min((int) $rank, 4) ?>">TOP <?= (int) $rank ?></span>
        <?php elseif (! empty($badge)): ?>
            <span class="card__badge"><?= esc($badge) ?></span>
        <?php endif ?>
        <?php if ($outStock): ?>
            <span class="card__soldout">Tạm hết hàng</span>
        <?php endif ?>
    </a>

    <div class="card__body">
        <?php if (! empty($product['BrandName'])): ?>
            <span class="card__brand"><?= esc($product['BrandName']) ?></span>
        <?php endif ?>
        <h3 class="card__name">
            <a href="<?= product_url($id) ?>" title="<?= esc($product['ProductName'], 'attr') ?>"><?= esc($product['ProductName']) ?></a>
        </h3>
        <div class="card__price"><?= format_vnd($product['Price']) ?></div>
        <div class="card__meta">
            <?php if ($rating !== null): ?>
                <span class="card__rating" title="<?= $rating ?>/5 từ <?= (int) $product['ReviewCount'] ?> đánh giá">
                    <i class="fa-solid fa-star"></i> <?= number_format($rating, 1) ?>
                    <small>(<?= (int) $product['ReviewCount'] ?>)</small>
                </span>
            <?php endif ?>
            <span class="card__sold">Đã bán <?= $sold ?></span>
        </div>
    </div>

    <button type="button" class="card__cart" data-add-cart="<?= $id ?>" <?= $outStock ? 'disabled' : '' ?>
            aria-label="Thêm <?= esc($product['ProductName'], 'attr') ?> vào giỏ">
        <i class="fa-solid fa-cart-plus"></i> <span>Thêm vào giỏ</span>
    </button>
</article>
