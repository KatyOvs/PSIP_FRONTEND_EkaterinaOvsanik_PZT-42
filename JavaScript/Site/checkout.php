<?php
session_start();
require_once __DIR__ . '/includes/Cart.php';
require_once __DIR__ . '/includes/Order.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: /api/login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$cartItems = Cart::getCart($userId);
$total = Cart::getTotal($userId);

if (empty($cartItems)) {
    header('Location: cart.php');
    exit();
}

$message = '';
$error = '';

// Обработка оформления заказа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shippingAddress = trim($_POST['shipping_address'] ?? '');
    $shippingMethod = trim($_POST['shipping_method'] ?? '');
    $paymentMethod = trim($_POST['payment_method'] ?? 'cash');
    $comment = trim($_POST['comment'] ?? '');
    
    if (empty($shippingAddress)) {
        $error = 'Укажите адрес доставки';
    } elseif (empty($shippingMethod)) {
        $error = 'Выберите способ доставки';
    } else {
        $result = Order::create($userId, $shippingAddress, $shippingMethod, $comment, $paymentMethod);
        if ($result['success']) {
            header('Location: order-success.php?order_id=' . $result['order_id']);
            exit();
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформление заказа | Izumi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .checkout-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 15px;
        }
        .checkout-header {
            margin-bottom: 30px;
        }
        .checkout-header h1 {
            font-size: 32px;
            font-weight: 600;
        }
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        .checkout-form label {
            display: block;
            font-weight: 500;
            margin-bottom: 5px;
            font-size: 14px;
        }
        .checkout-form .form-group {
            margin-bottom: 20px;
        }
        .checkout-form input,
        .checkout-form textarea,
        .checkout-form select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #CBDFF0;
            border-radius: 8px;
            font-family: var(--font-family);
            font-size: 14px;
            box-sizing: border-box;
        }
        .checkout-form input:focus,
        .checkout-form textarea:focus,
        .checkout-form select:focus {
            outline: none;
            border-color: var(--color-primary);
        }
        .checkout-form textarea {
            resize: vertical;
            min-height: 80px;
        }
        .checkout-form .radio-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .checkout-form .radio-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 400;
            cursor: pointer;
        }
        .order-summary {
            background: var(--color-light-bg);
            padding: 25px;
            border-radius: 8px;
            height: fit-content;
        }
        .order-summary h3 {
            font-size: 20px;
            margin-bottom: 20px;
        }
        .order-summary-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }
        .order-summary-item:last-child {
            border-bottom: none;
        }
        .order-summary-total {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid var(--color-primary);
            display: flex;
            justify-content: space-between;
            font-size: 20px;
            font-weight: 700;
        }
        .order-summary-total .total-price {
            color: var(--color-primary);
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            font-family: var(--font-family);
            margin-top: 10px;
        }
        .btn-submit:hover {
            background: var(--color-primary-dark);
        }
        .error-message {
            padding: 12px 15px;
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid rgba(255, 71, 87, 0.3);
            border-radius: 8px;
            color: var(--color-danger);
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Хедер -->
    <header class="header">
        <!-- ... -->
    </header>

    <main>
        <div class="checkout-container">
            <div class="checkout-header">
                <h1>Оформление заказа</h1>
                <p style="color:var(--color-gray);">Заполните данные для доставки</p>
            </div>

            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="checkout-grid">
                <form method="POST" class="checkout-form">
                    <div class="form-group">
                        <label>Адрес доставки *</label>
                        <textarea name="shipping_address" required placeholder="Город, улица, дом, квартира"><?php echo htmlspecialchars($_POST['shipping_address'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Способ доставки *</label>
                        <select name="shipping_method" required>
                            <option value="">Выберите способ...</option>
                            <option value="courier" <?php echo (isset($_POST['shipping_method']) && $_POST['shipping_method'] === 'courier') ? 'selected' : ''; ?>>Курьером </option>
                            <option value="pickup" <?php echo (isset($_POST['shipping_method']) && $_POST['shipping_method'] === 'pickup') ? 'selected' : ''; ?>>Самовывоз (бесплатно)</option>
                            <option value="post" <?php echo (isset($_POST['shipping_method']) && $_POST['shipping_method'] === 'post') ? 'selected' : ''; ?>>Почта (расчет при заказе)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Способ оплаты</label>
                        <div class="radio-group">
                            <label>
                                <input type="radio" name="payment_method" value="cash" checked>
                                Наличными при получении
                            </label>
                            <label>
                                <input type="radio" name="payment_method" value="card">
                                Картой при получении
                            </label>
                            <label>
                                <input type="radio" name="payment_method" value="online">
                                Онлайн оплата
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Комментарий к заказу</label>
                        <textarea name="comment" placeholder="Дополнительная информация..."><?php echo htmlspecialchars($_POST['comment'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" class="btn-submit">Подтвердить заказ</button>
                </form>

                <div class="order-summary">
                    <h3>Ваш заказ</h3>
                    <?php foreach ($cartItems as $item): ?>
                        <div class="order-summary-item">
                            <span><?php echo htmlspecialchars($item['product_name']); ?> × <?php echo $item['quantity']; ?></span>
                            <span><?php echo number_format($item['price'] * $item['quantity'], 0, '', ' '); ?> ₽</span>
                        </div>
                    <?php endforeach; ?>
                    <div class="order-summary-total">
                        <span>Итого:</span>
                        <span class="total-price"><?php echo number_format($total, 0, '', ' '); ?> ₽</span>
                    </div>
                    <div style="margin-top:15px;font-size:13px;color:var(--color-gray);">
                        Товаров: <?php echo count($cartItems); ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <!-- ... -->
    </footer>

    <script src="js/script.js"></script>
</body>
</html>