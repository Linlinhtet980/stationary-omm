document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    /* ---------------- Mobile Menu open/close ---------------- */
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const navbarMenu = document.getElementById('navbar-menu');
    
    if (mobileMenuToggle && navbarMenu) {
        mobileMenuToggle.addEventListener('click', function () {
            navbarMenu.classList.toggle('is-open');
        });
    }

    /* ---------------- Filter Drawer open/close (Mobile) ---------------- */
    const filterDrawer = document.querySelector('.filters');
    const filterToggleBtn = document.getElementById('filter-toggle-btn');
    const filterCloseBtn = document.getElementById('filter-close-btn');
    const filterApplyBtn = document.getElementById('apply-filters-btn');
    
    function openFilters() {
        filterDrawer?.classList.add('is-open');
        overlay?.classList.add('is-active');
    }
    function closeFilters() {
        filterDrawer?.classList.remove('is-open');
        overlay?.classList.remove('is-active');
    }

    if (filterToggleBtn) filterToggleBtn.addEventListener('click', openFilters);
    if (filterCloseBtn) filterCloseBtn.addEventListener('click', closeFilters);
    if (filterApplyBtn) filterApplyBtn.addEventListener('click', closeFilters);
    if (overlay) overlay.addEventListener('click', closeFilters);

    /* ---------------- Cart Drawer open/close ---------------- */
    const drawer = document.getElementById('cart-drawer');
    const overlay = document.getElementById('overlay');
    const openBtn = document.getElementById('cart-toggle');

    function openDrawer() {
        drawer?.classList.add('is-open');
        overlay?.classList.add('is-active');
    }

    function closeDrawer() {
        drawer?.classList.remove('is-open');
        overlay?.classList.remove('is-active');
    }

    openBtn?.addEventListener('click', openDrawer);
    overlay?.addEventListener('click', closeDrawer);

    document.addEventListener('click', function (e) {
        if (e.target.id === 'cart-close' || e.target.id === 'cart-continue') {
            closeDrawer();
        }
    });

    /* ---------------- Re-render drawer contents helper ---------------- */
    function refreshDrawer(html) {
        if (drawer) {
            // Keep the close button working by replacing only the inner markup
            drawer.innerHTML = html;
        }
        const countBadge = document.querySelector('.navbar__cart-count');
        // count is updated separately by caller if needed
    }

    function updateCartCount(count) {
        let badge = document.querySelector('.navbar__cart-count');
        if (count > 0) {
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'navbar__cart-count';
                document.getElementById('cart-toggle')?.appendChild(badge);
            }
            badge.textContent = count;
        } else if (badge) {
            badge.remove();
        }
    }

    /* ---------------- Add to cart (AJAX) ---------------- */
    document.addEventListener('submit', function (e) {
        const form = e.target.closest('[data-cart-add]');
        if (!form) return;

        e.preventDefault();
        const formData = new FormData(form);
        const isBuyNow = e.submitter?.name === 'buy_now';
        if (isBuyNow) formData.append('buy_now', '1');

        fetch(form.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: formData,
        })
            .then((res) => res.json())
            .then((data) => {
                if (isBuyNow) {
                    window.location.href = '/checkout/shipping';
                    return;
                }
                if (data.drawer) refreshDrawer(data.drawer);
                updateCartCount(data.count ?? 0);
                openDrawer();
            })
            .catch(() => {
                // fall back to a normal form submit if AJAX fails
                form.submit();
            });
    });

    /* ---------------- Cart line item qty +/- and remove (delegated, drawer re-renders) ---------------- */
    document.addEventListener('click', function (e) {
        const stepperBtn = e.target.closest('[data-cart-update] .qty-stepper__btn');
        if (stepperBtn) {
            const wrapper = stepperBtn.closest('[data-cart-update]');
            const itemId = wrapper.dataset.itemId;
            const valueEl = wrapper.querySelector('.qty-stepper__value');
            let qty = parseInt(valueEl.textContent, 10);
            qty = stepperBtn.dataset.action === 'increase' ? qty + 1 : qty - 1;
            if (qty < 0) qty = 0;

            fetch('/cart/' + itemId, {
                method: 'PATCH',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ quantity: qty }),
            })
                .then((res) => res.json())
                .then((data) => {
                    if (data.drawer) refreshDrawer(data.drawer);
                    updateCartCount(data.count ?? 0);
                });
            return;
        }

        const removeBtn = e.target.closest('[data-cart-remove]');
        if (removeBtn) {
            const itemId = removeBtn.dataset.itemId;
            fetch('/cart/' + itemId, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            })
                .then((res) => res.json())
                .then((data) => {
                    if (data.drawer) refreshDrawer(data.drawer);
                    updateCartCount(data.count ?? 0);
                });
        }
    });

    /* ---------------- Generic quantity stepper (product detail page) ---------------- */
    document.querySelectorAll('[data-qty-stepper]').forEach(function (stepper) {
        const input = stepper.querySelector('.qty-stepper__value');
        stepper.querySelectorAll('.qty-stepper__btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                let val = parseInt(input.value || '1', 10);
                const max = parseInt(input.max || '999', 10);
                val = btn.dataset.action === 'increase' ? Math.min(val + 1, max) : Math.max(val - 1, 1);
                input.value = val;
            });
        });
    });

    /* ---------------- Checkout: toggle "new address" fields ---------------- */
    document.querySelectorAll('[data-toggle-new-address]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            const fields = document.getElementById('new-address-fields');
            if (fields) fields.style.display = 'none';
            document.querySelectorAll('.address-card').forEach((c) => c.classList.remove('address-card--selected'));
            this.closest('.address-card')?.classList.add('address-card--selected');
        });
    });

    document.getElementById('show-new-address')?.addEventListener('click', function () {
        const fields = document.getElementById('new-address-fields');
        if (fields) fields.style.display = 'block';
        document.querySelectorAll('.address-card').forEach((c) => {
            c.classList.remove('address-card--selected');
            const radio = c.querySelector('input[type="radio"]');
            if (radio) radio.checked = false;
        });
    });

    /* ---------------- Auto-dismiss flash messages ---------------- */
    document.querySelectorAll('[data-autodismiss]').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity .3s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 300);
        }, 3500);
    });

    /* ---------------- Homepage hero banner slider ---------------- */
    const heroSlider = document.getElementById('hero-slider');
    if (heroSlider) {
        const slides = heroSlider.querySelectorAll('.hero-slide');
        const dots = heroSlider.querySelectorAll('.hero-slider__dot');
        let current = 0;

        function goToSlide(index) {
            slides.forEach((s, i) => s.classList.toggle('hero-slide--active', i === index));
            dots.forEach((d, i) => d.classList.toggle('hero-slider__dot--active', i === index));
            current = index;
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', () => goToSlide(parseInt(dot.dataset.slide, 10)));
        });

        if (slides.length > 1) {
            setInterval(() => goToSlide((current + 1) % slides.length), 5000);
        }
    }
});
