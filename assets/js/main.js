/**
 * Global Modal State Helper
 * Handles body scroll locking and layout shift prevention.
 */
function toggleModalState(isOpen) {
    const body = document.body;
    if (isOpen) {
        const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
        if (scrollbarWidth > 0) {
            body.style.paddingRight = `${scrollbarWidth}px`;
        }
        body.classList.add('modal-open');
    } else {
        body.classList.remove('modal-open');
        body.style.paddingRight = '';
    }
}

document.addEventListener('DOMContentLoaded', () => {

    // Basic Initializations
    initCart();
    initMiniCart();
    initGridSwitcher();
    initFilters();
    initAjaxFilters();
    initWishlist();
    initShare();
    initToasts();
    initVariationSwatches();
    initGalleryThumbs();
    initModalA11y();
    initInfiniteScroll();
    initQuantitySteppers();
    initProductGallerySwiper();
    initBuyNow();
    initCouponSection();
    initMobileMenu();
    initSearch();
    initBackToTop();
    initAccountDropdown();
    initAuthFlip();
    bindProductCardFlowbite();
    initRelatedProductsCarousel();
    initFrontPageCarousel();

});

/**
 * Mobile menu drawer toggle.
 */
function initMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    if (!menu) return;
    const overlay = menu.querySelector('.mobile-menu-overlay');
    const content = menu.querySelector('.mobile-menu-content');
    const toggle = document.getElementById('mobile-menu-toggle');
    const closeBtn = menu.querySelector('.mobile-menu-close');

    function open() {
        menu.classList.remove('pointer-events-none');
        overlay.classList.replace('opacity-0', 'opacity-100');
        content.classList.remove('-translate-x-full');
        if (toggle) toggle.setAttribute('aria-expanded', 'true');
        toggleModalState(true);
    }

    function close() {
        overlay.classList.replace('opacity-100', 'opacity-0');
        content.classList.add('-translate-x-full');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
        toggleModalState(false);
        setTimeout(() => menu.classList.add('pointer-events-none'), 300);
    }

    if (toggle) toggle.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', close);
    if (overlay) overlay.addEventListener('click', close);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !menu.classList.contains('pointer-events-none')) close();
    });
}

/**
 * Search overlay toggle.
 */
function initSearch() {
    const overlay = document.getElementById('search-overlay');
    if (!overlay) return;
    const toggle = document.getElementById('search-toggle');
    const closeBtn = document.getElementById('search-close');
    const input = overlay.querySelector('input[type="search"]');

    function open() {
        overlay.classList.add('active');
        overlay.classList.remove('pointer-events-none');
        overlay.classList.remove('opacity-0');
        overlay.classList.add('opacity-100');
        const content = overlay.querySelector('.search-content');
        if (content) {
            content.classList.remove('translate-y-4');
            content.classList.add('translate-y-0');
        }
        toggleModalState(true);
        setTimeout(() => input && input.focus(), 150);
    }
    function close() {
        overlay.classList.remove('active');
        overlay.classList.remove('opacity-100');
        overlay.classList.add('opacity-0');
        const content = overlay.querySelector('.search-content');
        if (content) {
            content.classList.remove('translate-y-0');
            content.classList.add('translate-y-4');
        }
        toggleModalState(false);
        setTimeout(() => {
            if (!overlay.classList.contains('active')) {
                overlay.classList.add('pointer-events-none');
            }
        }, 300);
    }

    if (toggle) toggle.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', close);
    const bg = overlay.querySelector('.search-overlay-bg');
    if (bg) bg.addEventListener('click', close);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && overlay.classList.contains('active')) close();
    });
}

/**
 * Account dropdown toggle for touch/mobile devices.
 */
function initAccountDropdown() {
    const container = document.getElementById('user-menu-dropdown');
    if (!container) return;
    const trigger = container.querySelector('a');
    const menu = container.querySelector('div');

    if (!trigger || !menu) return;

    trigger.addEventListener('click', (e) => {
        // Only prevent default on mobile/tablet where hover isn't reliable
        if (window.innerWidth < 1024) {
            e.preventDefault();
            menu.classList.toggle('visible');
            menu.classList.toggle('opacity-100');
            menu.classList.toggle('translate-y-0');
            menu.classList.toggle('invisible');
            menu.classList.toggle('opacity-0');
            menu.classList.toggle('translate-y-4');
        }
    });

    // Close when clicking outside
    document.addEventListener('click', (e) => {
        if (!container.contains(e.target) && window.innerWidth < 1024) {
            menu.classList.remove('visible', 'opacity-100', 'translate-y-0');
            menu.classList.add('invisible', 'opacity-0', 'translate-y-4');
        }
    });
}

/**
 * 3D Flip for Login/Register forms.
 */
function initAuthFlip() {
    const container = document.querySelector('.reta-flip-container');
    if (!container) return;

    const toRegister = document.querySelector('.reta-switch-to-register');
    const toLogin = document.querySelector('.reta-switch-to-login');

    if (toRegister) {
        toRegister.addEventListener('click', (e) => {
            e.preventDefault();
            container.classList.add('is-flipped');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    if (toLogin) {
        toLogin.addEventListener('click', (e) => {
            e.preventDefault();
            container.classList.remove('is-flipped');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Handle hash links if user comes from a specific link
    if (window.location.hash === '#register' && toRegister) {
        container.classList.add('is-flipped');
    }
}

/**
 * Back-to-top button — appears after scrolling 600px. Essential for infinite scroll pages.
 */
function initBackToTop() {
    const btn = document.createElement('button');
    btn.className = 'reta-back-to-top';
    btn.setAttribute('aria-label', 'Back to top');
    btn.innerHTML = '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>';
    document.body.appendChild(btn);

    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                btn.classList.toggle('visible', window.scrollY > 600);
                ticking = false;
            });
            ticking = true;
        }
    });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/**
 * Related Products Swiper initialization.
 */
function initRelatedProductsCarousel() {
    const swiperEl = document.querySelector('.related-products-swiper');
    if (!swiperEl) return;

    new Swiper('.related-products-swiper', {
        slidesPerView: 1.2,
        spaceBetween: 16,
        grabCursor: true,
        navigation: {
            nextEl: '.related-next',
            prevEl: '.related-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 2.2,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 24,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 24,
            }
        },
        on: {
            init: function () {
                // Ensure flowbite and other bindings work for clones if any (though we aren't looping)
                bindProductCardFlowbite();
            }
        }
    });
}

/**
 * Front Page Carousel & Reveals
 */
function initFrontPageCarousel() {
    // ── Scroll Reveal ──
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); }});
    }, { threshold:0.1, rootMargin:'0px 0px -40px 0px' });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));

    // ── Product Carousel (Swiper) ──
    if (typeof window.Swiper !== 'undefined' && document.querySelector('.fp-product-carousel')) {
        new window.Swiper('.fp-product-carousel', {
            slidesPerView: 1,
            spaceBetween: 24,
            grabCursor: true,
            pagination: {
                el: '.swiper-pagination-fp',
                clickable: true,
                bulletClass: 'swiper-pagination-bullet-fp',
                bulletActiveClass: 'swiper-pagination-bullet-active-fp',
                renderBullet: function (index, className) {
                    return '<button type="button" aria-label="Go to slide ' + (index + 1) + '" class="' + className + ' w-2.5 h-2.5 rounded-full transition-all duration-300"></button>';
                },
            },
            navigation: {
                nextEl: '.swiper-button-next-fp',
                prevEl: '.swiper-button-prev-fp',
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
            on: {
                init: function () {
                    setTimeout(function() {
                        if (typeof bindProductCardFlowbite === 'function') bindProductCardFlowbite();
                    }, 100);
                }
            }
        });
    }
}

