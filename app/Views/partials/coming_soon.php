<?php /* Khung tạm cho trang chưa làm. Biến: $heading, $note */ ?>
<section class="container">
    <div class="coming-soon">
        <span class="coming-soon__icon"><i class="fa-solid fa-person-digging"></i></span>
        <h1><?= esc($heading ?? 'Trang đang xây dựng') ?></h1>
        <?php if (! empty($note)): ?>
            <p><?= esc($note) ?></p>
        <?php endif ?>
        <a href="<?= site_url('/') ?>" class="btn btn--outline"><i class="fa-solid fa-house"></i> Về trang chủ</a>
    </div>
</section>
