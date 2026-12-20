<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container auth-page">
    <div class="auth-card">
        <h1>Đăng ký tài khoản</h1>
        <?php if (session()->getFlashdata('error')): ?><p class="auth-error"><?= esc(session()->getFlashdata('error')) ?></p><?php endif ?>
        <form action="<?= site_url('register') ?>" method="post">
            <?= csrf_field() ?>
            <label>Họ và tên
                <input type="text" name="name" value="<?= esc(old('name')) ?>" required>
            </label>
            <label>Email
                <input type="email" name="email" value="<?= esc(old('email')) ?>" required>
            </label>
            <label>Số điện thoại
                <input type="tel" name="phone" value="<?= esc(old('phone')) ?>">
            </label>
            <label>Mật khẩu
                <input type="password" name="password" required minlength="6">
            </label>
            <button type="submit" class="btn-primary">Tạo tài khoản</button>
        </form>
        <p class="auth-switch">Đã có tài khoản? <a href="<?= site_url('login') ?>">Đăng nhập</a></p>
    </div>
</section>

<?= $this->endSection() ?>
