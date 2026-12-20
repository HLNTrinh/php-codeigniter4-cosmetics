<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $shop = config('Shop'); ?>
<section class="container cart-page">
    <div class="cart-heading">
        <div>
            <span class="cart-heading__eyebrow">GIỎ HÀNG BLOOM</span>
            <h1>Giỏ hàng của bạn</h1>
        </div>
        <?php if (! empty($items)): ?>
            <button type="button" class="cart-clear" data-cart-clear>
                <i class="fa-solid fa-trash-can"></i> Xóa tất cả
            </button>
        <?php endif ?>
    </div>
    <?php if (empty($items)): ?>
        <div class="cart-empty">
            <span class="cart-empty__icon"><i class="fa-solid fa-bag-shopping"></i></span>
            <h2>Giỏ hàng đang trống</h2>
            <p>Hãy khám phá các sản phẩm làm đẹp đang được yêu thích.</p>
            <a href="<?= site_url('products') ?>" class="btn-primary">Tiếp tục mua sắm <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-items" id="cartItems">
                <?php foreach ($items as $item): ?>
                    <?php
                    $image = $item['ImageFile'] ? base_url('uploads/products/' . $item['ImageFile']) : base_url('assets/images/placeholder.svg');
                    $stock = (int) $item['StockQuantity'];
                    $lineTotal = (float) $item['Price'] * (int) $item['qty'];
                    ?>
                    <article class="cart-item" data-cart-item="<?= (int) $item['ProductID'] ?>">
                        <a class="cart-item__thumb" href="<?= site_url('product-detail/' . (int) $item['ProductID']) ?>">
                            <img src="<?= esc($image, 'attr') ?>" alt="<?= esc($item['ProductName'], 'attr') ?>" loading="lazy">
                        </a>
                        <div class="cart-item__info">
                            <a href="<?= site_url('product-detail/' . (int) $item['ProductID']) ?>" class="cart-item__name"><?= esc($item['ProductName']) ?></a>
                            <strong class="cart-item__price" data-price="<?= esc((string) $item['Price'], 'attr') ?>"><?= number_format((float) $item['Price'], 0, ',', '.') ?> đ</strong>
                            <span class="cart-item__stock"><i class="fa-solid fa-circle-check"></i> Còn <?= $stock ?> sản phẩm</span>
                        </div>
                        <div class="cart-item__qty">
                            <button type="button" data-cart-change="-1" aria-label="Giảm số lượng">−</button>
                            <input type="number" min="1" max="<?= $stock ?>" value="<?= (int) $item['qty'] ?>" aria-label="Số lượng">
                            <button type="button" data-cart-change="1" aria-label="Tăng số lượng">+</button>
                        </div>
                        <strong class="cart-item__line-total"><?= number_format($lineTotal, 0, ',', '.') ?> đ</strong>
                        <button type="button" class="cart-item__remove" data-cart-remove aria-label="Xóa sản phẩm">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </article>
                <?php endforeach ?>
            </div>
            <aside class="cart-summary">
                <h2><i class="fa-solid fa-receipt"></i> Tóm tắt đơn hàng</h2>
                <div class="cart-summary__row"><span>Tạm tính</span><strong id="cartSubtotal"><?= number_format((float) $total, 0, ',', '.') ?> đ</strong></div>
                <div class="cart-summary__row"><span>Phí vận chuyển</span><strong><?= $total >= (float) $shop->freeShipFrom ? 'Miễn phí' : 'Tính ở thanh toán' ?></strong></div>
                <div class="cart-summary__total"><span>Tổng thanh toán</span><strong id="cartTotal"><?= number_format((float) $total, 0, ',', '.') ?> đ</strong></div>
                <?php if (session()->has('user')): ?>
                    <a href="<?= site_url('checkout') ?>" class="btn-primary">Tiến hành thanh toán <i class="fa-solid fa-arrow-right"></i></a>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="btn-primary">Đăng nhập để thanh toán <i class="fa-solid fa-arrow-right"></i></a>
                <?php endif ?>
                <p class="cart-summary__secure"><i class="fa-solid fa-shield-heart"></i> Thanh toán an toàn & bảo mật</p>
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
        const price = parseFloat(item.querySelector('.cart-item__price')?.dataset.price || '0');
        item.querySelectorAll('[data-cart-change]').forEach((button) => {
            button.addEventListener('click', async () => {
                const next = (parseInt(input.value, 10) || 1) + parseInt(button.dataset.cartChange, 10);
                try {
                    const result = await post(document.querySelector('meta[name="cart-update-url"]').content, productId, next);
                    updateCartResult(result);
                    const max = parseInt(input.max, 10);
                    const clamped = Math.max(1, Math.min(parseInt(next, 10) || 1, max));
                    input.value = clamped;
                    const lineTotal = item.querySelector('.cart-item__line-total');
                    if (lineTotal) lineTotal.textContent = (price * clamped).toLocaleString('vi-VN') + ' đ';
                } catch (error) { window.showToast(error.message); }
            });
        });
        input.addEventListener('change', async () => {
            try {
                const result = await post(document.querySelector('meta[name="cart-update-url"]').content, productId, input.value);
                updateCartResult(result);
                const max = parseInt(input.max, 10);
                const clamped = Math.max(1, Math.min(parseInt(input.value, 10) || 1, max));
                input.value = clamped;
                const lineTotal = item.querySelector('.cart-item__line-total');
                if (lineTotal) lineTotal.textContent = (price * clamped).toLocaleString('vi-VN') + ' đ';
            } catch (error) { window.showToast(error.message); }
        });
        item.querySelector('[data-cart-remove]').addEventListener('click', async () => {
            try {
                const result = await post(document.querySelector('meta[name="cart-remove-url"]').content, productId);
                updateCartResult(result);
                item.remove();
                if (result.count === 0) window.location.reload();
            } catch (error) { window.showToast(error.message); }
        });
    });

    const clearButton = document.querySelector('[data-cart-clear]');
    clearButton?.addEventListener('click', async () => {
        if (!window.confirm('Xóa toàn bộ sản phẩm trong giỏ hàng?')) return;
        try {
            await post(document.querySelector('meta[name="cart-remove-url"]').content.replace('/remove', '/clear'));
            window.location.reload();
        } catch (error) { window.showToast(error.message); }
    });

    function updateCartResult(result) {
        const count = document.getElementById('cartCount');
        if (count) count.textContent = String(result.count);
        const subtotal = document.getElementById('cartSubtotal');
        const total = document.getElementById('cartTotal');
        const formatted = Number(result.total).toLocaleString('vi-VN') + ' đ';
        if (subtotal) subtotal.textContent = formatted;
        if (total) total.textContent = formatted;
        window.showToast(result.message);
    }
})();
</script>
<?= $this->endSection() ?>