/**
 * Unified AJAX coupon UI for cart + checkout pages. Same markup, same flow,
 * just with a `data-context` attribute on the wrapper that routes the JSON
 * payload to the right post-success refresh path:
 *   - cart:     swap the cart summary card in place
 *   - checkout: trigger update_checkout so WC's standard fragments
 *               (totals, payment, delivery methods, this section) refresh
 *
 * Endpoint + nonce + i18n strings are localised by
 * reta_localise_coupon_endpoint() — bail early if not present.
 */
function initCouponSection() {
    if (typeof window.retaCoupon === 'undefined') return;

    const i18n = window.retaCoupon.i18n || {};
    const $doc = jQuery(document);

    // Apply
    $doc.on('click', '.reta-coupon-apply', function (e) {
        e.preventDefault();
        const $btn = jQuery(this);
        if ($btn.prop('disabled')) return;

        const $section = $btn.closest('.reta-coupon-section');
        const context = $section.data('context') || 'cart';
        const $input = $section.find('.reta-coupon-input');
        const $msg = $section.find('.reta-coupon-message');
        const code = ($input.val() || '').trim();

        if (!code) {
            showCouponMsg($msg, i18n.enter_code || 'Please enter a coupon code.', 'error');
            $input.trigger('focus');
            return;
        }

        toggleCouponLoading($btn, true);
        clearCouponMsg($msg);

        jQuery.post(window.retaCoupon.ajax_url, {
            action: 'reta_apply_coupon',
            nonce: window.retaCoupon.nonce,
            coupon_code: code,
            context: context,
        }).done(function (res) {
            if (res && res.success) {
                handleCouponSuccess($section, context, res.data, 'success');
            } else {
                showCouponMsg($msg, (res && res.data && res.data.message) || (i18n.generic_apply || 'Coupon could not be applied.'), 'error');
            }
        }).fail(function () {
            showCouponMsg($msg, i18n.network_error || 'Network error. Please try again.', 'error');
        }).always(function () {
            toggleCouponLoading($btn, false);
        });
    });

    // Remove
    $doc.on('click', '.reta-coupon-remove', function (e) {
        e.preventDefault();
        const $btn = jQuery(this);
        if ($btn.prop('disabled')) return;

        const $section = $btn.closest('.reta-coupon-section');
        const context = $section.data('context') || 'cart';
        const $msg = $section.find('.reta-coupon-message');
        const code = $btn.closest('li[data-code]').data('code');

        if (!code) return;

        $btn.prop('disabled', true).addClass('opacity-60');
        clearCouponMsg($msg);

        jQuery.post(window.retaCoupon.ajax_url, {
            action: 'reta_remove_coupon',
            nonce: window.retaCoupon.nonce,
            coupon_code: code,
            context: context,
        }).done(function (res) {
            if (res && res.success) {
                handleCouponSuccess($section, context, res.data, 'success');
            } else {
                showCouponMsg($msg, (res && res.data && res.data.message) || (i18n.generic_rem || 'Could not remove coupon.'), 'error');
                $btn.prop('disabled', false).removeClass('opacity-60');
            }
        }).fail(function () {
            showCouponMsg($msg, i18n.network_error || 'Network error. Please try again.', 'error');
            $btn.prop('disabled', false).removeClass('opacity-60');
        });
    });

    // Enter key inside the coupon input applies the code (and never submits any
    // surrounding form — the cart form would otherwise trigger update_cart).
    $doc.on('keydown', '.reta-coupon-input', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            jQuery(this).closest('.reta-coupon-section').find('.reta-coupon-apply').trigger('click');
        }
    });

    function handleCouponSuccess($section, context, data, type) {
        // Swap the section in place (preserves any new applied-coupons list)
        if (data.section_html) {
            const $new = jQuery(data.section_html);
            $section.replaceWith($new);
            showCouponMsg($new.find('.reta-coupon-message'), data.message, type);
        }

        if (context === 'cart' && data.cart_summary_html) {
            jQuery('.reta-cart-summary-card').replaceWith(data.cart_summary_html);
        } else if (context === 'checkout') {
            jQuery(document.body).trigger('update_checkout');
        }
    }

    function showCouponMsg($msg, text, type) {
        if (!$msg || !$msg.length) return;
        $msg.removeClass('hidden text-green-600 text-red-600').addClass(type === 'success' ? 'text-green-600' : 'text-red-600').text(text);
    }

    function clearCouponMsg($msg) {
        if (!$msg || !$msg.length) return;
        $msg.removeClass('text-green-600 text-red-600').addClass('hidden').text('');
    }

    function toggleCouponLoading($btn, on) {
        $btn.prop('disabled', on);
        $btn.find('.reta-coupon-apply-text').toggleClass('hidden', on);
        $btn.find('.reta-coupon-spinner').toggleClass('hidden', !on);
    }
}

/**
 * Infinite scroll for the product grid.
 *
 * Uses IntersectionObserver on a sentinel element below the grid; falls back to
 * a Load More button (always visible) for keyboard users and as a manual trigger.
 * The "next page" URL is read directly from WC's pagination markup, so it inherits
 * any active filter / orderby / category context — no separate URL building needed.
 */
const infiniteScroll = {
    isLoading: false,
    nextUrl: null,
    observer: null,
};

function initInfiniteScroll() {
    refreshInfiniteScrollUI();
}

/**
 * Sets the infinite-scroll UI to match the current grid state. Idempotent —
 * called on page load AND after every AJAX filter change.
 */
function refreshInfiniteScrollUI() {
    // Tear down any prior observer (filter changes create a new sentinel element).
    if (infiniteScroll.observer) {
        infiniteScroll.observer.disconnect();
        infiniteScroll.observer = null;
    }
    infiniteScroll.isLoading = false;

    const $area = jQuery('.infinite-scroll-area');
    const $pagination = jQuery('.pagination-wrapper');
    if (!$area.length) {
        // Empty state or no products — nothing to do.
        infiniteScroll.nextUrl = null;
        return;
    }

    // Read next URL from WC's pagination, then hide the pagination block since JS is taking over.
    const $next = jQuery('.woocommerce-pagination a.next.page-numbers').first();
    infiniteScroll.nextUrl = $next.length ? $next.attr('href') : null;
    $pagination.addClass('hidden');

    if (!infiniteScroll.nextUrl) {
        // Single-page result. Hide the area entirely; nothing more to load.
        $area.removeClass('flex').addClass('hidden');
        return;
    }

    $area.removeClass('hidden').addClass('flex');
    $area.find('.load-more-btn').show();
    $area.find('.no-more-products').addClass('hidden');

    // Observe the sentinel.
    const sentinel = $area.find('.infinite-scroll-sentinel')[0];
    if (sentinel && 'IntersectionObserver' in window) {
        infiniteScroll.observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) loadMoreProducts();
            });
        }, { rootMargin: '200px 0px' }); // Start fetching slightly before the sentinel is visible.
        infiniteScroll.observer.observe(sentinel);
    }
}

/**
 * Fetch the next page and append its products to the grid.
 */
