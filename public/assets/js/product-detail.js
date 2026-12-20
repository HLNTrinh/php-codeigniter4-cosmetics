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

    // ---------- Thêm vào giỏ (tạm thời) ----------
    // Khi làm chức năng giỏ hàng: gửi fetch POST (productId, qty) tới route giỏ hàng tại addToCart().
    const cartCount = document.getElementById("cartCount");

    function addToCart() {
        const qty = clampQty();
        if (cartCount)
            cartCount.textContent = String(
                (parseInt(cartCount.textContent || "0", 10) || 0) + qty,
            );
        window.showToast &&
            window.showToast("Đã thêm " + qty + " sản phẩm vào giỏ hàng");
    }

    document.getElementById("pdAdd").addEventListener("click", addToCart);
    document.getElementById("pdBuyNow").addEventListener("click", () => {
        addToCart();
        window.location.href = document.querySelector("a.action--cart").href;
    });
})();
