<?php
session_start();
require_once __DIR__ . '/includes/Order.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /api/login.php');
    exit();
}

$orderId = $_GET['order_id'] ?? '';
if (empty($orderId)) {
    header('Location: catalog.php');
    exit();
}

$order = Order::getById($orderId, $_SESSION['user_id']);
if (!$order) {
    header('Location: catalog.php');
    exit();
}

$items = Order::getItems($orderId);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказ оформлен | Izumi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .success-container {
            max-width: 600px;
            margin: 60px auto;
            padding: 0 15px;
            text-align: center;
        }
        .success-icon {
            font-size: 64px;
            color: #00b894;
            margin-bottom: 20px;
        }
        .success-container h1 {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .success-container .order-number {
            font-size: 18px;
            color: var(--color-primary);
            font-weight: 600;
            margin-bottom: 20px;
        }
        .success-container .info {
            color: var(--color-gray);
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .order-details {
            background: var(--color-light-bg);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
        }
        .order-details .item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }
        .order-details .item:last-child {
            border-bottom: none;
        }
        .order-details .total {
            font-weight: 700;
            font-size: 18px;
            color: var(--color-primary);
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px solid var(--color-primary);
            display: flex;
            justify-content: space-between;
        }
        .btn-primary {
            padding: 14px 50px;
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
            padding: 14px 40px;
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
            margin-left: 10px;
        }
        .btn-secondary:hover {
            border-color: var(--color-primary);
            color: var(--color-primary);
        }
        @media (max-width: 480px) {
            .success-container h1 {
                font-size: 24px;
            }
            .btn-primary, .btn-secondary {
                display: block;
                margin: 10px auto;
                width: 100%;
                text-align: center;
            }
            .btn-secondary {
                margin-left: 0;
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
        <div class="success-container">
            <div class="success-icon">✓</div>
            <h1>Заказ оформлен!</h1>
            <div class="order-number">Номер заказа: <?php echo htmlspecialchars($order['order_number']); ?></div>
            <p class="info">
                Спасибо за ваш заказ! Мы свяжемся с вами в ближайшее время для подтверждения.<br>
                Статус заказа вы можете отслеживать в личном кабинете.
            </p>

            <div class="order-details">
                <h3 style="margin-bottom:15px;">Детали заказа</h3>
                <?php foreach ($items as $item): ?>
                    <div class="item">
                        <span><?php echo htmlspecialchars($item['product_name']); ?> × <?php echo $item['quantity']; ?></span>
                        <span><?php echo number_format($item['total'], 0, '', ' '); ?> ₽</span>
                    </div>
                <?php endforeach; ?>
                <div class="total">
                    <span>Итого:</span>
                    <span><?php echo number_format($order['total_amount'], 0, '', ' '); ?> ₽</span>
                </div>
            </div>

            <div>
                <a href="catalog.php" class="btn-primary">Продолжить покупки</a>
                <a href="index.html" class="btn-secondary">На главную</a>
            </div>
        </div>
    </main>

    <footer class="footer">
        <!-- ... -->
    </footer>

    <script src="js/script.js"></script>
</body>
</html>