function loadMoreProducts() {
    if (infiniteScroll.isLoading || !infiniteScroll.nextUrl) return;
    infiniteScroll.isLoading = true;

    const $area = jQuery('.infinite-scroll-area');
    $area.find('.infinite-scroll-spinner').removeClass('hidden').addClass('flex');
    $area.find('.load-more-btn').prop('disabled', true).addClass('opacity-50 cursor-wait');

    jQuery.get(infiniteScroll.nextUrl).done((response) => {
        const $html = jQuery('<div>').html(response);

        // Append the new <li.product> items to the existing grid.
        const $newItems = $html.find('#shop-loop-container ul.products').children('li.product');
        const beforeCount = jQuery('#shop-loop-container ul.products li.product').length;
        if ($newItems.length) {
            jQuery('#shop-loop-container ul.products').append($newItems);
        }
        const afterCount = jQuery('#shop-loop-container ul.products li.product').length;

        // Per-product modals are no longer appended here. 
        // They are loaded via AJAX into the global modal.


        bindProductCardFlowbite();
        initVariationSwatches();
        initGalleryThumbs();
        initWishlist();

        // Update next URL from the response's pagination.
        const $newNext = $html.find('.woocommerce-pagination a.next.page-numbers').first();
        infiniteScroll.nextUrl = $newNext.length ? $newNext.attr('href') : null;

        // Announce to screen readers.
        const status = document.getElementById('infinite-scroll-status');
        if (status) {
            status.textContent = `Loaded ${afterCount - beforeCount} more products. Showing ${afterCount} total.`;
        }

        if (!infiniteScroll.nextUrl) {
            $area.find('.load-more-btn').hide();
            $area.find('.no-more-products').removeClass('hidden');
            if (infiniteScroll.observer) {
                infiniteScroll.observer.disconnect();
                infiniteScroll.observer = null;
            }
        }
    }).fail(() => {
        // Leave the next URL as-is so user can retry by clicking Load More.
        const status = document.getElementById('infinite-scroll-status');
        if (status) status.textContent = 'Failed to load more products. Please try again.';
    }).always(() => {
        infiniteScroll.isLoading = false;
        $area.find('.infinite-scroll-spinner').addClass('hidden').removeClass('flex');
        $area.find('.load-more-btn').prop('disabled', false).removeClass('opacity-50 cursor-wait');
    });
}

// Manual trigger via Load More button (delegated, survives AJAX re-renders).
jQuery(document).on('click', '.load-more-btn', function (e) {
    e.preventDefault();
    loadMoreProducts();
});

// Cart page +/- buttons. Update the input value, then fire 'change' so initCart()'s
// existing change-handler debounces and triggers the hidden update_cart submit.
jQuery(document).on('click', '.reta-cart-qty .reta-qty-decrement, .reta-cart-qty .reta-qty-increment', function () {
    const wrap = this.closest('.reta-cart-qty');
    if (!wrap) return;
    const input = wrap.querySelector('input.qty');
    if (!input) return;
    const isInc = this.classList.contains('reta-qty-increment');
    const min = parseInt(input.getAttribute('min'), 10);
    const max = parseInt(input.getAttribute('max'), 10);
    const cur = parseInt(input.value, 10) || (isNaN(min) ? 0 : min);
    let next = isInc ? cur + 1 : cur - 1;
    if (!isNaN(min) && next < min) next = min;
    if (!isNaN(max) && next > max) next = max;
    if (next !== cur) {
        input.value = next;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }
});

/**
 * Quantity steppers for the single-product page.
 * Wraps WC's <input type="number" class="qty"> with -/+ buttons styled per the design.
 */
function initQuantitySteppers() {
    // Target only .quantity inside .reta-product-form for now to avoid side effects elsewhere
    document.querySelectorAll('.reta-product-form .quantity').forEach((wrap) => {
        if (wrap.dataset.stepperInitialized === '1') return;
        const input = wrap.querySelector('input.qty');
        if (!input) return;
        wrap.dataset.stepperInitialized = '1';

        // Hide label if it exists inside the wrap (WooCommerce sometimes puts it there)
        const label = wrap.querySelector('label');
        if (label) label.classList.add('sr-only');

        const minusBtn = document.createElement('button');
        minusBtn.type = 'button';
        minusBtn.className = 'reta-qty-minus';
        minusBtn.setAttribute('aria-label', 'Decrease quantity');
        minusBtn.innerHTML = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/></svg>';

        const plusBtn = document.createElement('button');
        plusBtn.type = 'button';
        plusBtn.className = 'reta-qty-plus';
        plusBtn.setAttribute('aria-label', 'Increase quantity');
        plusBtn.innerHTML = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>';

        wrap.insertBefore(minusBtn, input);
        wrap.appendChild(plusBtn);

        const clamp = (n) => {
            const min = parseFloat(input.getAttribute('min')) || 1;
            const max = parseFloat(input.getAttribute('max'));
            if (n < min) return min;
            if (max && n > max) return max;
            return n;
        };

        minusBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const step = parseFloat(input.getAttribute('step')) || 1;
            const cur = parseFloat(input.value) || 1;
            const next = clamp(cur - step);
            if (next !== cur) {
                input.value = next;
                jQuery(input).trigger('change');
            }
        });
        plusBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const step = parseFloat(input.getAttribute('step')) || 1;
            const cur = parseFloat(input.value) || 0;
            const next = clamp(cur + step);
            if (next !== cur) {
                input.value = next;
                jQuery(input).trigger('change');
            }
        });
    });
}

/**
 * Single-product gallery: Swiper main + thumbnail pair.
 * Loaded from CDN only on product pages (see enqueue.php).
 */
function initProductGallerySwiper() {
    if (typeof window.Swiper === 'undefined') return;
    const mainEl = document.querySelector('.reta-product-gallery .product-prev');
    if (!mainEl || mainEl.dataset.swiperInitialized === '1') return;

    const thumbEl = document.querySelector('.reta-product-gallery .product-thumb');
    let thumbSwiper = null;
    if (thumbEl) {
        thumbSwiper = new window.Swiper(thumbEl, {
            spaceBetween: 12,
            slidesPerView: 4,
            freeMode: true,
            watchSlidesProgress: true,
        });
    }
    new window.Swiper(mainEl, {
        spaceBetween: 16,
        effect: 'fade',
        fadeEffect: { crossFade: true },
        thumbs: thumbSwiper ? { swiper: thumbSwiper } : undefined,
        navigation: {
            nextEl: mainEl.querySelector('.swiper-button-next'),
            prevEl: mainEl.querySelector('.swiper-button-prev'),
        },
    });
    mainEl.dataset.swiperInitialized = '1';
}

/**
 * Buy Now: submit the add-to-cart form with a flag so reta_buy_now_redirect()
 * sends the user straight to checkout after the product (and its variation) is added.
 *
 * Why we click the real Add-to-cart button instead of form.submit():
 *   WC reads $_REQUEST['add-to-cart'] from the SUBMIT BUTTON's name/value pair
 *   (button name="add-to-cart" value="<product_id>"). Calling form.submit() or
 *   requestSubmit() with no submitter omits that pair, so WC bails out before
 *   our redirect filter can fire. Triggering a real click on the button hands
 *   off to WC's own variation/quantity validation as well.
 */
function initBuyNow() {
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.reta-buy-now');
        if (!btn) return;
        e.preventDefault();

        const form = document.querySelector('.reta-product-form form.cart')
            || document.querySelector('form.cart');
        if (!form) return;

        let flag = form.querySelector('input[name="reta_buy_now"]');
        if (!flag) {
            flag = document.createElement('input');
            flag.type = 'hidden';
            flag.name = 'reta_buy_now';
            form.appendChild(flag);
        }
        flag.value = '1';

        const submitBtn = form.querySelector('button.single_add_to_cart_button[type="submit"], button[name="add-to-cart"][type="submit"], button.single_add_to_cart_button');
        if (submitBtn) {
            // .click() carries the button's name/value into the POST exactly like
            // a user click would, and lets WC's variations_form handler intercept
            // (it shows the "please select options" alert when needed).
            submitBtn.click();
        } else if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.submit();
        }
    });
}

/**
 * A11y workaround for Flowbite modals.
 *
 * Why: Flowbite sets aria-hidden="true" on a modal when it closes, but the
 * close button the user just clicked is inside that modal and still focused.
 * Chrome blocks this and logs a warning ("Blocked aria-hidden on an element
 * because its descendant retained focus").
 *
 * How: blur the button in the capture phase so focus moves off it before
 * Flowbite's bubble-phase click handler sets aria-hidden. Covers both
 * data-modal-toggle (filter modal) and data-modal-hide (quick-look modals).
 * Single document-level listener so it survives AJAX-injected DOM.
 */
