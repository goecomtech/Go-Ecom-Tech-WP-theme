/* GoEcom Tech — AJAX add to cart + Quick Checkout (inline) v1.14.0 */
(function () {
    'use strict';
    if (typeof window.GoEcomCart === 'undefined') return;

    // ---------- Tracking helpers (GA4 dataLayer + Meta Pixel + custom events) ----------
    var TRACK = {
        fired: { add_to_cart: false, begin_checkout: false },
        uid: function () {
            return 'ge_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 10);
        },
        ensureDL: function () { window.dataLayer = window.dataLayer || []; return window.dataLayer; },
        push: function (payload) { try { this.ensureDL().push(payload); } catch (e) {} },
        fbq: function (event, params, opts) {
            if (typeof window.fbq === 'function') {
                try { window.fbq('track', event, params || {}, opts || {}); } catch (e) {}
            }
        },
        dispatch: function (name, detail) {
            try {
                document.dispatchEvent(new CustomEvent(name, { detail: detail }));
                document.dispatchEvent(new CustomEvent('goecom:' + name, { detail: detail }));
            } catch (e) {}
        },
        buildItems: function (t) {
            if (!t || !t.items) return [];
            return t.items.map(function (it) {
                return {
                    item_id: String(it.item_id),
                    item_name: it.item_name,
                    item_brand: 'GoEcom Tech',
                    item_category: it.item_category || '',
                    price: Number(it.price) || 0,
                    quantity: Number(it.quantity) || 1
                };
            });
        },
        buildContents: function (t) {
            if (!t || !t.items) return [];
            return t.items.map(function (it) {
                return { id: String(it.item_id), quantity: Number(it.quantity) || 1, item_price: Number(it.price) || 0 };
            });
        },
        addToCart: function (t, force) {
            if (!t) return;
            if (this.fired.add_to_cart && !force) return;
            this.fired.add_to_cart = true;
            var items = this.buildItems(t);
            var ids = items.map(function (i) { return i.item_id; });
            var eid = this.uid();
            this.push({ ecommerce: null });
            this.push({ event: 'add_to_cart', ecommerce: { currency: t.currency, value: t.value, items: items }, event_id: eid });
            this.fbq('AddToCart', {
                content_type: 'product', content_ids: ids, contents: this.buildContents(t),
                currency: t.currency, value: t.value, num_items: t.num_items
            }, { eventID: eid });
            this.dispatch('add_to_cart', { tracking: t, event_id: eid });
        },
        beginCheckout: function (t, force) {
            if (!t) return;
            if (this.fired.begin_checkout && !force) return;
            this.fired.begin_checkout = true;
            var items = this.buildItems(t);
            var ids = items.map(function (i) { return i.item_id; });
            var eid = this.uid();
            this.push({ ecommerce: null });
            this.push({ event: 'begin_checkout', ecommerce: { currency: t.currency, value: t.value, items: items }, event_id: eid });
            this.fbq('InitiateCheckout', {
                content_type: 'product', content_ids: ids, contents: this.buildContents(t),
                currency: t.currency, value: t.value, num_items: t.num_items
            }, { eventID: eid });
            this.dispatch('begin_checkout', { tracking: t, event_id: eid });
        },
        addShippingInfo: function (t) {
            if (!t) return;
            var items = this.buildItems(t);
            var eid = this.uid();
            this.push({ ecommerce: null });
            this.push({ event: 'add_shipping_info', ecommerce: { currency: t.currency, value: t.value, items: items }, event_id: eid });
            this.dispatch('add_shipping_info', { tracking: t, event_id: eid });
        }
    };
    window.GoEcomTrack = TRACK;

    var modal = document.querySelector('[data-ge-quick-modal]');

    function toast(msg, type) {
        var t = document.createElement('div');
        t.className = 'ge-toast' + (type === 'error' ? ' ge-toast--error' : '');
        t.textContent = msg;
        document.body.appendChild(t);
        requestAnimationFrame(function () { t.classList.add('is-visible'); });
        setTimeout(function () {
            t.classList.remove('is-visible');
            setTimeout(function () { t.remove(); }, 250);
        }, 2400);
    }

    function updateCartCount(n) {
        document.querySelectorAll('[data-ge-cart-count]').forEach(function (el) {
            el.textContent = n;
        });
    }

    function refreshNonce(res) {
        if (res && res.data && res.data.nonce && window.GoEcomCart) {
            window.GoEcomCart.nonce = res.data.nonce;
        }
    }

    function findCartForm(btn) {
        return (btn && btn.closest('form.cart')) || document.querySelector('form.cart');
    }

    function readProductId(btn, form) {
        var id = parseInt(btn.getAttribute('data-product-id') || btn.getAttribute('data-product_id'), 10);
        if (!id && form) {
            var addToCartInput = form.querySelector('input[name="add-to-cart"], button[name="add-to-cart"]');
            if (addToCartInput && addToCartInput.value) id = parseInt(addToCartInput.value, 10);
        }
        return id || 0;
    }

    function buildCheckoutPostData(form) {
        var params = new URLSearchParams();
        try {
            new FormData(form).forEach(function (value, name) {
                if (!name || name === 'action' || name === 'nonce') return;
                params.append(name, value);
            });
        } catch (e) {}
        return params;
    }

    function notifyWooCheckoutReview(form) {
        if (!form || !window.GoEcomCart || !window.GoEcomCart.wc_ajax_url || !window.GoEcomCart.update_order_review_nonce) return;
        var postData = buildCheckoutPostData(form).toString();
        if (!postData) return;
        var body = new URLSearchParams();
        body.append('security', window.GoEcomCart.update_order_review_nonce);
        body.append('post_data', postData);
        try {
            fetch(window.GoEcomCart.wc_ajax_url.replace('%%endpoint%%', 'update_order_review'), {
                method: 'POST',
                body: body,
                credentials: 'same-origin'
            }).catch(function () {});
        } catch (e) {}
    }

    function captureAbandonedFromModal() {
        if (!modal) return;
        var form = modal.querySelector('[data-ge-quick-form]');
        if (!form || !window.GoEcomCart || !window.GoEcomCart.ajax_url) return;
        var params = buildCheckoutPostData(form);
        var identityKeys = ['billing_email', 'billing_phone', 'billing_first_name', 'billing_last_name'];
        var hasIdentity = false;
        for (var i = 0; i < identityKeys.length; i++) {
            var v = params.get(identityKeys[i]);
            if (v && String(v).trim().length > 1) { hasIdentity = true; break; }
        }
        if (!hasIdentity) return;
        notifyWooCheckoutReview(form);
        params.append('action', 'goecom_capture_abandoned');
        params.append('nonce', window.GoEcomCart.nonce || '');
        params.append('post_data', buildCheckoutPostData(form).toString());
        try {
            if (navigator.sendBeacon) {
                var sent = navigator.sendBeacon(window.GoEcomCart.ajax_url, params);
                if (sent) return;
            }
            fetch(window.GoEcomCart.ajax_url, {
                method: 'POST',
                body: params,
                credentials: 'same-origin'
            }).catch(function () {});
        } catch (e) {}
    }

    function closeQuickModal() {
        if (!modal) return;
        captureAbandonedFromModal();
        modal.classList.remove('is-open');
        setTimeout(function () { modal.setAttribute('hidden', 'hidden'); }, 200);
        document.documentElement.classList.remove('ge-modal-open');
    }

    function renderTotals(data) {
        if (!modal || !data) return;
        // Cache latest tracking payload so fallback fires can use it
        if (data.tracking) window.__geLastTracking = data.tracking;
        var totalsEl = modal.querySelector('[data-ge-quick-totals]');
        if (totalsEl && data.totals) {
            totalsEl.innerHTML = data.totals.map(function (t) {
                var cls = [];
                if (t.is_total) cls.push('is-total');
                if (t.is_discount) cls.push('is-discount');
                return '<li class="' + cls.join(' ') + '"><span>' + t.label + '</span><strong>' + t.value + '</strong></li>';
            }).join('');
        }
        // Sync product summary from primary item
        if (data.primary) {
            var p = data.primary;
            var titleEl = modal.querySelector('[data-ge-quick-title]');
            var priceEl = modal.querySelector('[data-ge-quick-price]');
            var regEl   = modal.querySelector('[data-ge-quick-regular]');
            var qtyEl   = modal.querySelector('[data-ge-quick-qty]');
            var imgEl   = modal.querySelector('[data-ge-quick-image]');
            if (titleEl) titleEl.textContent = p.title || '';
            if (priceEl) priceEl.textContent = p.price || '';
            if (regEl)   { if (p.regular) { regEl.textContent = p.regular; regEl.hidden = false; } else { regEl.hidden = true; } }
            if (qtyEl)   qtyEl.textContent = p.qty || 1;
            if (imgEl && p.image) { imgEl.src = p.image; imgEl.alt = p.title || ''; }
        }
        // Render shipping methods
        renderShipping(data);
    }

    function renderShipping(data) {
        if (!modal) return;
        var section = modal.querySelector('[data-ge-shipping-section]');
        var list    = modal.querySelector('[data-ge-shipping-methods]');
        if (!section || !list) return;
        if (!data || !data.needs_shipping) {
            section.hidden = true;
            return;
        }
        section.hidden = false;
        var methods = (data.shipping_methods || []);
        if (!methods.length) {
            list.innerHTML = '<p class="ge-qf-shipping-empty">' + ((window.GoEcomCart.i18n && window.GoEcomCart.i18n.no_shipping) || 'Enter your address to see shipping options.') + '</p>';
            return;
        }
        var anyChosen = methods.some(function (m) { return m.chosen; });
        list.innerHTML = methods.map(function (m, i) {
            var checked = m.chosen || (!anyChosen && i === 0) ? 'checked' : '';
            return '<label class="ge-qf-ship-opt">' +
                '<input type="radio" name="shipping_method" value="' + m.id + '" ' + checked + '>' +
                '<span class="ge-qf-ship-card"><strong>' + m.label + '</strong><span class="ge-qf-ship-cost">' + m.cost + '</span></span>' +
                '</label>';
        }).join('');
    }

    // Debounced shipping recalculation when address fields change
    var shipTimer = null;
    function scheduleShippingRecalc(extra) {
        if (!modal) return;
        clearTimeout(shipTimer);
        shipTimer = setTimeout(function () { recalcShipping(extra); }, 350);
    }
    function recalcShipping(extra) {
        if (!modal) return;
        var form = modal.querySelector('[data-ge-quick-form]');
        if (!form) return;
        var fd = new FormData(form);
        fd.append('action', 'goecom_calc_shipping');
        fd.append('nonce', window.GoEcomCart.nonce);
        if (extra && extra.shipping_method) fd.set('shipping_method', extra.shipping_method);
        var list = modal.querySelector('[data-ge-shipping-methods]');
        if (list) list.style.opacity = '.55';
        fetch(window.GoEcomCart.ajax_url, { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (res) { if (res && res.data) renderTotals(res.data); })
            .finally(function () { if (list) list.style.opacity = ''; });
    }

    // Recalculate shipping when address-affecting fields change
    document.addEventListener('change', function (e) {
        if (!modal || !modal.contains(e.target)) return;
        var name = e.target.name || '';
        if (e.target.matches('[name="shipping_method"]')) {
            recalcShipping({ shipping_method: e.target.value });
            return;
        }
        if (/^billing_(country|state|city|postcode|address_1|address_2)$/.test(name)) {
            scheduleShippingRecalc();
        }
    });

    function openQuickModal(btn, res) {
        if (!modal) {
            if (res && res.data && res.data.checkout_url) window.location.href = res.data.checkout_url;
            return;
        }

        // Initial render from button data attrs (before server response is rendered)
        var title   = btn ? (btn.getAttribute('data-product-title') || '') : '';
        var price   = btn ? (btn.getAttribute('data-product-price') || '') : '';
        var regular = btn ? (btn.getAttribute('data-product-regular') || '') : '';
        var image   = btn ? (btn.getAttribute('data-product-image') || '') : '';
        var titleEl = modal.querySelector('[data-ge-quick-title]');
        var priceEl = modal.querySelector('[data-ge-quick-price]');
        var regEl   = modal.querySelector('[data-ge-quick-regular]');
        var imageEl = modal.querySelector('[data-ge-quick-image]');

        if (titleEl) titleEl.textContent = title;
        if (priceEl) priceEl.textContent = price;
        if (regEl)   { if (regular) { regEl.textContent = regular; regEl.hidden = false; } else { regEl.hidden = true; } }
        if (imageEl && image) { imageEl.src = image; imageEl.alt = title; }

        if (res && res.data) renderTotals(res.data);

        // Reset coupon UI
        var cmsg = modal.querySelector('[data-ge-coupon-msg]');
        if (cmsg) { cmsg.hidden = true; cmsg.textContent = ''; }
        var cinp = modal.querySelector('[data-ge-coupon-input]');
        if (cinp) cinp.value = '';

        modal.removeAttribute('hidden');
        document.documentElement.classList.add('ge-modal-open');
        requestAnimationFrame(function () { modal.classList.add('is-open'); });

        var first = modal.querySelector('input[name="billing_first_name"]');
        if (first) setTimeout(function () { first.focus(); }, 200);
    }

    // ---- Add to cart / Order Now click handler ----
    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-ge-quick-close]')) {
            e.preventDefault();
            closeQuickModal();
            return;
        }

        // Coupon apply
        var couponBtn = e.target.closest('[data-ge-coupon-apply]');
        if (couponBtn) {
            e.preventDefault();
            var input = modal.querySelector('[data-ge-coupon-input]');
            var msg = modal.querySelector('[data-ge-coupon-msg]');
            if (!input || !input.value.trim()) return;
            var fd = new FormData();
            fd.append('action', 'goecom_apply_coupon');
            fd.append('nonce', window.GoEcomCart.nonce);
            fd.append('coupon', input.value.trim());
            couponBtn.disabled = true;
            fetch(window.GoEcomCart.ajax_url, { method: 'POST', body: fd, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (msg) msg.hidden = false;
                    if (res && res.success) {
                        if (msg) { msg.textContent = res.data.message || 'Applied'; msg.className = 'ge-quick-coupon-msg is-success'; }
                        renderTotals(res.data);
                    } else {
                        if (msg) { msg.textContent = (res && res.data && res.data.message) || 'Invalid coupon'; msg.className = 'ge-quick-coupon-msg is-error'; }
                        if (res && res.data) renderTotals(res.data);
                    }
                })
                .finally(function () { couponBtn.disabled = false; });
            return;
        }

        var btn = e.target.closest('.ge-add-to-cart, [data-ge-buy-now], [data-ge-order-now], .single_add_to_cart_button');
        if (!btn) return;
        var form = findCartForm(btn);
        var id = readProductId(btn, form);
        if (!id) return;
        e.preventDefault();

        var isOrderNow = btn.hasAttribute('data-ge-order-now');
        var original = btn.textContent;
        var quantity = '1';
        var variationId = '';
        if (form) {
            var qtyInput = form.querySelector('input.qty');
            var variationInput = form.querySelector('input[name="variation_id"]');
            if (qtyInput && qtyInput.value) quantity = qtyInput.value;
            if (variationInput && variationInput.value && variationInput.value !== '0') variationId = variationInput.value;
        }

        btn.disabled = true;
        btn.textContent = window.GoEcomCart.i18n.loading;

        var fd = new FormData();
        fd.append('action', 'goecom_add_to_cart');
        fd.append('nonce', window.GoEcomCart.nonce);
        fd.append('product_id', String(id));
        fd.append('quantity', quantity);
        if (isOrderNow) fd.append('order_now', '1');
        if (variationId) fd.append('variation_id', variationId);
        if (form) {
            new FormData(form).forEach(function (value, name) {
                if (!name || ['action', 'nonce', 'product_id', 'quantity', 'variation_id', 'add-to-cart'].indexOf(name) !== -1) return;
                fd.append(name, value);
            });
        }

        fetch(window.GoEcomCart.ajax_url, { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                refreshNonce(res);
                if (res && res.success) {
                    updateCartCount(res.data.count);
                    if (window.jQuery) {
                        window.jQuery(document.body).trigger('added_to_cart', [res.data.fragments || {}, res.data.cart_hash || '', window.jQuery(btn)]);
                    }
                    var tracking = res.data && res.data.tracking;
                    // Always fire add_to_cart on successful add (works for both Add to Cart and Order Now)
                    TRACK.addToCart(tracking, true);
                    if (isOrderNow) {
                        openQuickModal(btn, res);
                        // Popup opening = checkout intent → fire begin_checkout
                        TRACK.beginCheckout(tracking, true);
                    } else {
                        toast(res.data.message || window.GoEcomCart.i18n.added);
                    }
                } else {
                    toast((res && res.data && res.data.message) || window.GoEcomCart.i18n.error, 'error');
                    if (form && !variationId && form.classList.contains('variations_form')) {
                        var varsEl = form.querySelector('.variations') || form;
                        if (varsEl && typeof varsEl.scrollIntoView === 'function') {
                            varsEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }
                }
            })
            .catch(function () { toast(window.GoEcomCart.i18n.error, 'error'); })
            .finally(function () {
                btn.disabled = false;
                btn.textContent = original;
            });
    });

    // ---- Intercept native single product form.cart submit (Enter key, etc.) ----
    document.addEventListener('submit', function (e) {
        var form = e.target.closest('form.cart');
        if (!form) return;
        // Find the submit button to trigger our click handler logic
        var submitBtn = form.querySelector('.single_add_to_cart_button, button[type="submit"]');
        if (!submitBtn) return;
        e.preventDefault();
        submitBtn.click();
    });

    // ---- Place order from modal form ----
    // Fallback: if user starts typing in the form and begin_checkout hasn't fired yet,
    // fire it now (covers cases where popup was rendered via SSR/other flow).
    document.addEventListener('input', function (e) {
        if (!modal || !modal.contains(e.target)) return;
        if (TRACK.fired.begin_checkout) return;
        var form = modal.querySelector('[data-ge-quick-form]');
        if (!form || !form.contains(e.target)) return;
        // Try to read tracking from a hidden cache; otherwise synthesize from primary
        var t = window.__geLastTracking || null;
        if (t) TRACK.beginCheckout(t, false);
    });

    document.addEventListener('submit', function (e) {
        var form = e.target.closest('[data-ge-quick-form]');
        if (!form) return;
        e.preventDefault();

        var errEl = modal.querySelector('[data-ge-qf-error]');
        var btn = form.querySelector('[data-ge-qf-submit]');
        var btnText = btn.querySelector('.ge-qf-submit-text');
        var orig = btnText ? btnText.textContent : btn.textContent;
        if (errEl) { errEl.hidden = true; errEl.textContent = ''; }

        // Final safety: ensure both events fired before order submission
        if (window.__geLastTracking) {
            TRACK.addToCart(window.__geLastTracking, false);
            TRACK.beginCheckout(window.__geLastTracking, false);
            TRACK.addShippingInfo(window.__geLastTracking);
        }

        var fd = new FormData(form);
        fd.append('action', 'goecom_place_order');
        fd.append('nonce', window.GoEcomCart.nonce);

        btn.disabled = true;
        if (btnText) btnText.textContent = window.GoEcomCart.i18n.processing || 'Placing order…';
        form.classList.add('is-loading');

        fetch(window.GoEcomCart.ajax_url, { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res && res.success && res.data && res.data.redirect) {
                    window.location.href = res.data.redirect;
                } else {
                    var msg = (res && res.data && res.data.message) || window.GoEcomCart.i18n.error;
                    if (errEl) { errEl.textContent = msg; errEl.hidden = false; }
                    btn.disabled = false;
                    if (btnText) btnText.textContent = orig;
                    form.classList.remove('is-loading');
                }
            })
            .catch(function () {
                if (errEl) { errEl.textContent = window.GoEcomCart.i18n.error; errEl.hidden = false; }
                btn.disabled = false;
                if (btnText) btnText.textContent = orig;
                form.classList.remove('is-loading');
            });
    });

    // ---- Quantity stepper (v1.7.3) ----
    document.addEventListener('click', function (e) {
        var inc = e.target.closest('[data-ge-qty-inc]');
        var dec = e.target.closest('[data-ge-qty-dec]');
        if (!inc && !dec) return;
        e.preventDefault();
        if (!modal) return;
        var qtyEl = modal.querySelector('[data-ge-quick-qty]');
        if (!qtyEl) return;
        var cur = parseInt(qtyEl.textContent, 10) || 1;
        var next = inc ? cur + 1 : Math.max(1, cur - 1);
        if (next === cur) return;
        qtyEl.textContent = next;
        // Persist via AJAX so cart totals reflect new qty
        var fd = new FormData();
        fd.append('action', 'goecom_update_qty');
        fd.append('nonce', window.GoEcomCart.nonce);
        fd.append('quantity', next);
        var stepper = modal.querySelector('[data-ge-qty-stepper]');
        if (stepper) stepper.style.opacity = '.55';
        fetch(window.GoEcomCart.ajax_url, { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res && res.data) renderTotals(res.data);
                if (res && res.success && typeof res.data.count !== 'undefined') updateCartCount(res.data.count);
            })
            .finally(function () { if (stepper) stepper.style.opacity = ''; });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeQuickModal();
    });
})();
