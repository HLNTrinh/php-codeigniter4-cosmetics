<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/product-detail.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
/**
 * @var array $product
 * @var array $images
 * @var array $reviews
 * @var array $related
 */
$shop     = config('Shop');
$id       = (int) $product['ProductID'];
$stock    = (int) $product['StockQuantity'];
$inStock  = $stock > 0;
$rating   = $product['AvgRating'] !== null ? (float) $product['AvgRating'] : null;
$reviewN  = (int) $product['ReviewCount'];
$sold     = (int) $product['SoldQty'];
$unit     = $product['Unit'] ?: 'sản phẩm';

// Danh sách ảnh; chưa có ảnh nào thì dùng 1 ảnh mặc định
$gallery = [];
foreach ($images as $img) {
  $gallery[] = [
    'url' => product_image_url($img['ImageFile']),
    'alt' => $img['AltText'] ?: $product['ProductName'],
  ];
}
if (! $gallery) {
  $gallery[] = ['url' => product_image_url(null), 'alt' => $product['ProductName']];
}

// Vẽ 5 ngôi sao theo điểm đánh giá
$stars = static function (float $score): string {
  $html = '';
  for ($i = 1; $i <= 5; $i++) {
    $html .= '<i class="fa-' . ($score >= $i ? 'solid' : 'regular') . ' fa-star"></i>';
  }

  return $html;
};

// Thẻ sản phẩm liên quan (partials/product_card.php)
$card = function (array $p) {
  $this->setVar('product', $p)->setVar('rank', null)->setVar('badge', null);

  return $this->include('partials/product_card');
};
?>