function initModalA11y() {
    document.addEventListener('click', (e) => {
        const target = e.target;
        if (!target || typeof target.closest !== 'function') return;
        const btn = target.closest('[data-modal-hide], [data-modal-toggle]');
        if (btn && document.activeElement === btn) {
            btn.blur();
        }
    }, true);
}

/**
 * Initialize AJAX Add to Cart & Cart Update
 */
function initCart() {
    // Auto update cart when quantity changes in the cart page
    let timeout;
    jQuery(document.body).on('change', 'input.qty', function () {
        if (timeout !== undefined) {
            clearTimeout(timeout);
        }
        timeout = setTimeout(function () {
            jQuery('[name="update_cart"]').trigger('click');
        }, 500);
    });

    // Show loading state on the button when adding to cart
    jQuery(document).on('click', '.ajax_add_to_cart', function () {
        const $btn = jQuery(this);
        $btn.addClass('opacity-50 pointer-events-none');
        $btn.find('span').text('Adding...');
    });

    // After AJAX add to cart succeeds
    jQuery(document.body).on('added_to_cart', function (e, fragments, cart_hash, $btn) {
        // Restore button state for archive buttons
        if ($btn && $btn.length && $btn.hasClass('ajax_add_to_cart')) {
            $btn.removeClass('opacity-50 pointer-events-none');
            $btn.find('span').text('Added ✓');
            setTimeout(() => {
                $btn.find('span').text('Add to cart');
            }, 2000);
        }

        // Update cart fragments (header cart count, mini cart etc.)
        if (fragments) {
            jQuery.each(fragments, function (key, value) {
                jQuery(key).replaceWith(value);
            });
        }

        // Show a toast notification
        showToast('Product added to your cart!', 'success');
    });

    // AJAX Add to Cart for single product pages and quick look modal forms
    jQuery(document).on('submit', 'form.cart', function (e) {
        const $form = jQuery(this);
        
        // Skip if Buy Now button was clicked (let standard POST redirect to checkout)
        if ($form.find('input[name="reta_buy_now"]').val() === '1') {
            return;
        }

        // Skip for external/grouped products if redirect is expected
        if ($form.closest('.product').hasClass('product-type-external')) {
            return;
        }

        e.preventDefault();

        const $btn = $form.find('.single_add_to_cart_button');
        if ($btn.hasClass('loading')) return;

        $btn.addClass('loading opacity-50 pointer-events-none');
        const $btnText = $btn.find('span').length ? $btn.find('span') : $btn;
        const originalText = $btnText.text();
        $btnText.text('Adding...');

        // Serialize the form data
        const formData = $form.serializeArray();
        
        // Ensure we send the add-to-cart button's name and value in case it is a simple product form
        // WooCommerce uses the button value as the product ID if no product_id input exists.
        let hasProductId = false;
        let hasAddToCart = false;
        
        jQuery.each(formData, function (i, field) {
            if (field.name === 'product_id') hasProductId = true;
            if (field.name === 'add-to-cart') hasAddToCart = true;
        });
        
        if (!hasProductId && !hasAddToCart) {
            const btnVal = $btn.val();
            if (btnVal) {
                formData.push({ name: 'add-to-cart', value: btnVal });
            } else {
                // Try to find the product ID from input or wrapper
                const prodIdInput = $form.find('[name="product_id"]').val();
                if (prodIdInput) {
                    formData.push({ name: 'product_id', value: prodIdInput });
                }
            }
        }

        formData.push({ name: 'action', value: 'reta_add_to_cart' });
        formData.push({ name: 'nonce', value: reta_ajax.nonce });

        jQuery.ajax({
            url: reta_ajax.ajaxurl,
            type: 'POST',
            data: formData,
            success: function (response) {
                $btn.removeClass('loading opacity-50 pointer-events-none');
                
                if (response && response.error) {
                    $btnText.text(originalText);
                    showToast(response.message || 'Error adding product to cart.', 'error');
                } else {
                    $btnText.text('Added ✓');
                    setTimeout(() => {
                        $btnText.text(originalText);
                    }, 2000);

                    // Update fragments
                    if (response && response.fragments) {
                        jQuery.each(response.fragments, function (key, value) {
                            jQuery(key).replaceWith(value);
                        });
                    }

                    // Trigger WooCommerce's added_to_cart event (which opens mini-cart and updates UI)
                    jQuery(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $btn]);
                }
            },
            error: function () {
                $btn.removeClass('loading opacity-50 pointer-events-none');
                $btnText.text(originalText);
                showToast('Network error. Please try again.', 'error');
            }
        });
    });


    /**
     * Cart Synchronization & AJAX Handling
     */
    const refreshGlobalFragments = function () {
        // Trigger WC's own refresh first (if the script is active)
        jQuery(document.body).trigger('wc_fragment_refresh');

        // Manual fetch as a backup for pages like the Cart where WC might have fragments disabled
        jQuery.ajax({
            url: window.location.origin + '/?wc-ajax=get_refreshed_fragments',
            type: 'POST',
            success: function (data) {
                if (data && data.fragments) {
                    jQuery.each(data.fragments, function (key, value) {
                        jQuery(key).replaceWith(value);
                    });
                    // Trigger refreshed event for other scripts (like drawer logic)
                    jQuery(document.body).trigger('wc_fragments_refreshed');
                }
            }
        });

        jQuery(document.body).trigger('updated_wc_div');
    };

    const refreshCartPageContent = function () {
        const $wrapper = jQuery('#reta-cart-page-wrapper');
        if ($wrapper.length) {
            $wrapper.css({ opacity: 0.5, pointerEvents: 'none' });
            // Use load to surgically refresh the wrapper's inner content from the current page
            $wrapper.load(window.location.href + ' #reta-cart-page-wrapper > *', function () {
                jQuery('#reta-cart-page-wrapper').css({ opacity: 1, pointerEvents: 'auto' });
                initToasts();
            });
        }
    };

    // Sync from Mini-Cart to Cart Page
    jQuery(document.body).on('removed_from_cart added_to_cart updated_cart_totals', function (e) {
        // If the event didn't come from our own cart page AJAX, we refresh the wrapper
        if (!window.retaCartAJAXRunning) {
            refreshCartPageContent();
        }
    });

    // Handle AJAX removal on the cart page
    jQuery(document).on('click', '.woocommerce-cart-form .reta-remove-item', function (e) {
        e.preventDefault();
        const $btn = jQuery(this);
        const url = $btn.attr('href');

        if (!url || !jQuery('#reta-cart-page-wrapper').length) return;

        window.retaCartAJAXRunning = true;
        jQuery('#reta-cart-page-wrapper').css({ opacity: 0.5, pointerEvents: 'none' });

        jQuery.get(url, function () {
            // After removal, refresh the content
            refreshCartPageContent();
            // Notify WC and other scripts
            jQuery(document.body).trigger('removed_from_cart');
            refreshGlobalFragments();
        }).always(function () {
            window.retaCartAJAXRunning = false;
        }).fail(function () {
            window.location.reload();
        });
    });

    // Handle AJAX Cart Update (Form Submission/Quantity change)
    jQuery(document).on('submit', '.woocommerce-cart-form', function (e) {
        const $form = jQuery(this);
        const $wrapper = jQuery('#reta-cart-page-wrapper');

        if ($wrapper.length) {
            e.preventDefault();
            window.retaCartAJAXRunning = true;
            $wrapper.css({ opacity: 0.5, pointerEvents: 'none' });

            const formData = $form.serialize() + '&update_cart=' + jQuery('[name="update_cart"]').val();

            jQuery.post($form.attr('action'), formData, function () {
                // After update, refresh the content
                refreshCartPageContent();
                // Notify WC and other scripts
                jQuery(document.body).trigger('updated_cart_totals');
                refreshGlobalFragments();
            }).always(function () {
                window.retaCartAJAXRunning = false;
            }).fail(function () {
                window.location.reload();
            });
        }
    });
}

