document.addEventListener('DOMContentLoaded', async () => {
    const $ = s => document.querySelector(s);
    const money = n => n.toLocaleString('ru-RU') + ' ₽';
    const esc = s => String(s).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));

    // Корзина: { id товара: количество }
    let cart = {};
    try { cart = JSON.parse(localStorage.getItem('cart')) || {}; } catch {}

    let products;
    try {
        const res = await fetch('data/products.json');
        if (!res.ok) throw new Error(res.status);
        products = await res.json();
    } catch (e) {
        const box = $('#catalog') || $('#cart') || $('[data-list]');
        if (box) box.textContent = 'Не удалось загрузить каталог. Откройте сайт через локальный сервер, а не двойным щелчком по файлу.';
        return;
    }
    const byId = id => products.find(p => p.id === Number(id));

    function saveCart() {
        localStorage.setItem('cart', JSON.stringify(cart));
        const count = Object.entries(cart).reduce((s, [id, q]) => s + (byId(id) ? q : 0), 0);
        document.querySelectorAll('.cart-counter .count').forEach(el => { el.textContent = count; el.hidden = !count; });
    }
    function setQty(id, q) {
        if (q > 0) cart[id] = Math.min(q, 99); else delete cart[id];
        saveCart();
        renderCart();
    }

    const price = p => p.price_label || p.price + ' ₽';
    const button = p => `<button class="add-to-cart-btn" data-add="${p.id}" ${p.in_stock ? '' : 'disabled'}>${p.in_stock ? 'В корзину' : 'Нет в наличии'}</button>`;

    // Карточка каталога
    function catalogCard(p) {
        return `<div class="product-card-catalog">
          <div class="product-image"><img src="img/${esc(p.image)}" alt="${esc(p.name)}"></div>
          <div class="product-info"><p class="product-name">${esc(p.name)}</p><p class="product-category">${esc(p.description)}</p>
          <p class="product-price">${price(p)}</p>${button(p)}</div></div>`;
    }

    // Карточка главной страницы: разметка как в макете
    function card(p) {
        const dots = Array.from({ length: p.dots }, (_, i) => `<span class="product-card__dot${i === p.dot ? ' active' : ''}"></span>`).join('');
        return `<div class="product-card">
          <div class="product-card__image"><img src="img/${esc(p.image)}" alt="${esc(p.name)}">${button(p)}</div>
          <div class="product-card__dots">${dots}</div>
          <div class="product-card__info">
            <div class="product-card__name-row"><p class="product-card__name">${esc(p.name)}</p>
              <button class="product-card__fav" aria-label="В избранное"><img src="img/fav.png" alt=""></button></div>
            ${p.description ? `<p class="product-card__desc">${esc(p.description)}</p>` : ''}
            <p class="product-card__price">${price(p)}</p>
          </div></div>`;
    }

    // Главная страница
    document.querySelectorAll('[data-list]').forEach(box => {
        const key = box.dataset.list;
        let list = products.filter(p => p[key === 'all' ? 'showcase' : key]).slice(0, key === 'all' ? 12 : 5);
        // В макете третий ряд заканчивается повтором трёх товаров
        if (key === 'all') list = list.concat([list[0], list[3], list[4]].filter(Boolean));
        let html = '';
        for (let i = 0; i < list.length; i += 5)
            html += `<div class="products__grid">${list.slice(i, i + 5).map(card).join('')}</div>`;
        box.innerHTML = html;
    });

    // Каталог: поиск, категории, фильтры, сортировка, страницы
    const params = new URLSearchParams(location.search);
    let category = '', page = 1;
    const sorters = {
        newest: (a, b) => b.is_new - a.is_new || b.id - a.id,
        popular: (a, b) => b.is_popular - a.is_popular,
        price_asc: (a, b) => a.price - b.price,
        price_desc: (a, b) => b.price - a.price,
        name_asc: (a, b) => a.name.localeCompare(b.name, 'ru'),
        name_desc: (a, b) => b.name.localeCompare(a.name, 'ru')
    };
    function renderCatalog() {
        const q = $('#search').value.trim().toLowerCase();
        const flags = [...document.querySelectorAll('.filters input:checked')].map(i => i.value);
        const list = products
            .filter(p => (!category || p.category === category)
                && (p.name + ' ' + p.description).toLowerCase().includes(q)
                && flags.every(f => p[f]))
            .sort(sorters[$('#sort').value]);
        const pages = Math.ceil(list.length / 8);
        $('#catalog').innerHTML = list.slice((page - 1) * 8, page * 8).map(p => catalogCard(p)).join('') || '<p>Товары не найдены</p>';
        $('#pages').innerHTML = pages > 1 ? Array.from({ length: pages }, (_, i) =>
            `<a href="#" data-page="${i + 1}" class="${i + 1 === page ? 'active' : ''}">${i + 1}</a>`).join('') : '';
        $('#categories').innerHTML = ['', ...new Set(products.map(p => p.category))].map(c =>
            `<button class="${c === category ? 'btn-primary' : 'btn-secondary'}" data-cat="${c}" style="padding:8px 16px;font-size:14px">${c || 'Все'}</button>`).join('');
    }

    // Корзина
    function renderCart() {
        const box = $('#cart');
        if (!box) return;
        const items = Object.entries(cart).map(([id, q]) => ({ p: byId(id), q })).filter(i => i.p);
        if (!items.length) {
            box.innerHTML = '<div class="empty-cart"><h2>Корзина пуста</h2><p><a href="catalog.html">Выбрать товары в каталоге</a></p></div>';
            return;
        }
        const total = items.reduce((s, { p, q }) => s + p.price * q, 0);
        box.innerHTML = items.map(({ p, q }) => `<div class="cart-item">
              <div class="cart-item-image"><img src="img/${esc(p.image)}" alt=""></div>
              <div class="cart-item-info"><div class="cart-item-name">${esc(p.name)}</div><div class="cart-item-price">${money(p.price)}</div></div>
              <div class="cart-item-quantity"><input type="number" min="1" max="99" value="${q}" data-qty="${p.id}" aria-label="Количество"></div>
              <button class="btn-danger" data-remove="${p.id}">Удалить</button></div>`).join('')
            + `<div class="cart-total"><span class="total-label">Итого:</span><span class="total-price">${money(total)}</span></div>
            <div class="cart-actions"><a href="checkout.html" class="btn-primary">Оформить заказ</a><a href="catalog.html" class="btn-secondary">Продолжить покупки</a><button class="btn-danger" data-clear>Очистить корзину</button></div>`;
    }

    document.addEventListener('click', e => {
        const t = e.target.closest('[data-add],[data-remove],[data-clear],[data-cat],[data-page]');
        if (!t) return;
        e.preventDefault();
        const d = t.dataset;
        if (d.add) {
            setQty(d.add, (cart[d.add] || 0) + 1);
            t.textContent = 'Добавлено';
            setTimeout(() => t.textContent = 'В корзину', 1000);
        } else if (d.remove) setQty(d.remove, 0);
        else if ('clear' in d) { if (confirm('Очистить корзину?')) { cart = {}; saveCart(); renderCart(); } }
        else {
            if ('cat' in d) { category = d.cat; page = 1; } else page = Number(d.page);
            renderCatalog();
        }
    });
    document.addEventListener('change', e => {
        if (e.target.dataset.qty) setQty(e.target.dataset.qty, parseInt(e.target.value, 10) || 0);
    });
    if ($('#catalog')) {
        $('#search').value = params.get('search') || '';
        ['#search', '#sort', '.filters'].forEach(s => $(s).addEventListener('input', () => { page = 1; renderCatalog(); }));
        renderCatalog();
    }
    renderCart();
    saveCart();
});
