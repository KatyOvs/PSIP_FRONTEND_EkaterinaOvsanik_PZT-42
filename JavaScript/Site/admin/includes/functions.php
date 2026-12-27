<?php
/**
 * Функции для работы с данными в админ-панели
 */

// Подключаем конфигурацию БД
require_once __DIR__ . '/../../config/database.php';

// Пути к файлам (для остальных данных)
define('USERS_FILE', __DIR__ . '/../../users.json');
define('FEEDBACK_FILE', __DIR__ . '/../../feedback.json');
define('FAQ_FILE', __DIR__ . '/../../faq.json');

// ПОЛЬЗОВАТЕЛИ (из БД) 

/**
 * Получить список пользователей из БД
 */
function getUsers() {
    try {
        return dbFetchAll("SELECT * FROM users ORDER BY created_at DESC");
    } catch (Exception $e) {
        return getUsersFromJson();
    }
}

/**
 * Получить список пользователей из JSON (резервный вариант)
 */
function getUsersFromJson() {
    if (!file_exists(USERS_FILE)) {
        return [];
    }
    $content = file_get_contents(USERS_FILE);
    $users = json_decode($content, true);
    return is_array($users) ? $users : [];
}

/**
 * Удалить пользователя из БД
 */
function deleteUser($userId) {
    try {
        return dbDelete('users', 'id = :id AND role != "admin"', [':id' => $userId]);
    } catch (Exception $e) {
        return deleteUserFromJson($userId);
    }
}

/**
 * Удалить пользователя из JSON (резервный вариант)
 */
function deleteUserFromJson($userId) {
    $users = getUsersFromJson();
    $users = array_filter($users, function($user) use ($userId) {
        return $user['id'] !== $userId;
    });
    $users = array_values($users);
    file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return true;
}

/**
 * Создать администратора (если его нет)
 */
function createAdminIfNotExists() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'admin'");
        $stmt->execute();
        $adminExists = $stmt->fetch();
        
        if (!$adminExists) {
            $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (id, name, email, password, role, created_at) VALUES (?, ?, ?, ?, 'admin', NOW())");
            $stmt->execute(['admin', 'Administrator', 'admin@izumi-market.ru', $hashedPassword]);
        }
    } catch (Exception $e) {
        createAdminInJson();
    }
}

/**
 * Создать администратора в JSON (резервный вариант)
 */