/**
 * Show a custom toast notification
 */
function showToast(message, type) {
    const colors = {
        success: { bg: 'bg-green-50', text: 'text-green-800', darkBg: 'dark:bg-gray-800', darkText: 'dark:text-green-400' },
        error: { bg: 'bg-red-50', text: 'text-red-800', darkBg: 'dark:bg-gray-800', darkText: 'dark:text-red-400' },
        info: { bg: 'bg-blue-50', text: 'text-blue-800', darkBg: 'dark:bg-gray-800', darkText: 'dark:text-blue-400' }
    };
    const c = colors[type] || colors.info;

    // Ensure a toast container exists
    let $wrapper = jQuery('.woocommerce-notices-wrapper');
    if (!$wrapper.length) {
        $wrapper = jQuery('<div class="woocommerce-notices-wrapper"></div>');
        jQuery('body').append($wrapper);
    }

    const $toast = jQuery(`
        <div class="woocommerce-message ${c.bg} ${c.text} ${c.darkBg} ${c.darkText} p-4 mb-0 text-sm rounded-lg font-medium border-0 outline-none shadow-xl pointer-events-auto animate-slide-up" role="alert">
            <div class="flex items-center">
                <svg class="flex-shrink-0 inline mr-3" width="16" height="16" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
                <div class="flex-grow">${message}</div>
            </div>
        </div>
    `);

    $wrapper.append($toast);

    // Auto dismiss after 4 seconds
    setTimeout(() => {
        $toast.addClass('transition-opacity duration-500 opacity-0');
        setTimeout(() => $toast.remove(), 500);
    }, 4000);
}

/**
 * Initialize Mini Cart Drawer Toggling
 */
function initMiniCart() {
    const drawer = document.getElementById('mini-cart-drawer');
    if (!drawer) return;

    const overlay = drawer.querySelector('.mini-cart-overlay');
    const content = drawer.querySelector('.mini-cart-content');
    const closeBtn = drawer.querySelector('.mini-cart-close');

    function openCart(e) {
        if (e) e.preventDefault();
        drawer.classList.remove('pointer-events-none');
        overlay.classList.remove('opacity-0');
        overlay.classList.add('opacity-100');
        content.classList.remove('translate-x-full');
        toggleModalState(true);
    }

    function closeCart() {
        overlay.classList.remove('opacity-100');
        overlay.classList.add('opacity-0');
        content.classList.add('translate-x-full');
        toggleModalState(false);

        // Wait for transition before removing pointer events
        setTimeout(() => {
            drawer.classList.add('pointer-events-none');
        }, 300);
    }

    // Toggle on header cart click
    jQuery(document).on('click', '.header-cart-link', openCart);

    // Close events
    if (closeBtn) closeBtn.addEventListener('click', closeCart);
    if (overlay) overlay.addEventListener('click', closeCart);

    // Auto open when product added to cart via AJAX
    jQuery(document.body).on('added_to_cart', function () {
        openCart();
    });
}

/**
 * Initialize Grid Switcher (list, 2, 3, 4, 6 columns)
 */
function initGridSwitcher() {
    const gridClasses = {
        'list': 'products list-view flex flex-col gap-4',
        '2': 'products grid grid-cols-1 sm:grid-cols-2 gap-4',
        '3': 'products grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4',
        '4': 'products grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4',
        '6': 'products grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-6 gap-4'
    };

    // Use event delegation so it works after AJAX DOM replacement
    jQuery(document).off('click', '.grid-switcher button').on('click', '.grid-switcher button', function (e) {
        e.preventDefault();

        const $btn = jQuery(this);
        const cols = $btn.data('grid');
        const productList = document.querySelector('ul.products');

        if (!productList) return;

        // Remove active classes
        jQuery('.grid-switcher button').removeClass('active text-primary bg-gray-50');

        // Add active class to clicked
        $btn.addClass('active text-primary bg-gray-50');

        // Update grid classes mapping
        if (gridClasses[cols]) {
            productList.className = gridClasses[cols];
        }

        // Small Tailwind transition
        productList.classList.add('transition-opacity', 'duration-300', 'opacity-0');
        setTimeout(() => {
            productList.classList.remove('opacity-0');
        }, 50);
    });
}

/**
 * Initialize Filter Sidebar Accordions
 */
function initFilters() {
    // Re-bindable accordion logic
    jQuery(document).off('click', '.accordion-trigger').on('click', '.accordion-trigger', function (e) {
        if (e.target.tagName.toLowerCase() === 'a') return; // let a tag click bubble up

        const icon = this.querySelector('span.toggle-icon');
        const subMenu = this.nextElementSibling;

        if (icon && subMenu && subMenu.classList.contains('sub-menu')) {
            if (subMenu.classList.contains('hidden')) {
                icon.innerText = '-';
                subMenu.classList.remove('hidden');
            } else {
                icon.innerText = '+';
                subMenu.classList.add('hidden');
            }
        }
    });
}

/**
 * Initialize AJAX Shop Filters & Sort
 */
function initAjaxFilters() {
    // Intercept all filter, sort, category, and pagination links via AJAX
    jQuery(document).on('click', '.filter-cat-link, .sort-link, .woocommerce-pagination a, a[href*="orderby="]', function (e) {
        e.preventDefault();
        const url = jQuery(this).attr('href');
        if (url) loadShopPage(url);
    });

    // Also handle the "Reset All" and active filter "x" buttons
    jQuery(document).on('click', '#filterModal a[href], .rounded-full a[href]', function (e) {
        // Only intercept shop-related links
        const href = jQuery(this).attr('href');
        if (href && (href.includes('/shop') || href.includes('product-category') || href.includes('orderby='))) {
            e.preventDefault();
            loadShopPage(href);
        }
    });
}

/**
 * Load Shop Page via AJAX
 */
