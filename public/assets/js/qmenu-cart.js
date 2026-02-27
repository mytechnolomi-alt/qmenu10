/**
 * QMenu Order List (Cart) Manager
 * Uses sessionStorage — data clears when browser/app closes
 */
const QMenuCart = (function () {
    const STORAGE_KEY = 'qmenu_order_list';

    function _getAll() {
        try { return JSON.parse(sessionStorage.getItem(STORAGE_KEY)) || {}; }
        catch (e) { return {}; }
    }

    function _saveAll(cart) {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
        _dispatch(cart);
    }

    function _dispatch(cart) {
        var items = Object.values(cart);
        var totalItems = items.reduce(function (s, c) { return s + c.qty; }, 0);
        var totalPrice = items.reduce(function (s, c) { return s + c.qty * c.price; }, 0);
        document.dispatchEvent(new CustomEvent('qmenu:cart-updated', {
            detail: { cart: cart, totalItems: totalItems, totalPrice: totalPrice, items: items }
        }));
    }

    return {
        getAll: function () { return _getAll(); },
        get: function (id) { return _getAll()[id] || null; },

        add: function (id, name, price, qty, variation) {
            var cart = _getAll();
            var key = variation ? id + '_' + variation : String(id);
            qty = Math.max(0, parseInt(qty) || 0);
            if (qty <= 0) {
                delete cart[key];
            } else {
                cart[key] = { id: id, key: key, name: name, price: price, qty: qty, variation: variation || '' };
            }
            _saveAll(cart);
            return cart;
        },

        remove: function (key) {
            var cart = _getAll();
            delete cart[key];
            _saveAll(cart);
            return cart;
        },

        clear: function () { _saveAll({}); },

        getTotals: function () {
            var items = Object.values(_getAll());
            return {
                totalItems: items.reduce(function (s, c) { return s + c.qty; }, 0),
                totalPrice: items.reduce(function (s, c) { return s + c.qty * c.price; }, 0)
            };
        },

        count: function () {
            return Object.values(_getAll()).reduce(function (s, c) { return s + c.qty; }, 0);
        },

        refresh: function () { _dispatch(_getAll()); }
    };
})();


/**
 * QMenu Cart UI Controller
 */
