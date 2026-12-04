/* =========================================================
   KasirToko — POS interactions
   Live search, session cart, payment, keyboard shortcuts.
   ========================================================= */

(function () {
    'use strict';

    const config = window.POS_CONFIG;

    if (!config) {
        return;
    }

    const elements = {
        search: document.getElementById('product-search'),
        rows: document.getElementById('product-rows'),
        items: document.getElementById('cart-items'),
        count: document.getElementById('cart-count'),
        qty: document.getElementById('cart-qty'),
        total: document.getElementById('cart-total'),
        pay: document.getElementById('pay-amount'),
        changeRow: document.getElementById('change-row'),
        change: document.getElementById('change-amount'),
        checkout: document.getElementById('checkout-btn'),
        clear: document.getElementById('cart-clear'),
        toast: document.getElementById('pos-toast'),
    };

    if (!elements.search || !elements.rows || !elements.items) {
        return;
    }

    const state = {
        cart: config.initialCart,
        busy: false,
        initialRows: elements.rows.innerHTML,
    };

    const numberFormat = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });

    function money(value) {
        return 'Rp ' + numberFormat.format(Math.round(Number(value) || 0));
    }

    function escapeHtml(value) {
        return String(value === null || value === undefined ? '' : value).replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[character];
        });
    }

    let toastTimer = null;

    function showToast(message, isError) {
        if (!elements.toast) {
            return;
        }

        elements.toast.textContent = message;
        elements.toast.classList.toggle('error', Boolean(isError));
        elements.toast.classList.remove('hidden');

        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(function () {
            elements.toast.classList.add('hidden');
        }, 3000);
    }

    async function request(url, options) {
        options = options || {};

        const headers = {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        };

        const fetchOptions = {
            method: options.method || 'GET',
            credentials: 'same-origin',
            headers: headers,
        };

        if (options.body) {
            headers['Content-Type'] = 'application/json';
            fetchOptions.body = JSON.stringify(options.body);
        }

        const response = await fetch(url, fetchOptions);

        let payload = {};

        try {
            payload = await response.json();
        } catch (error) {
            payload = {};
        }

        if (!response.ok) {
            let message = payload.message || 'Terjadi kesalahan. Silakan coba lagi.';

            if (payload.errors) {
                const first = Object.values(payload.errors)[0];

                if (Array.isArray(first) && first.length) {
                    message = first[0];
                } else if (typeof first === 'string') {
                    message = first;
                }
            }

            throw new Error(message);
        }

        return payload;
    }

    async function guard(task) {
        if (state.busy) {
            return;
        }

        state.busy = true;

        try {
            await task();
        } catch (error) {
            showToast(error.message, true);
        } finally {
            state.busy = false;
        }
    }

    /* ---------- Cart rendering ---------- */

    function renderCart(cart) {
        state.cart = cart;

        elements.count.textContent = cart.item_count + ' item';
        elements.qty.textContent = cart.total_qty;
        elements.total.textContent = cart.total_formatted;

        if (!cart.items.length) {
            elements.items.innerHTML =
                '<div class="cart-empty">' +
                '<div class="cart-empty-title">Keranjang kosong</div>' +
                '<p>Pilih produk di panel kiri untuk memulai transaksi.</p>' +
                '</div>';
        } else {
            elements.items.innerHTML = cart.items.map(function (item) {
                return (
                    '<div class="cart-item" data-id="' + item.id + '">' +
                    '<div class="cart-item-top">' +
                    '<div>' +
                    '<div class="cart-item-name">' + escapeHtml(item.name) + '</div>' +
                    '<div class="cart-item-code">' + escapeHtml(item.code) + '</div>' +
                    '</div>' +
                    '<button type="button" class="cart-remove" data-action="remove" data-id="' + item.id + '" ' +
                    'aria-label="Hapus ' + escapeHtml(item.name) + '">&times;</button>' +
                    '</div>' +
                    '<div class="cart-item-bottom">' +
                    '<div class="qty-control">' +
                    '<button type="button" class="qty-btn" data-action="dec" data-id="' + item.id + '" ' +
                    (item.qty <= 1 ? 'disabled' : '') + '>&minus;</button>' +
                    '<input class="qty-input" type="number" min="1" max="' + item.stock + '" ' +
                    'value="' + item.qty + '" data-action="qty" data-id="' + item.id + '">' +
                    '<button type="button" class="qty-btn" data-action="inc" data-id="' + item.id + '" ' +
                    (item.qty >= item.stock ? 'disabled' : '') + '>+</button>' +
                    '</div>' +
                    '<div class="cart-item-subtotal">' + item.subtotal_formatted + '</div>' +
                    '</div>' +
                    '</div>'
                );
            }).join('');
        }

        updateChange();
    }

    function updateChange() {
        const total = Number(state.cart.total) || 0;
        const pay = Number(elements.pay.value) || 0;
        const hasItems = state.cart.items.length > 0;
        const difference = pay - total;

        elements.changeRow.classList.remove('short');

        if (!hasItems || pay <= 0) {
            elements.change.textContent = money(0);
            elements.checkout.disabled = true;

            return;
        }

        if (difference < 0) {
            elements.change.textContent = 'Kurang ' + money(-difference);
            elements.changeRow.classList.add('short');
            elements.checkout.disabled = true;

            return;
        }

        elements.change.textContent = money(difference);
        elements.checkout.disabled = false;
    }

    /* ---------- Cart actions ---------- */

    function addProduct(productId) {
        guard(async function () {
            const data = await request(config.endpoints.add, {
                method: 'POST',
                body: { product_id: productId, qty: 1 },
            });

            renderCart(data.cart);
            showToast(data.message);
        });
    }

    function changeQty(productId, qty) {
        guard(async function () {
            const data = await request(
                config.endpoints.update.replace('__ID__', productId),
                { method: 'PATCH', body: { qty: qty } }
            );

            renderCart(data.cart);
        });
    }

    function removeItem(productId) {
        guard(async function () {
            const data = await request(
                config.endpoints.remove.replace('__ID__', productId),
                { method: 'DELETE' }
            );

            renderCart(data.cart);
            showToast(data.message);
        });
    }

    function clearCart() {
        if (!state.cart.items.length) {
            return;
        }

        if (!window.confirm('Kosongkan seluruh keranjang?')) {
            return;
        }

        guard(async function () {
            const data = await request(config.endpoints.clear, { method: 'DELETE' });
            renderCart(data.cart);
            showToast(data.message);
        });
    }

    /* ---------- Checkout ---------- */

    function checkout() {
        if (state.busy || elements.checkout.disabled) {
            return;
        }

        const pay = Number(elements.pay.value) || 0;
        const originalLabel = elements.checkout.innerHTML;

        state.busy = true;
        elements.checkout.disabled = true;
        elements.checkout.textContent = 'Memproses transaksi…';

        request(config.endpoints.checkout, {
            method: 'POST',
            body: { pay_amount: pay },
        })
            .then(function (data) {
                const separator = data.receipt_url.indexOf('?') === -1 ? '?' : '&';
                window.location.href = data.receipt_url + separator + 'autoprint=1';
            })
            .catch(function (error) {
                showToast(error.message, true);
                elements.checkout.innerHTML = originalLabel;
                elements.checkout.disabled = false;
                state.busy = false;
            });
    }

    /* ---------- Product search ---------- */

    function renderProducts(products) {
        if (!products.length) {
            elements.rows.innerHTML =
                '<tr><td colspan="6"><div class="empty-state">Produk tidak ditemukan.</div></td></tr>';

            return;
        }

        elements.rows.innerHTML = products.map(function (product) {
            return (
                '<tr data-product-id="' + product.id + '">' +
                '<td class="mono">' + escapeHtml(product.code) + '</td>' +
                '<td class="primary-cell">' + escapeHtml(product.name) + '</td>' +
                '<td class="text-muted">' + escapeHtml(product.category || '—') + '</td>' +
                '<td class="num">' + product.price_formatted + '</td>' +
                '<td class="num"><span class="stock-pill">' + product.stock + '</span></td>' +
                '<td class="text-right">' +
                '<button type="button" class="btn btn-secondary btn-small js-add" ' +
                'data-product-id="' + product.id + '">+ Tambah</button>' +
                '</td>' +
                '</tr>'
            );
        }).join('');
    }

    let searchTimer = null;

    function handleSearchInput() {
        const term = elements.search.value.trim();

        window.clearTimeout(searchTimer);

        if (term === '') {
            elements.rows.innerHTML = state.initialRows;

            return;
        }

        searchTimer = window.setTimeout(function () {
            request(config.endpoints.search + '?q=' + encodeURIComponent(term))
                .then(function (data) {
                    renderProducts(data.products || []);
                })
                .catch(function (error) {
                    showToast(error.message, true);
                });
        }, 180);
    }

    /* ---------- Events ---------- */

    elements.search.addEventListener('input', handleSearchInput);

    elements.pay.addEventListener('input', updateChange);

    elements.checkout.addEventListener('click', checkout);

    elements.clear.addEventListener('click', clearCart);

    document.querySelectorAll('[data-cash]').forEach(function (button) {
        button.addEventListener('click', function () {
            const value = button.getAttribute('data-cash');

            if (value === 'exact') {
                elements.pay.value = Math.ceil(Number(state.cart.total) || 0);
            } else {
                elements.pay.value = value;
            }

            updateChange();
        });
    });

    document.addEventListener('click', function (event) {
        const addButton = event.target.closest('.js-add');

        if (addButton) {
            addProduct(Number(addButton.getAttribute('data-product-id')));
        }
    });

    elements.items.addEventListener('click', function (event) {
        const button = event.target.closest('[data-action]');

        if (!button || button.tagName === 'INPUT') {
            return;
        }

        const productId = Number(button.getAttribute('data-id'));
        const action = button.getAttribute('data-action');
        const item = state.cart.items.find(function (row) {
            return row.id === productId;
        });

        if (action === 'remove') {
            removeItem(productId);

            return;
        }

        if (!item) {
            return;
        }

        if (action === 'inc') {
            if (item.qty >= item.stock) {
                showToast('Stok tidak mencukupi.', true);

                return;
            }

            changeQty(productId, item.qty + 1);
        }

        if (action === 'dec') {
            if (item.qty <= 1) {
                return;
            }

            changeQty(productId, item.qty - 1);
        }
    });

    elements.items.addEventListener('change', function (event) {
        const input = event.target.closest('input[data-action="qty"]');

        if (!input) {
            return;
        }

        const productId = Number(input.getAttribute('data-id'));
        const item = state.cart.items.find(function (row) {
            return row.id === productId;
        });

        if (!item) {
            return;
        }

        let qty = parseInt(input.value, 10);

        if (isNaN(qty)) {
            qty = 1;
        }

        qty = Math.min(Math.max(qty, 1), item.stock);
        input.value = qty;

        if (qty !== item.qty) {
            changeQty(productId, qty);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'F2') {
            event.preventDefault();
            elements.search.focus();
            elements.search.select();

            return;
        }

        if (event.key === 'F8') {
            event.preventDefault();

            if (!elements.checkout.disabled) {
                checkout();
            } else {
                elements.pay.focus();
                elements.pay.select();
            }

            return;
        }

        if (event.key === 'Enter' && document.activeElement === elements.search) {
            event.preventDefault();

            const firstRow = elements.rows.querySelector('tr[data-product-id]');

            if (firstRow) {
                addProduct(Number(firstRow.getAttribute('data-product-id')));
            } else {
                showToast('Produk tidak ditemukan.', true);
            }
        }
    });

    /* ---------- Initial state ---------- */

    renderCart(state.cart);
})();