function loadShopPage(url) {
    const $container = jQuery('#shop-loop-container');
    if (!$container.length) return;

    // Keep filter modal open during multi-select; user closes it manually via the X.

    // Close sort dropdown if open (it's outside the modal and is single-select)
    const sortDropdown = document.getElementById('dropdownSort1');
    if (sortDropdown && !sortDropdown.classList.contains('hidden')) {
        sortDropdown.classList.add('hidden');
    }

    // Remember current active grid mode
    const currentActiveGrid = jQuery('.grid-switcher button.active').data('grid');

    // Show loading state
    $container.css({ opacity: 0.4, pointerEvents: 'none', transition: 'opacity 0.2s' });

    // Update browser history
    window.history.pushState(null, '', url);

    jQuery.get(url, function (response) {
        const $html = jQuery('<div>').html(response);

        // Update product grid
        const $newProducts = $html.find('#shop-loop-container').html();
        if ($newProducts) {
            $container.html($newProducts);
        }

        // Quick Look modals live at body level (rendered via wp_footer), so they aren't
        // inside #shop-loop-container. Sync them from the response so triggers in the new
        // grid have a target to point at, and clean up old ones for products no longer visible.
        // Global Quick Look modal handles dynamic content via AJAX.


        // Surgically update the filter button (badge only) — keep the same DOM node so its
        // Flowbite modal-toggle handler persists. Replacing the button would orphan the binding.
        const $newOpenBtn = $html.find('[data-modal-target="filterModal"]').first();
        const $existingOpenBtn = jQuery('[data-modal-target="filterModal"]').first();
        if ($newOpenBtn.length && $existingOpenBtn.length) {
            $existingOpenBtn.html($newOpenBtn.html());
        }

        // Surgically update the sort button label — same DOM node so Flowbite dropdown handler persists.
        const $newSortBtn = $html.find('#sortDropdownButton1').first();
        if ($newSortBtn.length) {
            jQuery('#sortDropdownButton1').html($newSortBtn.html());
        }

        // Update sort dropdown menu items (active state). The menu div itself is the same DOM node.
        const $newSortMenu = $html.find('#dropdownSort1').first();
        if ($newSortMenu.length) {
            jQuery('#dropdownSort1').html($newSortMenu.html());
        }

        // Update active filter bar (no Flowbite components inside, safe to replace)
        const $newActiveBar = $html.find('#active-filters-bar');
        const $currentActiveBar = jQuery('#active-filters-bar');
        if ($newActiveBar.length) {
            if ($currentActiveBar.length) {
                $currentActiveBar.replaceWith($newActiveBar);
            } else {
                jQuery('#shop-loop-container').before($newActiveBar);
            }
        } else {
            $currentActiveBar.remove();
        }

        // Update filter modal body. Target by id so we don't accidentally hit the header
        // (which also has p-4 md:p-5) — that would destroy the close X button.
        const $newFilterBody = $html.find('#filterModalBody').first();
        if ($newFilterBody.length) {
            jQuery('#filterModalBody').html($newFilterBody.html());
        }

        // Intentionally NOT calling initFlowbite() here — every Flowbite-bound element
        // (modal open/close, sort dropdown trigger) is the same DOM node it was at page load,
        // so their handlers are still valid. Re-initing would double-bind them.

        // Re-apply grid mode
        if (currentActiveGrid) {
            setTimeout(() => {
                jQuery(`.grid-switcher button[data-grid="${currentActiveGrid}"]`).trigger('click');
            }, 50);
        }

        // Restore opacity
        $container.css({ opacity: 1, pointerEvents: 'auto' });

        // Scroll to top of shop
        jQuery('html, body').animate({ scrollTop: jQuery('#shop-loop-container').offset().top - 100 }, 300);

        // Re-init wishlist icons
        initWishlist();
        initGalleryThumbs();

        // Bind Flowbite Modal + Tooltip instances for the new product-card triggers
        // and Quick Look modals. We avoid the global initFlowbite() because it would
        // double-bind every existing modal-toggle / dropdown-toggle on the page.
        bindProductCardFlowbite();

        // Re-run variation-swatch conversion on the freshly inserted Quick Look modals.
        // Already-initialized forms set a data flag and are skipped.
        initVariationSwatches();

        // Reset infinite scroll for the new filter/sort context. The new grid markup
        // includes a fresh .infinite-scroll-area + pagination block to read from.
        refreshInfiniteScrollUI();

    }).fail(function () {
        window.location.href = url;
    });
}

// syncQuickLookModals is no longer needed with the global AJAX modal system.


/**
 * Manually instantiate Flowbite Modal + Tooltip on triggers inside the AJAX'd grid.
 * Idempotent via a data flag, so repeat calls don't stack handlers.
 */
function bindProductCardFlowbite() {
    const ModalCtor = window.Modal || (window.Flowbite && window.Flowbite.Modal);
    const TooltipCtor = window.Tooltip || (window.Flowbite && window.Flowbite.Tooltip);
    if (!ModalCtor || !TooltipCtor) return;

    const modalEl = document.getElementById('quickLookModal');
    if (!modalEl) return;

    // Use a singleton instance to prevent multiple instances/backdrops
    if (!window.retaQuickLookModalInstance) {
        const options = {
            placement: 'center',
            backdrop: 'dynamic',
            backdropClasses: 'bg-gray-900/50 dark:bg-gray-900/80 fixed inset-0 z-40',
            closable: true,
            onHide: () => {
                if (typeof toggleModalState === 'function') toggleModalState(false);
                // Force remove any leftover backdrops
                document.querySelectorAll('[modal-backdrop]').forEach(el => el.remove());
                document.body.classList.remove('overflow-hidden');
            },
            onShow: () => {
                if (typeof toggleModalState === 'function') toggleModalState(true);
            }
        };
        window.retaQuickLookModalInstance = new ModalCtor(modalEl, options);
    }
    const quickLookModal = window.retaQuickLookModalInstance;

    // Quick Look AJAX open triggers
    document.querySelectorAll('[data-quick-look-target="quickLookModal"]').forEach((triggerEl) => {
        if (triggerEl.dataset.flowbiteBound === '1') return;
        
        triggerEl.dataset.flowbiteBound = '1';
        triggerEl.addEventListener('click', (e) => {
            e.preventDefault();
            const productId = triggerEl.getAttribute('data-product-id');
            if (!productId) return;

            const contentContainer = document.getElementById('quickLookModalContent');
            const loader = document.getElementById('quickLookModalLoader');

            // Show loader, hide old content
            if (loader) loader.classList.remove('hidden');
            if (contentContainer) {
                contentContainer.classList.add('opacity-0');
            }

            // Ensure we don't have multiple backdrops before showing
            document.querySelectorAll('[modal-backdrop]').forEach(el => el.remove());

            // Open modal immediately so user sees loader
            quickLookModal.show();

            // Fetch product data
            jQuery.ajax({
                url: reta_ajax.ajaxurl,
                type: 'GET',
                data: {
                    action: 'reta_get_product_quick_look',
                    product_id: productId
                },
                success: (response) => {
                    if (response.success) {
                        if (contentContainer) {
                            contentContainer.innerHTML = response.data;
                            contentContainer.classList.remove('opacity-0');
                            
                            // Re-init components inside the modal
                            if (typeof initVariationSwatches === 'function') initVariationSwatches();
                            if (typeof initQuantitySteppers === 'function') initQuantitySteppers();
                            if (typeof initGalleryThumbs === 'function') initGalleryThumbs();
                            
                            // Variation swatches usually need to be triggered manually if they use wc-variation-form
                            const $form = jQuery(contentContainer).find('.variations_form');
                            if ($form.length && typeof jQuery.fn.wc_variation_form === 'function') {
                                $form.each(function() {
                                    jQuery(this).wc_variation_form();
                                });
                            }
                        }
                    } else {
                        if (contentContainer) contentContainer.innerHTML = '<div class="p-20 text-center"><p class="text-lg font-medium text-[var(--color-text-main)]">Failed to load product details.</p></div>';
                    }
                },
                error: () => {
                    if (contentContainer) contentContainer.innerHTML = '<div class="p-20 text-center"><p class="text-lg font-medium text-[var(--color-text-main)]">An error occurred while fetching product data.</p></div>';
                },
                complete: () => {
                    if (loader) loader.classList.add('hidden');
                }
            });
        });
    });

    // Close X button inside the global modal shell
    document.querySelectorAll('[data-quick-look-hide="quickLookModal"]').forEach((closeBtn) => {
        if (closeBtn.dataset.flowbiteBound === '1') return;
        closeBtn.dataset.flowbiteBound = '1';
        closeBtn.addEventListener('click', () => quickLookModal.hide());
    });

    // Tooltips inside product cards (Quick Look + Add to Favorites hovers)
    document.querySelectorAll('[data-tooltip-target]').forEach((triggerEl) => {
        if (triggerEl.dataset.flowbiteBound === '1') return;
        const targetId = triggerEl.getAttribute('data-tooltip-target');
        const tooltipEl = document.getElementById(targetId);
        if (!tooltipEl) return;
        triggerEl.dataset.flowbiteBound = '1';
        new TooltipCtor(tooltipEl, triggerEl);
    });
}

// Handle browser back/forward
jQuery(window).on('popstate', function () {
    loadShopPage(window.location.href);
});

/**
 * Initialize Wishlist (Local Storage Based)
 */
