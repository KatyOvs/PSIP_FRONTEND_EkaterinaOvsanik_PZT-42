<?php
session_start();
require_once __DIR__ . '/includes/Cart.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    // Если не авторизован - перенаправляем на страницу входа
    header('Location: /api/login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$message = '';
$error = '';

// Обработка действий
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ДОБАВЛЕНИЕ В КОРЗИНУ (AJAX или обычный запрос)
if ($action === 'add' && isset($_POST['product_id'])) {
    $productId = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    try {
        $result = Cart::add($userId, $productId, $quantity);
        
        // Проверяем, AJAX ли запрос
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Товар добавлен в корзину!',
                'cart_count' => Cart::getCount($userId)
            ]);
            exit();
        }
        
        // Обычный запрос - редирект
        $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'catalog.php';
        header('Location: ' . $redirect . '?added=1');
        exit();
    } catch (Exception $e) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
            exit();
        }
        $error = 'Ошибка добавления товара: ' . $e->getMessage();
    }
}

// ОБНОВЛЕНИЕ КОЛИЧЕСТВА
if ($action === 'update' && isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $productId = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    Cart::updateQuantity($userId, $productId, $quantity);
    header('Location: cart.php');
    exit();
}

// УДАЛЕНИЕ ТОВАРА
if ($action === 'remove' && isset($_GET['product_id'])) {
    $productId = (int)$_GET['product_id'];
    Cart::remove($userId, $productId);
    header('Location: cart.php');
    exit();
}

// ОЧИСТКА КОРЗИНЫ
if ($action === 'clear') {
    Cart::clear($userId);
    header('Location: cart.php');
    exit();
}

