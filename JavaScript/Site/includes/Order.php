<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Cart.php';

class Order {
    
    /**
     * Создать заказ
     */
    public static function create($userId, $shippingAddress, $shippingMethod, $comment = '', $paymentMethod = 'cash') {
        $pdo = getDBConnection();
        
        try {
            $pdo->beginTransaction();
            
            // Получаем корзину
            $cart = Cart::getCart($userId);
            if (empty($cart)) {
                throw new Exception('Корзина пуста');
            }
            
            // Рассчитываем общую сумму
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            
            // Генерируем номер заказа
            $orderNumber = 'IZ-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
            $orderId = uniqid();
            
            // Создаем заказ
            dbInsert('orders', [
                'id' => $orderId,
                'user_id' => $userId,
                'order_number' => $orderNumber,
                'total_amount' => $total,
                'status' => 'new',
                'payment_status' => 'pending',
                'payment_method' => $paymentMethod,
                'shipping_address' => $shippingAddress,
                'shipping_method' => $shippingMethod,
                'comment' => $comment,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            // Создаем позиции заказа
            foreach ($cart as $item) {
                dbInsert('order_items', [
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'product_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'design_id' => $item['design_id'] ?? null,
                    'custom_text' => $item['custom_text'] ?? null,
                    'total' => $item['price'] * $item['quantity'],
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                
                // Уменьшаем остаток товара
                dbQuery(
                    "UPDATE products SET stock = stock - :quantity WHERE id = :product_id",
                    [':quantity' => $item['quantity'], ':product_id' => $item['product_id']]
                );
            }
            
            // Очищаем корзину
            Cart::clear($userId);
            
            $pdo->commit();
            return [
                'success' => true,
                'order_id' => $orderId,
                'order_number' => $orderNumber,
                'total' => $total
            ];
            
        } catch (Exception $e) {
            $pdo->rollBack();
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Получить заказы пользователя
     */
    public static function getUserOrders($userId, $page = 1, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT * FROM orders 
                WHERE user_id = :user_id 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";
        
        $items = dbFetchAll($sql, [
            ':user_id' => $userId,
            ':limit' => $perPage,
            ':offset' => $offset
        ]);
        
        $total = dbCount(
            "SELECT COUNT(*) FROM orders WHERE user_id = :user_id",
            [':user_id' => $userId]
        );
        
        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => ceil($total / $perPage)
        ];
    }
    
    /**
     * Получить заказ по ID
     */
    public static function getById($orderId, $userId = null) {
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE o.id = :order_id";
        if ($userId) {
            $sql .= " AND o.user_id = :user_id";
        }
        $params = [':order_id' => $orderId];
        if ($userId) {
            $params[':user_id'] = $userId;
        }
        return dbFetchOne($sql, $params);
    }
    
    /**
     * Получить позиции заказа
     */
    public static function getItems($orderId) {
        $sql = "SELECT * FROM order_items WHERE order_id = :order_id";
        return dbFetchAll($sql, [':order_id' => $orderId]);
    }
    
    /**
     * Обновить статус заказа (для админа)
     */
    public static function updateStatus($orderId, $status) {
        return dbUpdate(
            'orders',
            ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')],
            'id = :id',
            [':id' => $orderId]
        );
    }
}