function initWishlist() {
    const wishlistKey = 'reta_wishlist';
    let wishlist = JSON.parse(localStorage.getItem(wishlistKey)) || [];

    function updateIcons() {
        document.querySelectorAll('.add-to-wishlist').forEach(btn => {
            const id = btn.dataset.productId;
            const icon = btn.querySelector('.heart-icon');
            if (!icon) return;

            if (wishlist.includes(id)) {
                icon.setAttribute('fill', 'currentColor');
                btn.classList.add('text-red-500');
                btn.classList.remove('text-gray-500', 'dark:text-gray-400');
            } else {
                icon.setAttribute('fill', 'none');
                btn.classList.remove('text-red-500');
                btn.classList.add('text-gray-500', 'dark:text-gray-400');
            }
        });
    }

    // Initial load
    updateIcons();

    // Re-bind click events
    jQuery(document).off('click', '.add-to-wishlist').on('click', '.add-to-wishlist', function (e) {
        e.preventDefault();
        const id = this.dataset.productId;
        if (!id) return;

        if (wishlist.includes(id)) {
            wishlist = wishlist.filter(item => item !== id);
        } else {
            wishlist.push(id);
        }

        localStorage.setItem(wishlistKey, JSON.stringify(wishlist));
        updateIcons();
    });
}

/**
 * Convert WooCommerce Variation Selects to Buttons.
 * Color attributes (slug or label contains "color"/"colour") render as circle swatches;
 * everything else renders as pill buttons.
 */
const RETA_COLOR_MAP = {
    red: '#EF4444', blue: '#3B82F6', green: '#10B981', yellow: '#FBBF24',
    orange: '#F97316', purple: '#8B5CF6', pink: '#EC4899', black: '#111827',
    white: '#FFFFFF', gray: '#6B7280', grey: '#6B7280', brown: '#92400E',
    indigo: '#6366F1', teal: '#14B8A6', cyan: '#06B6D4', emerald: '#10B981',
    rose: '#F43F5E', amber: '#F59E0B', lime: '#84CC16', violet: '#8B5CF6',
    sky: '#0EA5E9', slate: '#64748B', fuchsia: '#D946EF',
};

function retaResolveColorHex(slugOrLabel) {
    if (!slugOrLabel) return null;
    const key = String(slugOrLabel).toLowerCase().trim().replace(/-.*$/, '').replace(/\s.*$/, '');
    return RETA_COLOR_MAP[key] || null;
}

function initVariationSwatches() {
    jQuery('.variations_form').each(function () {
        const $form = jQuery(this);
        if ($form.data('swatches-initialized')) return;
        $form.data('swatches-initialized', true);

        // Hide standard clear button, we will manage its visibility differently
        const $resetBtn = $form.find('.reset_variations');
        $resetBtn.hide().addClass('mt-3 text-sm text-red-500 hover:text-red-700 font-medium transition-colors');

        const $selects = $form.find('table.variations select');

        $selects.each(function () {
            const $select = jQuery(this);
            const attrName = $select.data('attribute_name') || $select.attr('name') || '';
            const isColor = /colou?r/i.test(attrName);
            $select.hide();

            const wrapperClass = isColor
                ? 'variation-swatches reta-color-swatches flex flex-wrap items-center gap-3 md:gap-4 mt-2'
                : 'variation-swatches flex flex-wrap gap-2 mt-2';
            const $wrapper = jQuery('<div></div>').addClass(wrapperClass);
            $select.after($wrapper);

            buildButtons($select, $wrapper, isColor);

            $select.on('change', function () {
                updateButtonStates($select, $wrapper, isColor);
                if ($form.find('.reset_variations').css('visibility') !== 'hidden' && $form.find('.reset_variations').is(':visible') === false) {
                    $form.find('.reset_variations').show();
                } else if ($form.find('.reset_variations').css('visibility') === 'hidden') {
                    $form.find('.reset_variations').hide();
                }
            });

            $form.on('woocommerce_update_variation_values', function () {
                buildButtons($select, $wrapper, isColor);
            });
        });

        $form.on('click', '.reset_variations', function () {
            setTimeout(() => {
                $selects.each(function () {
                    const $sel = jQuery(this);
                    const attrName = $sel.data('attribute_name') || $sel.attr('name') || '';
                    updateButtonStates($sel, $sel.next('.variation-swatches'), /colou?r/i.test(attrName));
                });
                jQuery(this).hide();
            }, 10);
        });

        function buildButtons($select, $wrapper, isColor) {
            $wrapper.empty();
            $select.find('option').each(function () {
                const $opt = jQuery(this);
                const val = $opt.attr('value');
                const text = $opt.text();
                if (!val) return;

                const isDisabled = $opt.hasClass('disabled') || $opt.is(':disabled');

                if (isColor) {
                    const hex = retaResolveColorHex(val) || retaResolveColorHex(text) || '#9CA3AF';
                    const $btn = jQuery('<button type="button"></button>')
                        .data('value', val)
                        .attr('aria-label', text)
                        .attr('title', text)
                        .addClass('reta-color-swatch p-2.5 border-2 rounded-full transition-all duration-200 outline-none focus:ring-2 focus:ring-primary-300')
                        .append(jQuery('<span></span>').addClass('block w-5 h-5 rounded-full').css('background-color', hex));

                    if (isDisabled) {
                        $btn.addClass('opacity-40 cursor-not-allowed border-gray-200').prop('disabled', true);
                    } else {
                        if ($select.val() === val) {
                            $btn.addClass('border-primary-600 dark:border-primary-400');
                        } else {
                            $btn.addClass('border-gray-200 hover:border-primary-400 dark:border-gray-700');
                        }
                        $btn.on('click', function (e) {
                            e.preventDefault();
                            $select.val(val).trigger('change');
                        });
                    }
                    $wrapper.append($btn);
                    return;
                }

                const $btn = jQuery('<button type="button"></button>')
                    .text(text)
                    .data('value', val)
                    .addClass('variation-swatch px-4 py-2 text-sm font-semibold rounded-lg border transition-all duration-200 outline-none focus:ring-2 focus:ring-primary-300 dark:focus:ring-primary-700');

                if (isDisabled) {
                    $btn.addClass('opacity-40 cursor-not-allowed border-gray-200 text-gray-400 bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-500')
                        .prop('disabled', true);
                } else {
                    if ($select.val() === val) {
                        $btn.addClass('border-primary-600 bg-primary-600 text-white shadow-sm dark:border-primary-500 dark:bg-primary-500');
                    } else {
                        $btn.addClass('border-gray-300 bg-white text-gray-700 hover:border-primary-400 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:border-primary-500 dark:hover:bg-gray-700');
                    }
                    $btn.on('click', function (e) {
                        e.preventDefault();
                        $select.val(val).trigger('change');
                    });
                }
                $wrapper.append($btn);
            });
        }

        function updateButtonStates($select, $wrapper, isColor) {
            const currentVal = $select.val();
            $wrapper.find('button').each(function () {
                const $btn = jQuery(this);
                if ($btn.prop('disabled')) return;

                if (isColor) {
                    if ($btn.data('value') === currentVal) {
                        $btn.removeClass('border-gray-200 hover:border-primary-400 dark:border-gray-700')
                            .addClass('border-primary-600 dark:border-primary-400');
                    } else {
                        $btn.removeClass('border-primary-600 dark:border-primary-400')
                            .addClass('border-gray-200 hover:border-primary-400 dark:border-gray-700');
                    }
                    return;
                }

                if ($btn.data('value') === currentVal) {
                    $btn.removeClass('border-gray-300 bg-white text-gray-700 hover:border-primary-400 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:border-primary-500 dark:hover:bg-gray-700')
                        .addClass('border-primary-600 bg-primary-600 text-white shadow-sm dark:border-primary-500 dark:bg-primary-500');
                } else {
                    $btn.removeClass('border-primary-600 bg-primary-600 text-white shadow-sm dark:border-primary-500 dark:bg-primary-500')
                        .addClass('border-gray-300 bg-white text-gray-700 hover:border-primary-400 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:border-primary-500 dark:hover:bg-gray-700');
                }
            });
        }
    });
}

