<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container auth-page">
    <div class="auth-shell">
        <div class="auth-banner">
            <span class="auth-banner__icon"><i class="fa-solid fa-gift"></i></span>
            <p>Bloom member</p>
            <h2>Tạo tài khoản khách hàng</h2>
            <span>Nhận ưu đãi thành viên, theo dõi đơn hàng và lưu sản phẩm yêu thích.</span>
        </div>
        <div class="auth-card">
            <span class="auth-card__eyebrow">ĐĂNG KÝ THÀNH VIÊN</span>
            <h1>Tạo tài khoản</h1>
            <?php if (session()->getFlashdata('error')): ?><p class="auth-error"><?= esc(session()->getFlashdata('error')) ?></p><?php endif ?>
            <form action="<?= site_url('register') ?>" method="post">
                <?= csrf_field() ?>
                <label>Họ và tên
                    <span class="auth-input"><i class="fa-regular fa-user"></i><input type="text" name="name" value="<?= esc(old('name')) ?>" placeholder="Họ và tên" required autocomplete="name"></span>
                </label>
                <label>Email
                    <span class="auth-input"><i class="fa-regular fa-envelope"></i><input type="email" name="email" value="<?= esc(old('email')) ?>" placeholder="name@example.com" required autocomplete="email"></span>
                </label>
                <label>Số điện thoại
                    <span class="auth-input"><i class="fa-solid fa-phone"></i><input type="tel" name="phone" value="<?= esc(old('phone')) ?>" placeholder="Số điện thoại" autocomplete="tel"></span>
                </label>
                <label>Mật khẩu
                    <span class="auth-input"><i class="fa-solid fa-lock"></i><input type="password" name="password" placeholder="Tối thiểu 6 ký tự" required minlength="6" autocomplete="new-password"><button type="button" class="password-toggle" aria-label="Hiện mật khẩu"><i class="fa-regular fa-eye"></i></button></span>
                </label>
                <button type="submit" class="btn-primary">Tạo tài khoản <i class="fa-solid fa-arrow-right"></i></button>
            </form>
            <p class="auth-switch">Đã có tài khoản? <a href="<?= site_url('login') ?>">Đăng nhập ngay</a></p>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
