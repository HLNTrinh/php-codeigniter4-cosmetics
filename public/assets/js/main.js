/* Tương tác trang chủ: slider banner, carousel sản phẩm, menu mobile, sao chép voucher... */
(function () {
    'use strict';

    // ---------- Thông báo nhỏ (toast) ----------
    const toastEl = document.getElementById('toast');
    let toastTimer;
    function toast(message) {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2200);
    }
    window.showToast = toast;

    // ---------- Tài khoản và mật khẩu ----------
    document.querySelectorAll('.account-menu__trigger').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const menu = trigger.closest('.account-menu');
            const open = menu.classList.toggle('is-open');
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });
    document.addEventListener('click', () => {
        document.querySelectorAll('.account-menu.is-open').forEach((menu) => {
            menu.classList.remove('is-open');
            menu.querySelector('.account-menu__trigger')?.setAttribute('aria-expanded', 'false');
        });
    });
    document.querySelectorAll('.password-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const input = toggle.parentElement.querySelector('input');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            toggle.innerHTML = show
                ? '<i class="fa-regular fa-eye-slash"></i>'
                : '<i class="fa-regular fa-eye"></i>';
            toggle.setAttribute('aria-label', show ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
        });
    });

    // ---------- Slider banner chính ----------
    document.querySelectorAll('[data-slider]').forEach((slider) => {
        const track = slider.querySelector('.slider__track');
        const slides = track.children;
        const dotsBox = slider.querySelector('[data-dots]');
        let index = 0;
        let timer;

        const dots = Array.from(slides).map((_, i) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', 'Banner ' + (i + 1));
            dot.addEventListener('click', () => { go(i); restart(); });
            dotsBox.appendChild(dot);
            return dot;
        });

        function go(i) {
            index = (i + slides.length) % slides.length;
            track.style.transform = 'translateX(' + (-index * 100) + '%)';
            dots.forEach((d, k) => d.classList.toggle('is-active', k === index));
        }
        function restart() {
            clearInterval(timer);
            timer = setInterval(() => go(index + 1), 5000);
        }

        slider.querySelector('[data-prev]').addEventListener('click', () => { go(index - 1); restart(); });
        slider.querySelector('[data-next]').addEventListener('click', () => { go(index + 1); restart(); });
        slider.addEventListener('mouseenter', () => clearInterval(timer));
        slider.addEventListener('mouseleave', restart);

        // Vuốt trên điện thoại
        let startX = null;
        slider.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
        slider.addEventListener('touchend', (e) => {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) { go(index + (dx < 0 ? 1 : -1)); restart(); }
            startX = null;
        });

        go(0);
        restart();
    });

    // ---------- Carousel sản phẩm ----------
    document.querySelectorAll('[data-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('.carousel__track');
        const prev = carousel.querySelector('[data-prev]');
        const next = carousel.querySelector('[data-next]');

        function update() {
            const max = track.scrollWidth - track.clientWidth - 2;
            prev.disabled = track.scrollLeft <= 2;
            next.disabled = track.scrollLeft >= max;
        }
        prev.addEventListener('click', () => track.scrollBy({ left: -track.clientWidth, behavior: 'smooth' }));
        next.addEventListener('click', () => track.scrollBy({ left: track.clientWidth, behavior: 'smooth' }));
        track.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        update();
    });

    // ---------- Menu trên điện thoại ----------
    const menu = document.getElementById('mainMenu');
    const overlay = document.querySelector('.menu-overlay');
    document.querySelectorAll('[data-toggle-menu]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const open = menu.classList.toggle('is-open');
            overlay.classList.toggle('is-show', open);
            document.body.style.overflow = open ? 'hidden' : '';
        });
    });

    // ---------- Sao chép mã voucher ----------
    document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const code = btn.dataset.copy;
            try {
                await navigator.clipboard.writeText(code);
            } catch (e) {
                const tmp = document.createElement('textarea');
                tmp.value = code;
                document.body.appendChild(tmp);
                tmp.select();
                document.execCommand('copy');
                tmp.remove();
            }
            btn.textContent = 'Đã chép';
            toast('Đã sao chép mã ' + code);
            setTimeout(() => { btn.textContent = 'Sao chép'; }, 1500);
        });
    });

    // ---------- Thêm vào giỏ ----------
    const cartCount = document.getElementById('cartCount');
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-add-cart]');
        if (!btn || btn.disabled) return;
        btn.disabled = true;
        const body = new URLSearchParams({
            productId: btn.dataset.addCart,
            qty: '1',
        });
        const csrfName = document.querySelector('meta[name="csrf-name"]')?.content;
        const csrfValue = document.querySelector('meta[name="csrf-value"]')?.content;
        if (csrfName && csrfValue) body.set(csrfName, csrfValue);
        fetch(document.querySelector('meta[name="cart-add-url"]')?.content || '/cart/add', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body,
        }).then(async (response) => {
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Không thể thêm sản phẩm');
            if (cartCount) cartCount.textContent = String(result.count);
            toast(result.message);
        }).catch((error) => toast(error.message))
          .finally(() => { btn.disabled = false; });
    });

    // ---------- Đăng ký nhận tin ----------
    document.querySelectorAll('[data-newsletter]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            toast('Cảm ơn bạn đã đăng ký nhận tin!');
            form.reset();
        });
    });

    // ---------- Nút lên đầu trang ----------
    const backTop = document.getElementById('backTop');
    if (backTop) {
        window.addEventListener('scroll', () => {
            backTop.classList.toggle('is-show', window.scrollY > 500);
        }, { passive: true });
        backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }
})();