const QMenuCartUI = (function () {
    var currency = 'تومان';
    var isModalOpen = false;

    function fmt(n) { return Number(n).toLocaleString('fa-IR'); }

    /* ═══ SVG Icon: Order Paper ═══ */
    function iconSVG(size, color) {
        size = size || 22; color = color || 'currentColor';
        return '<svg width="'+size+'" height="'+size+'" viewBox="0 0 24 24" fill="none" stroke="'+color+'" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' +
            '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>' +
            '<polyline points="14 2 14 8 20 8"/>' +
            '<line x1="8" y1="13" x2="16" y2="13"/>' +
            '<line x1="8" y1="17" x2="13" y2="17"/>' +
            '<line x1="8" y1="9" x2="10" y2="9" stroke-width="2.2"/></svg>';
    }

    /* ═══ Create Cart Modal ═══ */
    function ensureModal() {
        if (document.getElementById('qm-cart-overlay')) return;
        var el = document.createElement('div');
        el.id = 'qm-cart-overlay';
        el.className = 'qm-cart-overlay';
        el.innerHTML =
            '<div class="qm-cart-sheet" onclick="event.stopPropagation()">' +
            '  <div class="qm-cart-handle"></div>' +
            '  <div class="qm-cart-header">' +
            '    <h3>' + iconSVG(22, '#818cf8') + ' لیست سفارش</h3>' +
            '    <button class="qm-cart-close-btn" onclick="QMenuCartUI.closeModal()">&times;</button>' +
            '  </div>' +
            '  <div class="qm-cart-body" id="qm-cart-body"></div>' +
            '</div>';
        el.addEventListener('click', function (e) { if (e.target === el) QMenuCartUI.closeModal(); });
        document.body.appendChild(el);
    }

    /* ═══ Create Floating Button ═══ */
    function ensureFloatingBtn() {
        if (document.getElementById('qm-cart-fab')) return;
        var btn = document.createElement('button');
        btn.id = 'qm-cart-fab';
        btn.className = 'qm-cart-fab';
        btn.style.display = 'none';
        btn.innerHTML = iconSVG(24, '#fff') + '<span class="qm-cart-fab-badge" id="qm-cart-fab-badge">0</span>';
        btn.addEventListener('click', function () { QMenuCartUI.openModal(); });
        document.body.appendChild(btn);
    }

    /* ═══ Render Cart Body ═══ */
    function renderCartBody() {
        var body = document.getElementById('qm-cart-body');
        if (!body) return;

        var cart = QMenuCart.getAll();
        var items = Object.values(cart);

        if (!items.length) {
            body.innerHTML =
                '<div class="qm-cart-empty">' +
                '  <div class="qm-cart-empty-icon">' + iconSVG(48, '#4b5563') + '</div>' +
                '  <p>لیست سفارش خالی است</p>' +
                '  <small>با زدن دکمه + در هر آیتم، آن را به لیست اضافه کنید</small>' +
                '</div>';
            return;
        }

        var totals = QMenuCart.getTotals();
        var h = '';

        h += '<div class="qm-cart-items">';
        items.forEach(function (item) {
            var label = item.variation ? item.name + ' (' + item.variation + ')' : item.name;
            h += '<div class="qm-cart-item" data-key="' + item.key + '">' +
                '<div class="qm-cart-item-info">' +
                '  <div class="qm-cart-item-name">' + esc(label) + '</div>' +
                '  <div class="qm-cart-item-price">' + fmt(item.price) + ' ' + currency + '</div>' +
                '</div>' +
                '<div class="qm-cart-item-controls">' +
                '  <button class="qm-qty-btn" onclick="QMenuCartUI.changeQty(\'' + item.key + '\',-1)">−</button>' +
                '  <span class="qm-qty-num">' + item.qty + '</span>' +
                '  <button class="qm-qty-btn" onclick="QMenuCartUI.changeQty(\'' + item.key + '\',1)">+</button>' +
                '</div>' +
                '<button class="qm-cart-item-remove" onclick="QMenuCartUI.removeItem(\'' + item.key + '\')">' +
                '  <i class="bi bi-trash"></i>' +
                '</button>' +
                '</div>';
        });
        h += '</div>';

        h += '<div class="qm-cart-footer">' +
            '<div class="qm-cart-total">' +
            '  <span>جمع کل:</span>' +
            '  <strong>' + fmt(totals.totalPrice) + ' ' + currency + '</strong>' +
            '</div>' +
            '<div class="qm-cart-total-count">' + totals.totalItems + ' مورد</div>' +
            '<button class="qm-cart-clear-btn" onclick="QMenuCartUI.clearAll()">' +
            '  <i class="bi bi-trash me-1"></i>پاک کردن لیست' +
            '</button>' +
            '</div>';

        body.innerHTML = h;
    }

    /* ═══ Update floating badge ═══ */
    function updateBadge() {
        var count = QMenuCart.count();
        var fab = document.getElementById('qm-cart-fab');
        var badge = document.getElementById('qm-cart-fab-badge');
        if (fab) fab.style.display = count > 0 ? '' : 'none';
        if (badge) badge.textContent = count > 9 ? '۹+' : count;
    }

    function esc(s) { var d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; }

    /* ═══ Public API ═══ */
    return {
        init: function (cur) {
            currency = cur || 'تومان';
            ensureModal();
            ensureFloatingBtn();
            document.addEventListener('qmenu:cart-updated', function () {
                updateBadge();
                if (isModalOpen) renderCartBody();
            });
            QMenuCart.refresh();
        },

        openModal: function () {
            ensureModal();
            renderCartBody();
            var el = document.getElementById('qm-cart-overlay');
            if (el) { el.classList.add('show'); isModalOpen = true; document.body.style.overflow = 'hidden'; }
        },

        closeModal: function () {
            var el = document.getElementById('qm-cart-overlay');
            if (el) { el.classList.remove('show'); isModalOpen = false; document.body.style.overflow = ''; }
        },

        changeQty: function (key, delta) {
            var item = QMenuCart.getAll()[key];
            if (!item) return;
            QMenuCart.add(item.id, item.name, item.price, item.qty + delta, item.variation);
        },

        removeItem: function (key) {
            QMenuCart.remove(key);
        },

        clearAll: function () {
            if (confirm('لیست سفارش پاک شود؟')) QMenuCart.clear();
        },

        iconSVG: iconSVG,
        formatPrice: fmt,

        /** Build label + +/- controls for item modal */
        buildAddControl: function (itemId, itemName, price, variationLabel) {
            var key = variationLabel ? itemId + '_' + variationLabel : String(itemId);
            var existing = QMenuCart.getAll()[key];
            var qty = existing ? existing.qty : 0;
            var minusDis = qty <= 0 ? ' disabled style="opacity:.3;pointer-events:none"' : '';

            return '<div class="qm-add-control" id="qm-add-' + esc(key) + '">' +
                '<span class="qm-add-label">' + iconSVG(18, '#818cf8') + ' افزودن به لیست</span>' +
                '<div class="qm-add-btns">' +
                '<button class="qm-qty-btn"' + minusDis + ' onclick="QMenuCartUI.modalChangeQty(\'' + esc(key) + '\',' + itemId + ',\'' + esc(itemName) + '\',' + price + ',\'' + esc(variationLabel || '') + '\',-1)">−</button>' +
                '<span class="qm-qty-num' + (qty > 0 ? ' has-qty' : '') + '">' + qty + '</span>' +
                '<button class="qm-qty-btn qm-qty-plus" onclick="QMenuCartUI.modalChangeQty(\'' + esc(key) + '\',' + itemId + ',\'' + esc(itemName) + '\',' + price + ',\'' + esc(variationLabel || '') + '\',1)">+</button>' +
                '</div></div>';
        },

        modalChangeQty: function (key, id, name, price, variation, delta) {
            var existing = QMenuCart.getAll()[key];
            var newQty = (existing ? existing.qty : 0) + delta;
            QMenuCart.add(id, name, price, newQty, variation || '');
            // Re-render the add control in modal
            var el = document.getElementById('qm-add-' + key);
            if (el) {
                el.outerHTML = QMenuCartUI.buildAddControl(id, name, price, variation || '');
            }
        }
    };
})();