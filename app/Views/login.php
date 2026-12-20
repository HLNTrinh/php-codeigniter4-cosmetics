<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container auth-page">
    <div class="auth-card">
        <h1>Đăng nhập</h1>
        <?php if (! empty($redirectMessage)): ?><p class="auth-notice"><?= esc($redirectMessage) ?></p><?php endif ?>
        <?php if (session()->getFlashdata('error')): ?><p class="auth-error"><?= esc(session()->getFlashdata('error')) ?></p><?php endif ?>
        <?php if (session()->getFlashdata('success')): ?><p class="auth-success"><?= esc(session()->getFlashdata('success')) ?></p><?php endif ?>
        <form action="<?= site_url('login') ?>" method="post">
            <?= csrf_field() ?>
            <label>Email
                <input type="email" name="email" value="<?= esc(old('email')) ?>" required autocomplete="email">
            </label>
            <label>Mật khẩu
                <input type="password" name="password" required autocomplete="current-password">
            </label>
            <button type="submit" class="btn-primary">Đăng nhập</button>
        </form>
        <p class="auth-switch">Chưa có tài khoản? <a href="<?= site_url('register') ?>">Đăng ký ngay</a></p>
    </div>
</section>

<?= $this->endSection() ?>
