// ===== Работа с COOKIE =====
const COOKIE = 'userData';

// Сохранить на 30 дней
function saveUserData(data) {
    document.cookie = `${COOKIE}=${encodeURIComponent(JSON.stringify(data))}; max-age=${60 * 60 * 24 * 30}; path=/; SameSite=Lax`;
}
// Получить (или null, если данных нет)
function getUserData() {
    const row = document.cookie.split('; ').find(c => c.startsWith(COOKIE + '='));
    try { return row ? JSON.parse(decodeURIComponent(row.slice(COOKIE.length + 1))) : null; } catch { return null; }
}
// Очистить: cookie с нулевым сроком жизни удаляется
function clearUserData() {
    document.cookie = `${COOKIE}=; max-age=0; path=/; SameSite=Lax`;
}

document.addEventListener('DOMContentLoaded', async () => {
    const $ = s => document.querySelector(s);
    const read = (k, d) => { try { return JSON.parse(localStorage.getItem(k)) ?? d; } catch { return d; } };
    const FIELDS = ['name', 'email', 'phone', 'address'];
    const fill = (form, data) => FIELDS.forEach(k => { if (form.elements[k]) form.elements[k].value = data?.[k] || ''; });
    const collect = form => Object.fromEntries(FIELDS.map(k => [k, form.elements[k].value.trim()]));

    // ===== Страница «Мои данные» =====
    const profile = $('#user-form');
    if (profile) {
        const status = text => $('#user-status').textContent = text;
        fill(profile, getUserData() || read('user', null));
        profile.addEventListener('submit', e => {
            e.preventDefault();
            saveUserData(collect(profile));
            status('Данные сохранены в cookie');
        });
        $('#load-data').addEventListener('click', () => {
            const data = getUserData();
            fill(profile, data);
            status(data ? 'Обновлено' : 'В cookie нет данных');
        });
        $('#clear-data').addEventListener('click', () => {
            clearUserData();
            profile.reset();
            fill(profile, null);
            status('Cookie очищены');
        });
    }

    // ===== Оформление заказа (замена checkout.php) =====
    const order = $('#order-form');
    if (!order) return;
    const cart = read('cart', {});
    let products = [];
    try { products = await (await fetch('data/products.json')).json(); }
    catch { $('#summary').textContent = 'Не удалось загрузить каталог'; return; }
    const items = products.filter(p => cart[p.id]).map(p => ({ id: p.id, name: p.name, price: p.price, quantity: cart[p.id] }));
    if (!items.length) { location.replace('cart.html'); return; }
    const total = items.reduce((s, i) => s + i.price * i.quantity, 0);

    items.forEach(i => {
        const row = document.createElement('div');
        row.className = 'order-summary-item';
        row.append(...[`${i.name} × ${i.quantity}`, `${i.price * i.quantity} ₽`].map(t => Object.assign(document.createElement('span'), { textContent: t })));
        $('#summary').append(row);
    });
    $('#total').textContent = total + ' ₽';

    // Автоподстановка: сначала cookie, иначе данные аккаунта
    fill(order, getUserData() || read('user', null));

    order.addEventListener('submit', e => {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(order));
        if (!data.address.trim()) return alert('Укажите адрес доставки');
        if (order.elements.remember.checked) saveUserData(collect(order));
        const id = Date.now();
        delete data.remember;
        localStorage.setItem('orders', JSON.stringify([...read('orders', []), { id, ...data, items, total }]));
        localStorage.removeItem('cart');
        document.querySelectorAll('.cart-counter .count').forEach(el => el.hidden = true);
        $('.checkout-grid').innerHTML = `<p>Заказ № ${id} оформлен. Сумма: ${total} ₽.</p><p><a href="catalog.html">Вернуться в каталог</a></p>`;
    });
});
