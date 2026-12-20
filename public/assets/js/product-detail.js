/* Trang chi tiết sản phẩm: đổi ảnh, chọn số lượng, thêm vào giỏ */
(function () {
    "use strict";

    // ---------- Đổi ảnh lớn khi bấm ảnh nhỏ ----------
    const mainImg = document.getElementById("pdMainImg");
    document.querySelectorAll(".pd__thumb").forEach((thumb) => {
        thumb.addEventListener("click", () => {
            mainImg.src = thumb.dataset.full;
            document
                .querySelectorAll(".pd__thumb")
                .forEach((t) => t.classList.remove("is-active"));
            thumb.classList.add("is-active");
        });
    });

    // ---------- Số lượng ----------
    const buy = document.querySelector(".pd__buy");
    const qtyInput = document.getElementById("pdQty");
    if (!buy || !qtyInput) return;

    const stock = parseInt(buy.dataset.stock, 10) || 1;

    function clampQty() {
        let n = parseInt(qtyInput.value, 10);
        if (isNaN(n) || n < 1) n = 1;
        if (n > stock) {
            n = stock;
            window.showToast &&
                window.showToast("Chỉ còn " + stock + " sản phẩm trong kho");
        }
        qtyInput.value = n;
        return n;
    }

    buy.querySelectorAll("[data-qty]").forEach((btn) => {
        btn.addEventListener("click", () => {
            qtyInput.value =
                (parseInt(qtyInput.value, 10) || 1) +
                parseInt(btn.dataset.qty, 10);
            clampQty();
        });
    });
    qtyInput.addEventListener("change", clampQty);

    // ---------- Thêm vào giỏ ----------
    const cartCount = document.getElementById("cartCount");

    async function addToCart() {
        const qty = clampQty();
        const body = new URLSearchParams({
            productId: buy.dataset.product,
            qty: String(qty),
        });
        const csrfName = document.querySelector('meta[name="csrf-name"]')?.content;
        const csrfValue = document.querySelector('meta[name="csrf-value"]')?.content;
        if (csrfName && csrfValue) body.set(csrfName, csrfValue);
        const response = await fetch(
            document.querySelector('meta[name="cart-add-url"]')?.content || '/cart/add',
            {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body,
            },
        );
        const result = await response.json();
        if (!response.ok) throw new Error(result.message || 'Không thể thêm sản phẩm');
        if (cartCount) cartCount.textContent = String(result.count);
        window.showToast && window.showToast(result.message);
    }

    document.getElementById("pdAdd").addEventListener("click", () => {
        addToCart().catch((error) => window.showToast && window.showToast(error.message));
    });
    document.getElementById("pdBuyNow").addEventListener("click", async () => {
        try {
            await addToCart();
            window.location.href = document.querySelector("a.action--cart").href;
        } catch (error) {
            window.showToast && window.showToast(error.message);
        }
    });
})();