/**
 * Initialize Auto-dismissing Toast Notifications
 */
function initToasts() {
    const notices = document.querySelectorAll('.woocommerce-message, .woocommerce-error, .woocommerce-info');
    notices.forEach(notice => {
        // Skip if already processed
        if (notice.dataset.toastProcessed) return;
        notice.dataset.toastProcessed = 'true';

        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            notice.classList.add('transition-opacity', 'duration-500', 'opacity-0');
            setTimeout(() => {
                notice.remove();
            }, 500);
        }, 5000);
    });
}

// Hook into WooCommerce AJAX events to process new toasts
jQuery(document.body).on('added_to_cart updated_wc_div applied_coupon removed_coupon', function () {
    setTimeout(initToasts, 100);
});

/**
 * Highlight active gallery thumbnail on scroll
 */
function initGalleryThumbs() {
    document.querySelectorAll('[id^="ql-slider-"]').forEach(slider => {
        const thumbContainer = slider.closest('.flex.flex-col')?.querySelector('.flex.gap-2');
        if (!thumbContainer) return;

        const thumbs = thumbContainer.querySelectorAll('button');
        let debounce;

        slider.addEventListener('scroll', () => {
            clearTimeout(debounce);
            debounce = setTimeout(() => {
                const index = Math.round(slider.scrollLeft / slider.clientWidth);
                thumbs.forEach((thumb, i) => {
                    if (i === index) {
                        thumb.classList.add('border-primary-500', 'ring-1', 'ring-primary-300');
                        thumb.classList.remove('border-transparent');
                    } else {
                        thumb.classList.remove('border-primary-500', 'ring-1', 'ring-primary-300');
                        thumb.classList.add('border-transparent');
                    }
                });
            }, 50);
        });
    });
}

/**
 * Wishlist functionality
 */
function initWishlist() {
    const $doc = jQuery(document);

    // Handle Add/Remove click
    $doc.on('click', '.reta-wishlist-btn', function (e) {
        e.preventDefault();
        const $btn = jQuery(this);
        const productId = $btn.data('product-id');
        const nonce = $btn.data('nonce');
        const isRemove = $btn.hasClass('active');

        if ($btn.hasClass('loading')) return;
        $btn.addClass('loading');

        const action = isRemove ? 'reta_remove_from_wishlist' : 'reta_add_to_wishlist';

        jQuery.ajax({
            url: reta_ajax.ajaxurl,
            type: 'POST',
            data: {
                action: action,
                product_id: productId,
                nonce: nonce
            },
            success: function (response) {
                $btn.removeClass('loading');
                if (response.success) {
                    // Update all buttons for this product
                    const $allBtns = jQuery(`.reta-wishlist-btn[data-product-id="${productId}"]`);
                    if (isRemove) {
                        $allBtns.removeClass('active');
                        $allBtns.find('svg').attr('fill', 'none');
                        $allBtns.find('svg').removeClass('text-red-500').addClass('text-muted');
                        showToast('Product removed from wishlist', 'info');
                    } else {
                        $allBtns.addClass('active');
                        $allBtns.find('svg').attr('fill', 'currentColor');
                        $allBtns.find('svg').removeClass('text-muted').addClass('text-red-500');
                        showToast('Product added to wishlist!', 'success');
                    }

                    // Update count in header
                    jQuery('.wishlist-count').text(response.data.count);

                    // If we are on the wishlist page, refresh content regardless of add/remove
                    // to ensure the grid stays in sync with the latest data.
                    if (jQuery('#reta-wishlist-content').length) {
                        refreshWishlistPage();
                    }
                }
            },
            error: function () {
                $btn.removeClass('loading');
                showToast('Something went wrong', 'error');
            }
        });
    });

    function refreshWishlistPage() {
        const $content = jQuery('#reta-wishlist-content');
        if (!$content.length) return;

        $content.addClass('opacity-50 pointer-events-none');

        // Reload content via load()
        // We add a timestamp to prevent caching issues
        const refreshUrl = window.location.href.split('#')[0];
        const ajaxUrl = refreshUrl + (refreshUrl.indexOf('?') !== -1 ? '&' : '?') + 't=' + Date.now();

        $content.load(ajaxUrl + ' #reta-wishlist-content > *', function (responseText, status, xhr) {
            $content.removeClass('opacity-50 pointer-events-none');

            if (status === "error") {
                console.error("Wishlist refresh failed:", xhr.status, xhr.statusText);
                return;
            }

            // Re-bind interactions for the new elements
            if (typeof bindProductCardFlowbite === 'function') {
                bindProductCardFlowbite();
            }

            // Re-init any other necessary UI components
            if (typeof initToasts === 'function') {
                initToasts();
            }
        });
    }
}

/**
 * Product Share Functionality
 */
function initShare() {
    const $doc = jQuery(document);

    // Opening the modal
    $doc.on('click', '.reta-share-btn', function (e) {
        e.preventDefault();
        const modal = document.getElementById('reta-share-modal');
        if (!modal) return;

        const $btn = jQuery(this);
        const url = $btn.data('product-url');
        const title = $btn.data('product-title');

        // Update modal content
        const $urlInput = jQuery('#reta-share-url');
        if ($urlInput.length) {
            $urlInput.val(url);
        }

        // Update social links
        modal.querySelectorAll('.reta-share-link').forEach(link => {
            const type = link.dataset.type;
            let shareUrl = '';
            switch (type) {
                case 'facebook':
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
                    break;
                case 'twitter':
                    shareUrl = `https://twitter.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(url)}`;
                    break;
                case 'whatsapp':
                    shareUrl = `https://api.whatsapp.com/send?text=${encodeURIComponent(title + ' ' + url)}`;
                    break;
                case 'email':
                    shareUrl = `mailto:?subject=${encodeURIComponent(title)}&body=${encodeURIComponent(url)}`;
                    break;
            }
            link.href = shareUrl;
        });

        // Show modal
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        toggleModalState(true);
    });

    // Closing the modal (Delegated)
    $doc.on('click', '[data-share-modal-close]', function (e) {
        const modal = document.getElementById('reta-share-modal');
        if (!modal) return;
        
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        toggleModalState(false);
    });

    // Copy Link functionality
    $doc.on('click', '#reta-copy-link', function () {
        const $btn = jQuery(this);
        const $urlInput = jQuery('#reta-share-url');
        const url = $urlInput.val();
        if (!url) return;

        function updateBtnSuccess() {
            const originalText = $btn.text();
            $btn.text('Copied!');
            $btn.addClass('bg-green-600').removeClass('bg-primary-600');
            if (typeof showToast === 'function') {
                showToast('Link copied to clipboard!', 'success');
            }
            setTimeout(() => {
                $btn.text(originalText);
                $btn.removeClass('bg-green-600').addClass('bg-primary-600');
            }, 2000);
        }

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(updateBtnSuccess).catch(err => {
                fallbackCopy();
            });
        } else {
            fallbackCopy();
        }

        function fallbackCopy() {
            const textArea = document.createElement("textarea");
            textArea.value = url;
            textArea.style.position = "fixed";
            textArea.style.left = "-999999px";
            textArea.style.top = "-999999px";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                updateBtnSuccess();
            } catch (err) {
                if (typeof showToast === 'function') {
                    showToast('Failed to copy link', 'error');
                }
            }
            document.body.removeChild(textArea);
        }
    });
}