// Получаем данные корзины
$cartItems = Cart::getCart($userId);
$total = Cart::getTotal($userId);
$count = Cart::getCount($userId);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина | Izumi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .cart-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 15px;
        }
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .cart-header h1 {
            font-size: 32px;
            font-weight: 600;
        }
        .cart-item {
            display: flex;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #CBDFF0;
            align-items: center;
        }
        .cart-item-image {
            width: 80px;
            height: 80px;
            border: 1px solid #e0e0e0;
            overflow: hidden;
            flex-shrink: 0;
        }
        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .cart-item-info {
            flex: 1;
        }
        .cart-item-name {
            font-size: 18px;
            font-weight: 500;
        }
        .cart-item-price {
            font-size: 16px;
            color: var(--color-primary);
            font-weight: 600;
        }
        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cart-item-quantity input {
            width: 60px;
            padding: 5px 10px;
            border: 1px solid #CBDFF0;
            border-radius: 30px;
            text-align: center;
            font-size: 14px;
        }
        .cart-item-quantity button {
            padding: 5px 15px;
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 12px;
        }
        .cart-item-quantity button:hover {
            background: var(--color-primary-dark);
        }
        .cart-item-remove {
            color: var(--color-danger);
            text-decoration: none;
            font-size: 14px;
        }
        .cart-item-remove:hover {
            text-decoration: underline;
        }
        .cart-total {
            margin-top: 30px;
            padding: 20px;
            background: var(--color-light-bg);
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cart-total .total-label {
            font-size: 18px;
            font-weight: 500;
        }
        .cart-total .total-price {
            font-size: 28px;
            font-weight: 700;
            color: var(--color-primary);
        }
        .cart-actions {
            margin-top: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .btn-primary {
            padding: 12px 40px;
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.2s;
        }
        .btn-primary:hover {
            background: var(--color-primary-dark);
        }
        .btn-secondary {
            padding: 12px 30px;
            background: transparent;
            color: var(--color-gray);
            border: 1px solid var(--color-gray);
            border-radius: 30px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-secondary:hover {
            border-color: var(--color-primary);
            color: var(--color-primary);
        }
        .btn-danger {
            padding: 12px 30px;
            background: transparent;
            color: var(--color-danger);
            border: 1px solid var(--color-danger);
            border-radius: 30px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-danger:hover {
            background: var(--color-danger);
            color: white;
        }
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-cart h2 {
            font-size: 24px;
            color: var(--color-gray);
        }
        .empty-cart p {
            color: var(--color-gray);
            margin-top: 10px;
        }
        .error-message {
            padding: 12px 15px;
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid rgba(255, 71, 87, 0.3);
            border-radius: 8px;
            color: var(--color-danger);
            margin-bottom: 20px;
        }
        .success-message {
            padding: 12px 15px;
            background: rgba(0, 184, 148, 0.1);
            border: 1px solid rgba(0, 184, 148, 0.3);
            border-radius: 8px;
            color: #00b894;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .cart-item {
                flex-wrap: wrap;
            }
            .cart-total {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            .cart-actions {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- ХЕДЕР -->
    <header class="header">
        <div class="header__line header__line--top"></div>
        <div class="header__container">
            <div class="header__top">
                <div class="header__search">
                    <form action="catalog.php" method="GET" style="display:flex;width:100%;">
                        <input type="text" name="search" placeholder="Поиск товаров..." class="header__search-input">
                        <button type="submit" class="header__search-btn" aria-label="Искать">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"/>
                                <path d="M21 21l-4.35-4.35"/>
                            </svg>
                        </button>
                    </form>
                </div>
                <div class="header__icons">
                    <button class="header__icon-btn" id="profile-btn" aria-label="Профиль">
                        <img src="img/auth.png" alt="Профиль" class="header__icon-img header__icon-img--profile">
                    </button>
                    <button class="header__icon-btn" aria-label="Избранное">
                        <img src="img/fav.png" alt="Избранное" class="header__icon-img header__icon-img--fav">
                    </button>
                    <a href="cart.php" class="header__icon-btn" aria-label="Корзина">
                        <img src="img/cart.png" alt="Корзина" class="header__icon-img header__icon-img--cart">
                    </a>
                </div>
            </div>
            <div class="header__logo">
                <a href="index.html">
                    <img src="img/logo.png" alt="Izumi" width="157" height="104">
                </a>
            </div>
            <input type="checkbox" id="burger-toggle" class="header__burger-toggle">
            <label for="burger-toggle" class="header__burger">
                <span class="header__burger-line"></span>
                <span class="header__burger-line"></span>
                <span class="header__burger-line"></span>
            </label>
            <nav class="header__nav">
                <ul class="header__menu">
                    <li><a href="index.html#designs">Каталог дизайнов</a></li>
                    <li><a href="catalog.php">Каталог продукции</a></li>
                    <li class="header__menu-spacer"></li>
                    <li><a href="index.html#onas">О нас</a></li>
                    <li><a href="faq.php">Вопрос-Ответ</a></li>
                    <li><a href="#feedback-popup" id="feedback-link">Обратная связь</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="cart-container">
            <div class="cart-header">
                <h1>Корзина</h1>
                <span style="color:var(--color-gray);"><?php echo $count; ?> товаров</span>
            </div>

            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($message): ?>
                <div class="success-message"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if (empty($cartItems)): ?>
                <div class="empty-cart">
                    <h2>🛒 Корзина пуста</h2>
                    <p>Перейдите в <a href="catalog.php" style="color:var(--color-primary);">каталог</a>, чтобы выбрать товары</p>
                </div>
            <?php else: ?>
                <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <img src="img/<?php echo htmlspecialchars($item['image'] ?? 'product.jpg'); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                        </div>
                        <div class="cart-item-info">
                            <div class="cart-item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                            <?php if ($item['design_name']): ?>
                                <div style="font-size:13px;color:var(--color-gray);">Дизайн: <?php echo htmlspecialchars($item['design_name']); ?></div>
                            <?php endif; ?>
                            <?php if ($item['custom_text']): ?>
                                <div style="font-size:13px;color:var(--color-gray);">Текст: <?php echo htmlspecialchars($item['custom_text']); ?></div>
                            <?php endif; ?>
                            <div class="cart-item-price"><?php echo number_format($item['price'], 0, '', ' '); ?> ₽</div>
                        </div>
                        <form action="cart.php" method="POST" style="display:flex;align-items:center;gap:10px;">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                            <div class="cart-item-quantity">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="99">
                                <button type="submit">Обновить</button>
                            </div>
                        </form>
                        <a href="cart.php?action=remove&product_id=<?php echo $item['product_id']; ?>" class="cart-item-remove" onclick="return confirm('Удалить товар из корзины?')">Удалить</a>
                    </div>
                <?php endforeach; ?>

                <div class="cart-total">
                    <span class="total-label">Итого:</span>
                    <span class="total-price"><?php echo number_format($total, 0, '', ' '); ?> ₽</span>
                </div>

                <div class="cart-actions">
                    <a href="catalog.php" class="btn-secondary">Продолжить покупки</a>
                    <a href="checkout.php" class="btn-primary">Оформить заказ</a>
                    <a href="cart.php?action=clear" class="btn-danger" onclick="return confirm('Очистить корзину?')">Очистить корзину</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- ФУТЕР -->
    <footer class="footer">
        <div class="footer__strip">
            <div class="footer__strip-inner">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
            </div>
        </div>
        <div class="footer__main">
            <div class="footer__container">
                <a href="#">
                    <div class="footer__logo">
                        <img src="img/izumilog.png" alt="Izumi" width="152" height="138">
                    </div>
                </a>
                <div class="footer__columns">
                    <div class="footer__column">
                        <h2 class="footer__column-title">Каталог дизайнов</h2>
                        <ul class="footer__list">
                            <li><a href="#">Для девочек</a></li>
                            <li><a href="#">Для женщин</a></li>
                            <li><a href="#">Для мужчин</a></li>
                            <li><a href="#">Для взрослых универсальные</a></li>
                        </ul>
                        <p class="footer__copyright">© Интернет-магазин Izumi-маркет</p>
                    </div>
                    <div class="footer__column">
                        <h2 class="footer__column-title">Каталог продукции</h2>
                        <ul class="footer__list">
                            <li><a href="#">Термосы</a></li>
                            <li><a href="#">Керамика</a></li>
                            <li><a href="#">Пластик</a></li>
                            <li><a href="#">Металлоизделия</a></li>
                            <li><a href="#">Текстиль</a></li>
                        </ul>
                        <a href="#" class="footer__policy">Политика конфиденциальности</a>
                    </div>
                    <div class="footer__column">
                        <h2 class="footer__column-title">Информация</h2>
                        <ul class="footer__list">
                            <li><a href="#">О компании</a></li>
                            <li><a href="#">Сертификаты</a></li>
                            <li><a href="#">Оплата и доставка</a></li>
                            <li><a href="#">Контакты</a></li>
                            <li><a href="faq.php">Вопрос-Ответ</a></li>
                        </ul>
                        <a href="#" class="footer__terms">Пользовательское соглашение</a>
                    </div>
                    <div class="footer__column">
                        <h2 class="footer__column-title">Мы в соцсетях</h2>
                        <ul class="footer__list">
                            <li><a href="#">Instagram</a></li>
                            <li><a href="#">ВКонтакте</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>