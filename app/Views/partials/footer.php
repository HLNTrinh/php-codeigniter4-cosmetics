<?php $shop = config('Shop'); ?>
<section class="newsletter">
    <div class="container newsletter__inner">
        <div>
            <h2>Đăng ký nhận tin</h2>
            <p>Nhận ngay ưu đãi độc quyền và cập nhật sản phẩm mới mỗi tuần.</p>
        </div>
        <form class="newsletter__form" data-newsletter>
            <input type="email" name="email" required placeholder="Nhập email của bạn" aria-label="Email">
            <button type="submit">Đăng ký</button>
        </form>
    </div>
</section>

<footer class="footer">
    <div class="container footer__grid">
        <div class="footer__col">
            <a href="<?= site_url('/') ?>" class="logo logo--light">
                <span class="logo__mark"><i class="fa-solid fa-spa"></i></span>
                <span class="logo__text"><?= esc($shop->name) ?></span>
            </a>
            <p class="footer__about"><?= esc($shop->slogan) ?>. Cam kết 100% hàng chính hãng, đổi trả trong 7 ngày.</p>
            <div class="social">
                <a href="<?= esc($shop->facebook, 'attr') ?>" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="<?= esc($shop->tiktok, 'attr') ?>" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                <a href="<?= esc($shop->instagram, 'attr') ?>" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="<?= esc($shop->zalo, 'attr') ?>" aria-label="Zalo" class="social__zalo">Zalo</a>
            </div>
        </div>

        <div class="footer__col">
            <h3>Về chúng tôi</h3>
            <ul>
                <li><a href="#">Câu chuyện thương hiệu</a></li>
                <li><a href="#">Hệ thống cửa hàng</a></li>
                <li><a href="#">Tuyển dụng</a></li>
                <li><a href="#">Liên hệ</a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h3>Chính sách</h3>
            <ul>
                <li><a href="#">Hướng dẫn mua hàng</a></li>
                <li><a href="#">Phương thức thanh toán</a></li>
                <li><a href="#">Chính sách đổi trả</a></li>
                <li><a href="#">Chính sách vận chuyển</a></li>
                <li><a href="#">Chính sách bảo mật</a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h3>Liên hệ</h3>
            <ul class="footer__contact">
                <li><i class="fa-solid fa-location-dot"></i> <?= esc($shop->address) ?></li>
                <li><i class="fa-solid fa-phone"></i> Hotline: <a href="tel:<?= esc(str_replace(' ', '', $shop->hotline), 'attr') ?>"><?= esc($shop->hotline) ?></a></li>
                <li><i class="fa-solid fa-envelope"></i> <a href="mailto:<?= esc($shop->email, 'attr') ?>"><?= esc($shop->email) ?></a></li>
                <li><i class="fa-regular fa-clock"></i> <?= esc($shop->openHours) ?></li>
            </ul>
        </div>
    </div>

    <div class="footer__bottom">
        <div class="container">
            © <?= date('Y') ?> <?= esc($shop->name) ?>. Đồ án môn Phát triển ứng dụng web với mã nguồn mở.
        </div>
    </div>
</footer>

<div class="float-contact" aria-label="Liên hệ nhanh">
    <a href="<?= esc($shop->zalo, 'attr') ?>" class="float-contact__btn float-contact__btn--zalo" aria-label="Chat Zalo">Zalo</a>
    <a href="<?= esc($shop->messenger, 'attr') ?>" class="float-contact__btn float-contact__btn--mess" aria-label="Chat Messenger"><i class="fa-brands fa-facebook-messenger"></i></a>
    <a href="tel:<?= esc(str_replace(' ', '', $shop->hotline), 'attr') ?>" class="float-contact__btn float-contact__btn--phone" aria-label="Gọi hotline"><i class="fa-solid fa-phone"></i></a>
</div>
<button class="back-top" id="backTop" type="button" aria-label="Lên đầu trang"><i class="fa-solid fa-arrow-up"></i></button>
