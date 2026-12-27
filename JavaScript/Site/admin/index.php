<?php
session_start();

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Подключение функций
require_once 'includes/functions.php';

// Загрузка данных
$users = getUsers();
$feedbacks = getFeedbacks();
$faqs = getFaqItems();
$pendingFaqs = getPendingFaqs();
$orders = getOrders();
$ordersStats = getOrdersStats();

// Статистика
$totalUsers = count($users);
$totalFeedbacks = count($feedbacks);
$newFeedbacks = count(array_filter($feedbacks, function($f) { 
    return $f['status'] === 'new'; 
}));
$pendingFaqsCount = count($pendingFaqs);
$totalOrders = $ordersStats['total'];
$newOrders = $ordersStats['new'];

// Обработка POST запросов
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['change_status'])) {
        updateFeedbackStatus($_POST['feedback_id'], $_POST['new_status']);
        header('Location: index.php');
        exit();
    }
    
    if (isset($_POST['delete_feedback'])) {
        deleteFeedback($_POST['feedback_id']);
        header('Location: index.php');
        exit();
    }
    
    if (isset($_POST['delete_user'])) {
        deleteUser($_POST['user_id']);
        header('Location: index.php');
        exit();
    }
    
    // Обновление статуса заказа
    if (isset($_POST['update_order_status'])) {
        updateOrderStatus($_POST['order_id'], $_POST['new_status']);
        header('Location: index.php#orders-tab');
        exit();
    }
    
    // Добавление ответа на вопрос
    if (isset($_POST['faq_action']) && $_POST['faq_action'] === 'add_answer') {
        $id = $_POST['faq_id'] ?? '';
        $answer = $_POST['faq_answer'] ?? '';
        
        if (!empty($id) && !empty($answer)) {
            updateFaqAnswer($id, $answer);
        }
        header('Location: index.php#faq-tab');
        exit();
    }
    
    // Удаление вопроса
    if (isset($_POST['faq_action']) && $_POST['faq_action'] === 'delete') {
        $id = $_POST['faq_id'] ?? '';
        
        if (!empty($id)) {
            deleteFaqItem($id);
        }
        header('Location: index.php#faq-tab');
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель | Izumi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin-style.css">
    <style>
        /* Дополнительные стили для FAQ в админке */
        .admin-faq-item {
            border: 1px solid #CBDFF0;
            border-radius: 8px;
            margin-bottom: 15px;
            overflow: hidden;
            background: var(--color-white);
        }
        
        .admin-faq-item .faq-question {
            padding: 15px 20px;
            background: var(--color-light-bg);
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .admin-faq-item .faq-question .status-badge {
            font-size: 12px;
            padding: 3px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .status-badge-pending {
            background: rgba(243, 156, 18, 0.1);
            color: #f39c12;
            border: 1px solid rgba(243, 156, 18, 0.3);
        }
        
        .status-badge-published {
            background: rgba(0, 184, 148, 0.1);
            color: #00b894;
            border: 1px solid rgba(0, 184, 148, 0.3);
        }
        
        .admin-faq-item .faq-meta {
            padding: 0 20px 10px;
            font-size: 12px;
            color: var(--color-gray);
        }
        
        .admin-faq-item .faq-answer-form {
            padding: 15px 20px 20px;
            background: #fafafa;
            border-top: 1px solid #CBDFF0;
        }
        
        .admin-faq-item .faq-answer-form textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #CBDFF0;
            border-radius: 8px;
            font-family: var(--font-family);
            font-size: 14px;
            resize: vertical;
            min-height: 70px;
            box-sizing: border-box;
        }
        
        .admin-faq-item .faq-answer-form textarea:focus {
            outline: none;
            border-color: var(--color-primary);
        }
        
        .admin-faq-item .faq-answer-form .btn-group {
            margin-top: 10px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .admin-faq-item .faq-existing-answer {
            padding: 10px 20px;
            background: #f0f7fc;
            border-top: 1px solid #CBDFF0;
            font-size: 14px;
        }
        
        .admin-faq-item .faq-existing-answer strong {
            color: var(--color-primary);
        }
        
        .faq-empty-state {
            text-align: center;
            padding: 30px;
            color: var(--color-gray);
        }
        
        .stat-card .stat-number.faq-pending {
            color: #f39c12;
        }
        
        .admin-faq-section-title {
            font-size: 20px;
            font-weight: 600;
            margin: 30px 0 15px;
            color: var(--color-dark);
        }
        
        .admin-faq-section-title:first-of-type {
            margin-top: 0;
        }
        
        .admin-faq-section-title small {
            font-weight: 400;
            font-size: 14px;
            color: var(--color-gray);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            border: 1px solid #CBDFF0;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: var(--color-primary);
        }
        
        .stat-label {
            font-size: 13px;
            color: var(--color-gray);
            margin-top: 5px;
        }
        
        .stat-number.green { color: #00b894; }
        .stat-number.orange { color: #f39c12; }
        .stat-number.red { color: #ff4757; }
        .stat-number.purple { color: #6c5ce7; }
        
        .order-status {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .order-status-new { background: rgba(52, 152, 219, 0.15); color: #2980b9; }
        .order-status-processing { background: rgba(243, 156, 18, 0.15); color: #f39c12; }
        .order-status-shipped { background: rgba(46, 204, 113, 0.15); color: #27ae60; }
        .order-status-delivered { background: rgba(0, 184, 148, 0.15); color: #00b894; }
        .order-status-cancelled { background: rgba(231, 76, 60, 0.15); color: #e74c3c; }
        
        .order-total {
            font-weight: 700;
            color: var(--color-primary);
        }
        
        @media (max-width: 768px) {
            .admin-faq-item .faq-question {
                flex-direction: column;
                align-items: flex-start;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Админ-панель Izumi</h1>
            <div class="user-info">
                <span>Здравствуйте, Администратор</span>
                <a href="logout.php" class="logout-btn">Выйти</a>
            </div>
        </div>

        <!-- Статистика -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalUsers; ?></div>
                <div class="stat-label">Пользователей</div>
            </div>
            <div class="stat-card">
                <div class="stat-number orange"><?php echo $newFeedbacks; ?></div>
                <div class="stat-label">Новые обращения</div>
            </div>
            <div class="stat-card">
                <div class="stat-number purple"><?php echo $totalOrders; ?></div>
                <div class="stat-label">Всего заказов</div>
            </div>
            <div class="stat-card">
                <div class="stat-number orange"><?php echo $newOrders; ?></div>
                <div class="stat-label">Новые заказы</div>
            </div>
            <div class="stat-card">
                <div class="stat-number faq-pending"><?php echo $pendingFaqsCount; ?></div>
                <div class="stat-label">Вопросов без ответа</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalFeedbacks; ?></div>
                <div class="stat-label">Всего обращений</div>
            </div>
        </div>

        <!-- Табы -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="feedbacks">Обращения</button>
            <button class="tab-btn" data-tab="orders">Заказы</button>
            <button class="tab-btn" data-tab="users">Пользователи</button>
            <button class="tab-btn" data-tab="faq">Вопрос-Ответ</button>
        </div>

        <!-- Вкладка Обращения -->
        <div id="feedbacks-tab" class="tab-content active">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Дата</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Тема</th>
                            <th>Сообщение</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($feedbacks)): ?>
                            <tr>
                                <td colspan="8" style="text-align: center;">Нет обращений</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach (array_reverse($feedbacks) as $feedback): ?>
                                <tr class="status-<?php echo $feedback['status']; ?>">
                                    <td><?php echo substr($feedback['id'], -8); ?></td>
                                    <td><?php echo $feedback['created_at']; ?></td>
                                    <td><?php echo htmlspecialchars($feedback['name']); ?></td>
                                    <td><?php echo htmlspecialchars($feedback['email']); ?></td>
                                    <td><?php echo htmlspecialchars($feedback['subject']); ?></td>
                                    <td class="message-preview"><?php echo htmlspecialchars($feedback['message']); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="feedback_id" value="<?php echo $feedback['id']; ?>">
                                            <select name="new_status" class="status-select status-<?php echo $feedback['status']; ?>" onchange="this.form.submit()">
                                                <option value="new" <?php echo $feedback['status'] === 'new' ? 'selected' : ''; ?>>Новое</option>
                                                <option value="processing" <?php echo $feedback['status'] === 'processing' ? 'selected' : ''; ?>>В обработке</option>
                                                <option value="completed" <?php echo $feedback['status'] === 'completed' ? 'selected' : ''; ?>>Завершено</option>
                                            </select>
                                            <input type="hidden" name="change_status" value="1">
                                        </form>
                                    </td>
                                    <td>
                                        <form method="POST" onsubmit="return confirm('Удалить обращение?')">
                                            <input type="hidden" name="feedback_id" value="<?php echo $feedback['id']; ?>">
                                            <input type="hidden" name="delete_feedback" value="1">
                                            <button type="submit" class="btn btn-danger btn-sm">Корзина</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Вкладка Заказы -->
        <div id="orders-tab" class="tab-content">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>№ заказа</th>
                            <th>Дата</th>
                            <th>Покупатель</th>
                            <th>Email</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">Нет заказов</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($order['user_name'] ?? 'Неизвестно'); ?></td>
                                    <td><?php echo htmlspecialchars($order['user_email'] ?? '-'); ?></td>
                                    <td class="order-total"><?php echo number_format($order['total_amount'], 0, '', ' '); ?> ₽</td>
                                    <td>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <select name="new_status" class="status-select" onchange="this.form.submit()">
                                                <option value="new" <?php echo $order['status'] === 'new' ? 'selected' : ''; ?>>Новый</option>
                                                <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>В обработке</option>
                                                <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Отправлен</option>
                                                <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Доставлен</option>
                                                <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Отменен</option>
                                            </select>
                                            <input type="hidden" name="update_order_status" value="1">
                                        </form>
                                    </td>
                                    
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Вкладка Пользователи -->
        <div id="users-tab" class="tab-content">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Дата регистрации</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Роль</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">Нет пользователей</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo substr($user['id'], -8); ?></td>
                                    <td><?php echo $user['created_at']; ?></td>
                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo $user['role'] === 'admin' ? 'Админ' : 'Пользователь'; ?></td>
                                    <td>
                                        <?php if ($user['role'] !== 'admin'): ?>
                                            <form method="POST" onsubmit="return confirm('Удалить пользователя?')">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <input type="hidden" name="delete_user" value="1">
                                                <button type="submit" class="btn btn-danger btn-sm">Корзина</button>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: #999;">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Вкладка Вопрос-Ответ -->
        <div id="faq-tab" class="tab-content">
            <?php if (empty($faqs)): ?>
                <div class="faq-empty-state">
                    <p>Нет вопросов. Пользователи еще не задавали вопросы.</p>
                </div>
            <?php else: ?>
                
                <!-- Вопросы, ожидающие ответа -->
                <?php $pendingItems = getPendingFaqs(); ?>
                <?php if (!empty($pendingItems)): ?>
                    <h3 class="admin-faq-section-title">
                        Вопросы, ожидающие ответа 
                        <small>(<?php echo count($pendingItems); ?>)</small>
                    </h3>
                    
                    <?php foreach ($pendingItems as $faq): ?>
                        <div class="admin-faq-item">
                            <div class="faq-question">
                                <span><?php echo htmlspecialchars($faq['question']); ?></span>
                                <span class="status-badge status-badge-pending">Ожидает ответа</span>
                            </div>
                            <div class="faq-meta">
                                <?php echo $faq['created_at']; ?> · от: <?php echo htmlspecialchars($faq['name'] ?? 'Гость'); ?>
                            </div>
                            <div class="faq-answer-form">
                                <form method="POST">
                                    <input type="hidden" name="faq_action" value="add_answer">
                                    <input type="hidden" name="faq_id" value="<?php echo $faq['id']; ?>">
                                    <textarea 
                                        name="faq_answer" 
                                        placeholder="Введите ответ на вопрос..." 
                                        required
                                        minlength="5"
                                    ></textarea>
                                    <div class="btn-group">
                                        <button type="submit" class="btn btn-primary">Опубликовать ответ</button>
                                        <button type="submit" class="btn btn-danger" 
                                                formaction="?delete_faq=1"
                                                onclick="return confirm('Удалить этот вопрос?')">
                                            Удалить
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <!-- Опубликованные вопросы -->
                <?php $publishedItems = getPublishedFaqs(); ?>
                <?php if (!empty($publishedItems)): ?>
                    <h3 class="admin-faq-section-title">
                        Опубликованные вопросы 
                        <small>(<?php echo count($publishedItems); ?>)</small>
                    </h3>
                    
                    <?php foreach ($publishedItems as $faq): ?>
                        <div class="admin-faq-item">
                            <div class="faq-question">
                                <span><?php echo htmlspecialchars($faq['question']); ?></span>
                                <span class="status-badge status-badge-published">Опубликован</span>
                            </div>
                            <div class="faq-meta">
                                <?php echo $faq['created_at']; ?> · от: <?php echo htmlspecialchars($faq['name'] ?? 'Гость'); ?>
                            </div>
                            <?php if (!empty($faq['answer'])): ?>
                                <div class="faq-existing-answer">
                                    <strong>Ответ:</strong> <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                                </div>
                            <?php endif; ?>
                            <div class="faq-answer-form" style="border-top: none; padding-top: 10px;">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="faq_action" value="delete">
                                    <input type="hidden" name="faq_id" value="<?php echo $faq['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" 
                                            onclick="return confirm('Удалить этот вопрос?')">
                                        Удалить вопрос
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <!-- Все вопросы -->
                <h3 class="admin-faq-section-title">
                    Все вопросы 
                    <small>(<?php echo count($faqs); ?>)</small>
                </h3>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Вопрос</th>
                                <th>От</th>
                                <th>Дата</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_reverse($faqs) as $faq): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars(mb_substr($faq['question'], 0, 50)) . (mb_strlen($faq['question']) > 50 ? '...' : ''); ?></td>
                                    <td><?php echo htmlspecialchars($faq['name'] ?? 'Гость'); ?></td>
                                    <td><?php echo $faq['created_at']; ?></td>
                                    <td>
                                        <?php if ($faq['status'] === 'published'): ?>
                                            <span class="status-badge status-completed">Опубликован</span>
                                        <?php else: ?>
                                            <span class="status-badge status-new">Ожидает</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="faq_action" value="delete">
                                            <input type="hidden" name="faq_id" value="<?php echo $faq['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('Удалить этот вопрос?')">
                                                Корзина
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
            <?php endif; ?>
        </div>
        
    </div>

    <script>
        // Переключение табов
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const tabName = this.dataset.tab;
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                document.getElementById(`${tabName}-tab`).classList.add('active');
            });
        });
        
        // Проверяем хеш в URL для открытия нужного таба
        if (window.location.hash) {
            const tabName = window.location.hash.replace('#', '').replace('-tab', '');
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            const tabBtn = document.querySelector(`[data-tab="${tabName}"]`);
            if (tabBtn) {
                tabBtn.classList.add('active');
                document.getElementById(`${tabName}-tab`).classList.add('active');
            }
        }
    </script>
</body>
</html>