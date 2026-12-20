<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container auth-page">
    <div class="auth-shell">
        <div class="auth-banner">
            <span class="auth-banner__icon"><i class="fa-solid fa-spa"></i></span>
            <p>Bloom Cosmetics</p>
            <h2>Chào mừng bạn trở lại</h2>
            <span>Đăng nhập để mua sắm và quản lý đơn hàng dễ dàng hơn.</span>
        </div>
        <div class="auth-card">
            <span class="auth-card__eyebrow">TÀI KHOẢN BLOOM</span>
            <h1>Đăng nhập</h1>
            <?php if (! empty($redirectMessage)): ?><p class="auth-notice"><?= esc($redirectMessage) ?></p><?php endif ?>
            <?php if (session()->getFlashdata('notice')): ?><p class="auth-notice"><?= esc(session()->getFlashdata('notice')) ?></p><?php endif ?>
            <?php if (session()->getFlashdata('error')): ?><p class="auth-error"><?= esc(session()->getFlashdata('error')) ?></p><?php endif ?>
            <?php if (session()->getFlashdata('success')): ?><p class="auth-success"><?= esc(session()->getFlashdata('success')) ?></p><?php endif ?>
            <form action="<?= site_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <label>Email
                    <span class="auth-input"><i class="fa-regular fa-envelope"></i><input type="email" name="email" value="<?= esc(old('email')) ?>" placeholder="name@example.com" required autocomplete="email"></span>
                </label>
                <label>Mật khẩu
                    <span class="auth-input"><i class="fa-solid fa-lock"></i><input type="password" name="password" placeholder="Nhập mật khẩu" required autocomplete="current-password"><button type="button" class="password-toggle" aria-label="Hiện mật khẩu"><i class="fa-regular fa-eye"></i></button></span>
                </label>
                <button type="submit" class="btn-primary">Đăng nhập <i class="fa-solid fa-arrow-right"></i></button>
            </form>
            <p class="auth-switch">Chưa có tài khoản? <a href="<?= site_url('register') ?>">Tạo tài khoản ngay</a></p>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
