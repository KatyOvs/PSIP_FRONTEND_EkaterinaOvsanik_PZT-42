document.addEventListener('DOMContentLoaded', function () {

    // Функции открытия/закрытия попапов
    function openPopup(popupId) {
        const popup = document.getElementById(popupId);
        if (popup) popup.style.display = 'flex';
    }

    function closePopup(popupId) {
        const popup = document.getElementById(popupId);
        if (popup) popup.style.display = 'none';
    }

    // Закрытие по крестику
    document.querySelectorAll('.feedback-popup__close').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const popup = this.closest('.feedback-popup');
            if (popup) popup.style.display = 'none';
        });
    });

    // Закрытие по клику вне попапа
    document.querySelectorAll('.feedback-popup').forEach(popup => {
        popup.addEventListener('click', function (e) {
            if (e.target === this) this.style.display = 'none';
        });
    });

    // Переключение между формами входа и регистрации
    const showRegisterLink = document.getElementById('show-register');
    const showLoginLink = document.getElementById('show-login');
    const loginContainer = document.getElementById('login-form-container');
    const registerContainer = document.getElementById('register-form-container');

    if (showRegisterLink) {
        showRegisterLink.addEventListener('click', function (e) {
            e.preventDefault();
            if (loginContainer) loginContainer.style.display = 'none';
            if (registerContainer) registerContainer.style.display = 'block';
        });
    }

    if (showLoginLink) {
        showLoginLink.addEventListener('click', function (e) {
            e.preventDefault();
            if (registerContainer) registerContainer.style.display = 'none';
            if (loginContainer) loginContainer.style.display = 'block';
        });
    }

    // ========== АККАУНТЫ (демо: всё хранится в браузере) ==========
    const read = (k, d) => { try { return JSON.parse(localStorage.getItem(k)) ?? d; } catch { return d; } };
    const save = (k, v) => localStorage.setItem(k, JSON.stringify(v));
    const val = id => document.getElementById(id).value.trim();
    async function hash(text) {
        const buf = await crypto.subtle.digest('SHA-256', new TextEncoder().encode(text));
        return Array.from(new Uint8Array(buf), b => b.toString(16).padStart(2, '0')).join('');
    }
    const on = (id, event, fn) => document.getElementById(id)?.addEventListener(event, e => { e.preventDefault(); fn(e.currentTarget); });

    on('register-form', 'submit', async form => {
        const users = read('users', []);
        const email = val('reg-email').toLowerCase(), password = val('reg-password');
        if (password.length < 6) return alert('Пароль должен содержать минимум 6 символов');
        if (users.some(u => u.email === email)) return alert('Этот email уже зарегистрирован');
        const user = { name: val('reg-name'), email };
        save('users', [...users, { ...user, hash: await hash(password) }]);
        save('user', user);
        form.reset();
        closePopup('auth-popup');
        alert('Регистрация выполнена');
    });

    on('login-form', 'submit', async form => {
        const email = val('login-email').toLowerCase(), h = await hash(val('login-password'));
        const found = read('users', []).find(u => u.email === email && u.hash === h);
        if (!found) return alert('Неверный email или пароль');
        save('user', { name: found.name, email });
        form.reset();
        closePopup('auth-popup');
        alert('Вы вошли как ' + found.name);
    });

    on('profile-btn', 'click', () => {
        const user = read('user', null);
        if (!user) return openPopup('auth-popup');
        if (confirm(user.name + ', выйти?')) localStorage.removeItem('user');
    });

    on('feedback-link', 'click', () => openPopup('feedback-popup'));

    on('feedback-form', 'submit', form => {
        save('feedback', [...read('feedback', []), Object.fromEntries(new FormData(form))]);
        form.reset();
        closePopup('feedback-popup');
        alert('Сообщение сохранено');
    });
});
