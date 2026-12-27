﻿document.addEventListener('DOMContentLoaded', function () {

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

    // ========== ПРОВЕРКА СТАТУСА АВТОРИЗАЦИИ ==========
    async function checkAuthStatus() {
        try {
            console.log('🔍 Проверка авторизации...');
            const response = await fetch('/api/check-auth.php', {
                method: 'GET',
                credentials: 'include'
            });
            const data = await response.json();
            console.log('📡 Ответ check-auth:', data);
            
            if (data.logged_in && data.user) {
                localStorage.setItem('user', JSON.stringify(data.user));
                updateProfileButton(data.user.name);
                console.log('✅ Пользователь авторизован:', data.user.name);
            } else {
                localStorage.removeItem('user');
                updateProfileButton(null);
                console.log('❌ Пользователь не авторизован');
            }
        } catch (error) {
            console.error('❌ Ошибка проверки авторизации:', error);
        }
    }

    function updateProfileButton(userName) {
        const profileBtn = document.getElementById('profile-btn');
        if (profileBtn && userName) {
            const img = profileBtn.querySelector('img');
            if (img) {
                img.style.opacity = '0.7';
            }
            profileBtn.title = userName + ' (нажмите для выхода)';
        }
    }

    // ========== РЕГИСТРАЦИЯ ==========
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', async function (e) {
            e.preventDefault();

            const name = document.getElementById('reg-name').value.trim();
            const email = document.getElementById('reg-email').value.trim();
            const password = document.getElementById('reg-password').value;

            console.log('📝 Регистрация:', { name, email, password: '***' });

            if (!name || !email || !password) {
                alert('❌ Заполните все поля');
                return;
            }

            if (password.length < 6) {
                alert('❌ Пароль должен содержать минимум 6 символов');
                return;
            }

            try {
                console.log('🔄 Отправка запроса на /api/register.php');
                const response = await fetch('/api/register.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'include',
                    body: JSON.stringify({ name, email, password })
                });

                console.log('📡 Статус ответа:', response.status);
                console.log('📡 Заголовки:', response.headers);

                // Пытаемся прочитать ответ
                let data;
                try {
                    data = await response.json();
                } catch (jsonError) {
                    // Если ответ не JSON - читаем как текст
                    const text = await response.text();
                    console.error('❌ Ответ не JSON:', text);
                    alert('❌ Сервер вернул ошибку: ' + text.substring(0, 200));
                    return;
                }
                
                console.log('📡 Ответ сервера:', data);

                if (response.ok && data.success) {
                    alert('✅ ' + data.message);
                    closePopup('auth-popup');
                    registerForm.reset();
                    if (data.user) {
                        localStorage.setItem('user', JSON.stringify(data.user));
                        updateProfileButton(data.user.name);
                    }
                    if (loginContainer) loginContainer.style.display = 'block';
                    if (registerContainer) registerContainer.style.display = 'none';
                    // Перезагружаем страницу
                    window.location.reload();
                } else {
                    const errorMsg = data.message || 'Неизвестная ошибка';
                    alert('❌ Ошибка: ' + errorMsg);
                }
            } catch (error) {
                console.error('❌ Ошибка регистрации:', error);
                alert('❌ Ошибка соединения с сервером\n' +
                      'Проверьте:\n' +
                      '1. Запущен ли сервер (OpenServer/XAMPP)\n' +
                      '2. Путь к файлу: /api/register.php\n' +
                      '3. Права на запись в БД\n\n' +
                      'Подробности в консоли (F12)');
            }
        });
    }

    // ========== АВТОРИЗАЦИЯ ==========
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', async function (e) {
            e.preventDefault();

            const email = document.getElementById('login-email').value.trim();
            const password = document.getElementById('login-password').value;

            console.log('🔑 Вход:', { email, password: '***' });

            if (!email || !password) {
                alert('❌ Заполните все поля');
                return;
            }

            try {
                console.log('🔄 Отправка запроса на /api/login.php');
                const response = await fetch('/api/login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'include',
                    body: JSON.stringify({ email, password })
                });

                console.log('📡 Статус ответа:', response.status);

                let data;
                try {
                    data = await response.json();
                } catch (jsonError) {
                    const text = await response.text();
                    console.error('❌ Ответ не JSON:', text);
                    alert('❌ Сервер вернул ошибку: ' + text.substring(0, 200));
                    return;
                }
                
                console.log('📡 Ответ сервера:', data);

                if (response.ok && data.success) {
                    alert('✅ ' + data.message);
                    closePopup('auth-popup');
                    loginForm.reset();
                    if (data.user) {
                        localStorage.setItem('user', JSON.stringify(data.user));
                        updateProfileButton(data.user.name);
                    }
                    // Перезагружаем страницу
                    window.location.reload();
                } else {
                    const errorMsg = data.message || 'Неверный email или пароль';
                    alert('❌ Ошибка: ' + errorMsg);
                }
            } catch (error) {
                console.error('❌ Ошибка входа:', error);
                alert('❌ Ошибка соединения с сервером\n' +
                      'Проверьте:\n' +
                      '1. Запущен ли сервер (OpenServer/XAMPP)\n' +
                      '2. Путь к файлу: /api/login.php\n\n' +
                      'Подробности в консоли (F12)');
            }
        });
    }

    // ========== ВЫХОД ИЗ СИСТЕМЫ ==========
    async function logout() {
        try {
            console.log('🚪 Выход из системы...');
            const response = await fetch('/api/logout.php', {
                method: 'POST',
                credentials: 'include'
            });
            const data = await response.json();
            console.log('📡 Ответ logout:', data);
            alert('✅ ' + data.message);
            
            localStorage.removeItem('user');
            updateProfileButton(null);
            window.location.reload();
        } catch (error) {
            console.error('❌ Ошибка при выходе:', error);
            alert('❌ Ошибка при выходе из системы');
        }
    }

    // Кнопка профиля
    const profileBtn = document.getElementById('profile-btn');
    if (profileBtn) {
        profileBtn.addEventListener('click', function (e) {
            e.preventDefault();
            const user = localStorage.getItem('user');
            if (user) {
                const userData = JSON.parse(user);
                if (confirm(userData.name + ', выйти?')) {
                    logout();
                }
            } else {
                const popup = document.getElementById('auth-popup');
                if (popup) popup.style.display = 'flex';
                if (loginContainer) loginContainer.style.display = 'block';
                if (registerContainer) registerContainer.style.display = 'none';
            }
        });
    }

    // Ссылка на обратную связь
    const feedbackLink = document.getElementById('feedback-link');
    if (feedbackLink) {
        feedbackLink.addEventListener('click', function (e) {
            e.preventDefault();
            openPopup('feedback-popup');
        });
    }

    // ========== ОБРАТНАЯ СВЯЗЬ (AJAX отправка) ==========
    const feedbackForm = document.getElementById('feedback-form');
    if (feedbackForm) {
        feedbackForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('.feedback-popup__submit');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Отправка...';
            submitBtn.disabled = true;
            
            const formData = new FormData(this);
            
            try {
                console.log('🔄 Отправка обратной связи...');
                const response = await fetch('process_feedback.php', {
                    method: 'POST',
                    body: formData
                });
                
                if (!response.ok) {
                    throw new Error('Ошибка сервера: ' + response.status);
                }
                
                const data = await response.json();
                console.log('📡 Ответ:', data);
                
                if (data.success) {
                    alert('✅ ' + data.message);
                    this.reset();
                    closePopup('feedback-popup');
                } else {
                    alert('❌ Ошибка: ' + data.message);
                }
            } catch (error) {
                console.error('❌ Ошибка:', error);
                alert('❌ Ошибка соединения с сервером. Попробуйте позже.');
            } finally {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        });
    }

    // Проверяем статус авторизации
    checkAuthStatus();

    // ========== ДОБАВЛЕНИЕ В КОРЗИНУ ЧЕРЕЗ AJAX ==========
document.querySelectorAll('.add-to-cart-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        
        const form = this.closest('form');
        if (!form) return;
        
        const formData = new FormData(form);
        
        // Показываем индикатор загрузки
        const originalText = this.textContent;
        this.textContent = 'Добавление...';
        this.disabled = true;
        
        fetch('cart.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ ' + data.message);
                // Обновляем счетчик корзины
                const cartCounter = document.querySelector('.cart-counter .count');
                if (cartCounter && data.cart_count) {
                    cartCounter.textContent = data.cart_count;
                }
            } else {
                alert('❌ Ошибка: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Ошибка:', error);
            alert('❌ Ошибка соединения с сервером');
        })
        .finally(() => {
            this.textContent = originalText;
            this.disabled = false;
        });
    });
});
});