function createAdminInJson() {
    $users = getUsersFromJson();
    $adminExists = false;
    
    foreach ($users as $user) {
        if ($user['role'] === 'admin') {
            $adminExists = true;
            break;
        }
    }
    
    if (!$adminExists) {
        $users[] = [
            'id' => uniqid(),
            'name' => 'Administrator',
            'email' => 'admin@izumi-market.ru',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'role' => 'admin'
        ];
        file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

// ЗАКАЗЫ (из БД) 

/**
 * Получить список заказов из БД
 */
function getOrders() {
    try {
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                ORDER BY o.created_at DESC";
        return dbFetchAll($sql);
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Получить заказ по ID с позициями
 */
function getOrderWithItems($orderId) {
    try {
        $order = dbFetchOne(
            "SELECT o.*, u.name as user_name, u.email as user_email 
             FROM orders o 
             LEFT JOIN users u ON o.user_id = u.id 
             WHERE o.id = :id",
            [':id' => $orderId]
        );
        
        if ($order) {
            $items = dbFetchAll(
                "SELECT * FROM order_items WHERE order_id = :order_id",
                [':order_id' => $orderId]
            );
            $order['items'] = $items;
        }
        return $order;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Обновить статус заказа
 */
function updateOrderStatus($orderId, $status) {
    try {
        return dbUpdate(
            'orders',
            ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')],
            'id = :id',
            [':id' => $orderId]
        );
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Получить статистику по заказам
 */
function getOrdersStats() {
    try {
        $total = dbCount("SELECT COUNT(*) FROM orders");
        $new = dbCount("SELECT COUNT(*) FROM orders WHERE status = 'new'");
        $processing = dbCount("SELECT COUNT(*) FROM orders WHERE status = 'processing'");
        $shipped = dbCount("SELECT COUNT(*) FROM orders WHERE status = 'shipped'");
        $delivered = dbCount("SELECT COUNT(*) FROM orders WHERE status = 'delivered'");
        $cancelled = dbCount("SELECT COUNT(*) FROM orders WHERE status = 'cancelled'");
        
        return [
            'total' => $total,
            'new' => $new,
            'processing' => $processing,
            'shipped' => $shipped,
            'delivered' => $delivered,
            'cancelled' => $cancelled
        ];
    } catch (Exception $e) {
        return [
            'total' => 0,
            'new' => 0,
            'processing' => 0,
            'shipped' => 0,
            'delivered' => 0,
            'cancelled' => 0
        ];
    }
}

// ОБРАЩЕНИЯ (из JSON) 

/**
 * Получить список обращений
 */
function getFeedbacks() {
    if (!file_exists(FEEDBACK_FILE)) {
        return [];
    }
    
    $content = file_get_contents(FEEDBACK_FILE);
    $feedbacks = json_decode($content, true);
    
    return is_array($feedbacks) ? $feedbacks : [];
}

/**
 * Обновить статус обращения
 */
function updateFeedbackStatus($feedbackId, $newStatus) {
    $feedbacks = getFeedbacks();
    
    foreach ($feedbacks as &$feedback) {
        if ($feedback['id'] === $feedbackId) {
            $feedback['status'] = $newStatus;
            break;
        }
    }
    
    file_put_contents(FEEDBACK_FILE, json_encode($feedbacks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return true;
}

/**
 * Удалить обращение
 */
function deleteFeedback($feedbackId) {
    $feedbacks = getFeedbacks();
    
    $feedbacks = array_filter($feedbacks, function($feedback) use ($feedbackId) {
        return $feedback['id'] !== $feedbackId;
    });
    
    $feedbacks = array_values($feedbacks);
    file_put_contents(FEEDBACK_FILE, json_encode($feedbacks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return true;
}

// ФУНКЦИИ ДЛЯ FAQ (из JSON)

/**
 * Получить все вопросы и ответы
 */
function getFaqItems() {
    if (!file_exists(FAQ_FILE)) {
        return [];
    }
    
    $content = file_get_contents(FAQ_FILE);
    $items = json_decode($content, true);
    
    return is_array($items) ? $items : [];
}

/**
 * Сохранить вопросы и ответы
 */
function saveFaqItems($items) {
    file_put_contents(FAQ_FILE, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return true;
}

/**
 * Добавить новый вопрос
 */
function addFaqQuestion($question, $name = 'Гость') {
    $items = getFaqItems();
    
    $items[] = [
        'id' => uniqid(),
        'question' => trim($question),
        'answer' => '',
        'name' => trim($name),
        'created_at' => date('Y-m-d H:i:s'),
        'status' => 'pending'
    ];
    
    saveFaqItems($items);
    return true;
}

/**
 * Обновить ответ на вопрос
 */
function updateFaqAnswer($id, $answer) {
    $items = getFaqItems();
    
    foreach ($items as &$item) {
        if ($item['id'] === $id) {
            $item['answer'] = trim($answer);
            $item['status'] = 'published';
            break;
        }
    }
    
    saveFaqItems($items);
    return true;
}

/**
 * Удалить вопрос
 */
function deleteFaqItem($id) {
    $items = getFaqItems();
    
    $items = array_filter($items, function($item) use ($id) {
        return $item['id'] !== $id;
    });
    
    $items = array_values($items);
    saveFaqItems($items);
    return true;
}

/**
 * Получить только опубликованные вопросы
 */
function getPublishedFaqs() {
    $items = getFaqItems();
    
    return array_filter($items, function($item) {
        return $item['status'] === 'published';
    });
}

/**
 * Получить вопросы, ожидающие ответа
 */
function getPendingFaqs() {
    $items = getFaqItems();
    
    return array_filter($items, function($item) {
        return $item['status'] === 'pending';
    });
}

// Создаем админа при первом запуске
createAdminIfNotExists();
?>