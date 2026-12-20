<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container cart-page">
    <h1>Giỏ hàng của bạn</h1>
    <?php if (empty($items)): ?>
        <div class="cart-empty">
            <i class="fa-solid fa-bag-shopping"></i>
            <p>Giỏ hàng đang trống</p>
            <a href="<?= site_url('products') ?>" class="btn-primary">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-items">
                <?php foreach ($items as $item): ?>
                    <?php
                    $image = $item['ImageFile'] ? base_url('uploads/products/' . $item['ImageFile']) : base_url('assets/images/placeholder.svg');
                    $stock = (int) $item['StockQuantity'];
                    ?>
                    <article class="cart-item" data-cart-item="<?= (int) $item['ProductID'] ?>">
                        <a href="<?= site_url('product-detail/' . (int) $item['ProductID']) ?>">
                            <img src="<?= esc($image, 'attr') ?>" alt="<?= esc($item['ProductName'], 'attr') ?>">
                        </a>
                        <div class="cart-item__info">
                            <a href="<?= site_url('product-detail/' . (int) $item['ProductID']) ?>" class="cart-item__name"><?= esc($item['ProductName']) ?></a>
                            <strong class="cart-item__price"><?= number_format((float) $item['Price'], 0, ',', '.') ?> đ</strong>
                        </div>
                        <div class="cart-item__qty">
                            <button type="button" data-cart-change="-1" aria-label="Giảm số lượng">−</button>
                            <input type="number" min="1" max="<?= $stock ?>" value="<?= (int) $item['qty'] ?>" aria-label="Số lượng">
                            <button type="button" data-cart-change="1" aria-label="Tăng số lượng">+</button>
                        </div>
                        <button type="button" class="cart-item__remove" data-cart-remove aria-label="Xóa sản phẩm">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </article>
                <?php endforeach ?>
            </div>
            <aside class="cart-summary">
                <h2>Tổng đơn hàng</h2>
                <div class="cart-summary__total"><span>Tổng tiền</span><strong><?= number_format((float) $total, 0, ',', '.') ?> đ</strong></div>
                <?php if (session()->has('user')): ?>
                    <a href="<?= site_url('checkout') ?>" class="btn-primary">Thanh toán</a>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="btn-primary">Đăng nhập để thanh toán</a>
                <?php endif ?>
            </aside>
        </div>
    <?php endif ?>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const csrfName = document.querySelector('meta[name="csrf-name"]')?.content;
    const csrfValue = document.querySelector('meta[name="csrf-value"]')?.content;
    async function post(url, productId, qty) {
        const body = new URLSearchParams({ productId: String(productId), ...(qty !== undefined ? { qty: String(qty) } : {}) });
        if (csrfName && csrfValue) body.set(csrfName, csrfValue);
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.message || 'Không thể cập nhật giỏ hàng');
        return result;
    }

    document.querySelectorAll('.cart-item').forEach((item) => {
        const productId = item.dataset.cartItem;
        const input = item.querySelector('input');
        item.querySelectorAll('[data-cart-change]').forEach((button) => {
            button.addEventListener('click', async () => {
                const next = (parseInt(input.value, 10) || 1) + parseInt(button.dataset.cartChange, 10);
                try {
                    await post(document.querySelector('meta[name="cart-update-url"]').content, productId, next);
                    window.location.reload();
                } catch (error) { window.showToast(error.message); }
            });
        });
        input.addEventListener('change', async () => {
            try {
                await post(document.querySelector('meta[name="cart-update-url"]').content, productId, input.value);
                window.location.reload();
            } catch (error) { window.showToast(error.message); }
        });
        item.querySelector('[data-cart-remove]').addEventListener('click', async () => {
            try {
                await post(document.querySelector('meta[name="cart-remove-url"]').content, productId);
                window.location.reload();
            } catch (error) { window.showToast(error.message); }
        });
    });
})();
</script>
<?= $this->endSection() ?>