<div class="container">
  <!-- Đường dẫn -->
  <nav class="crumbs" aria-label="Đường dẫn">
    <a href="<?= site_url('/') ?>">Trang chủ</a>
    <i class="fa-solid fa-angle-right"></i>
    <?php if (! empty($product['CategoryName'])): ?>
      <a href="<?= site_url('products?category=' . (int) $product['CategoryID']) ?>"><?= esc($product['CategoryName']) ?></a>
      <i class="fa-solid fa-angle-right"></i>
    <?php endif ?>
    <span><?= esc($product['ProductName']) ?></span>
  </nav>

  <!-- Khối chính: ảnh + thông tin -->
  <section class="pd">
    <div class="pd__gallery">
      <div class="pd__main">
        <img src="<?= $gallery[0]['url'] ?>" alt="<?= esc($gallery[0]['alt'], 'attr') ?>" id="pdMainImg">
        <?php if (! $inStock): ?><span class="pd__soldout">Tạm hết hàng</span><?php endif ?>
      </div>
      <?php if (count($gallery) > 1): ?>
        <div class="pd__thumbs">
          <?php foreach ($gallery as $i => $g): ?>
            <button type="button" class="pd__thumb<?= $i === 0 ? ' is-active' : '' ?>"
              data-full="<?= $g['url'] ?>" aria-label="Xem ảnh <?= $i + 1 ?>">
              <img src="<?= $g['url'] ?>" alt="<?= esc($g['alt'], 'attr') ?>" loading="lazy">
            </button>
          <?php endforeach ?>
        </div>
      <?php endif ?>
    </div>

    <div class="pd__info">
      <?php if (! empty($product['BrandName'])): ?>
        <a class="pd__brand" href="<?= site_url('products?brand=' . (int) $product['BrandID']) ?>">
          Thương hiệu: <strong><?= esc($product['BrandName']) ?></strong>
        </a>
      <?php endif ?>

      <h1 class="pd__name"><?= esc($product['ProductName']) ?></h1>

      <div class="pd__meta">
        <?php if ($rating !== null): ?>
          <a href="#danh-gia" class="pd__stars" title="<?= $rating ?>/5">
            <b><?= number_format($rating, 1) ?></b> <?= $stars($rating) ?>
          </a>
          <span class="pd__sep"></span>
          <a href="#danh-gia"><?= $reviewN ?> đánh giá</a>
        <?php else: ?>
          <span class="pd__muted">Chưa có đánh giá</span>
        <?php endif ?>
        <span class="pd__sep"></span>
        <span>Đã bán <b><?= $sold ?></b></span>
        <span class="pd__sep"></span>
        <span class="pd__muted">Mã SP: <?= esc($product['ProductCode']) ?></span>
      </div>

      <div class="pd__price"><?= format_vnd($product['Price']) ?>
        <small>/ <?= esc($unit) ?></small>
      </div>

      <div class="pd__ship">
        <i class="fa-solid fa-truck-fast"></i>
        Miễn phí vận chuyển cho đơn từ <strong><?= format_vnd($shop->freeShipFrom) ?></strong>
      </div>

      <div class="pd__stock <?= $inStock ? 'is-in' : 'is-out' ?>">
        <?php if (! $inStock): ?>
          <i class="fa-solid fa-circle-xmark"></i> Tạm hết hàng
        <?php elseif ($stock <= 10): ?>
          <i class="fa-solid fa-circle-exclamation"></i> Chỉ còn <?= $stock ?> <?= esc($unit) ?>
        <?php else: ?>
          <i class="fa-solid fa-circle-check"></i> Còn hàng
        <?php endif ?>
      </div>

      <div class="pd__buy" data-product="<?= $id ?>" data-stock="<?= $stock ?>">
        <div class="qty" aria-label="Số lượng">
          <button type="button" data-qty="-1" aria-label="Giảm" <?= $inStock ? '' : 'disabled' ?>><i class="fa-solid fa-minus"></i></button>
          <input type="number" id="pdQty" value="1" min="1" max="<?= max($stock, 1) ?>" <?= $inStock ? '' : 'disabled' ?> aria-label="Số lượng">
          <button type="button" data-qty="1" aria-label="Tăng" <?= $inStock ? '' : 'disabled' ?>><i class="fa-solid fa-plus"></i></button>
        </div>
        <button type="button" class="btn-add" id="pdAdd" <?= $inStock ? '' : 'disabled' ?>>
          <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
        </button>
        <button type="button" class="btn-now" id="pdBuyNow" <?= $inStock ? '' : 'disabled' ?>>Mua ngay</button>
      </div>

      <ul class="pd__perks">
        <li><i class="fa-solid fa-shield-heart"></i> 100% hàng chính hãng, có hóa đơn VAT</li>
        <li><i class="fa-solid fa-rotate-left"></i> Đổi trả trong 7 ngày nếu có lỗi từ nhà sản xuất</li>
        <li><i class="fa-solid fa-headset"></i> Tư vấn miễn phí: <a href="tel:<?= esc(str_replace(' ', '', $shop->hotline), 'attr') ?>"><?= esc($shop->hotline) ?></a></li>
      </ul>
    </div>
  </section>

  <!-- Mô tả -->
  <section class="pd-box">
    <h2 class="pd-box__title">Thông tin sản phẩm</h2>
    <table class="pd-spec">
      <tr>
        <th>Tên sản phẩm</th>
        <td><?= esc($product['ProductName']) ?></td>
      </tr>
      <?php if (! empty($product['BrandName'])): ?>
        <tr>
          <th>Thương hiệu</th>
          <td><?= esc($product['BrandName']) ?><?= ! empty($product['BrandCountry']) ? ' (' . esc($product['BrandCountry']) . ')' : '' ?></td>
        </tr>
      <?php endif ?>
      <?php if (! empty($product['CategoryName'])): ?>
        <tr>
          <th>Danh mục</th>
          <td><?= esc($product['CategoryName']) ?></td>
        </tr>
      <?php endif ?>
      <tr>
        <th>Đơn vị tính</th>
        <td><?= esc($unit) ?></td>
      </tr>
      <?php if (! empty($product['SupplierName'])): ?>
        <tr>
          <th>Nhà cung cấp</th>
          <td><?= esc($product['SupplierName']) ?></td>
        </tr>
      <?php endif ?>
    </table>
    <h3 class="pd-box__sub">Mô tả</h3>
    <div class="pd-desc">
      <?= ! empty($product['Description']) ? nl2br(esc($product['Description'])) : '<span class="pd__muted">Sản phẩm chưa có mô tả.</span>' ?>
    </div>
  </section>

  <!-- Đánh giá -->
  <section class="pd-box" id="danh-gia">
    <h2 class="pd-box__title">Đánh giá sản phẩm</h2>

    <?php if ($reviewN === 0): ?>
      <p class="pd__muted">Chưa có đánh giá nào cho sản phẩm này.</p>
    <?php else: ?>
      <div class="rv-sum">
        <div class="rv-sum__score"><?= number_format($rating, 1) ?><small>/5</small></div>
        <div>
          <div class="rv-sum__stars"><?= $stars($rating) ?></div>
          <span class="pd__muted"><?= $reviewN ?> đánh giá</span>
        </div>
      </div>

      <ul class="rv-list">
        <?php foreach ($reviews as $rv): ?>
          <li class="rv">
            <span class="rv__avatar"><?= esc(mb_strtoupper(mb_substr($rv['FullName'] ?? 'K', 0, 1))) ?></span>
            <div>
              <strong><?= esc($rv['FullName'] ?? 'Khách hàng') ?></strong>
              <div class="rv__stars"><?= $stars((float) $rv['Rating']) ?></div>
              <?php if (! empty($rv['Comment'])): ?>
                <p><?= esc($rv['Comment']) ?></p>
              <?php endif ?>
              <time class="pd__muted"><?= esc(date('d/m/Y', strtotime($rv['CreatedAt']))) ?></time>
            </div>
          </li>
        <?php endforeach ?>
      </ul>
    <?php endif ?>
  </section>

  <!-- Sản phẩm liên quan -->
  <?php if (! empty($related)): ?>
    <section class="section">
      <div class="section__head">
        <h2 class="section__title">Sản phẩm liên quan</h2>
      </div>
      <div class="grid">
        <?php foreach ($related as $p): ?>
          <?= $card($p) ?>
        <?php endforeach ?>
      </div>
    </section>
  <?php endif ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/product-detail.js') ?>?v=<?= is_file(FCPATH . 'assets/js/product-detail.js') ? filemtime(FCPATH . 'assets/js/product-detail.js') : 1 ?>"></script>
<?= $this->endSection() ?>