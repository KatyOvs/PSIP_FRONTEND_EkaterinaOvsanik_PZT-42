<?php
require_once __DIR__ . '/../config/database.php';

class Cart {
    
    /**
     * Получить корзину пользователя
     */
    public static function getCart($userId) {
        $pdo = getDBConnection();
        $sql = "SELECT c.*, p.name as product_name, p.price, p.image, 
                d.name as design_name, d.image as design_image
                FROM cart c
                JOIN products p ON c.product_id = p.id
                LEFT JOIN designs d ON c.design_id = d.id
                WHERE c.user_id = ?
                ORDER BY c.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Получить общую сумму корзины
     */
    public static function getTotal($userId) {
        $pdo = getDBConnection();
        $sql = "SELECT SUM(c.quantity * p.price) as total 
                FROM cart c 
                JOIN products p ON c.product_id = p.id 
                WHERE c.user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    /**
     * Получить количество товаров в корзине
     */
    public static function getCount($userId) {
        $pdo = getDBConnection();
        $sql = "SELECT SUM(quantity) as count FROM cart WHERE user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }
    
    /**
     * Добавить товар в корзину
     */
    public static function add($userId, $productId, $quantity = 1, $designId = null, $customText = null) {
        $pdo = getDBConnection();
        
        // Проверяем, есть ли уже такой товар в корзине
        $sql = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId, $productId]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Обновляем количество
            $newQuantity = $existing['quantity'] + $quantity;
            $sql = "UPDATE cart SET quantity = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$newQuantity, $existing['id']]);
            return $existing['id'];
        } else {
            // Добавляем новый товар
            $sql = "INSERT INTO cart (user_id, product_id, quantity, design_id, custom_text, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, ?, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$userId, $productId, $quantity, $designId, $customText]);
            return $pdo->lastInsertId();
        }
    }
    
    /**
     * Обновить количество товара в корзине
     */
    public static function updateQuantity($userId, $productId, $quantity) {
        $pdo = getDBConnection();
        if ($quantity <= 0) {
            return self::remove($userId, $productId);
        }
        $sql = "UPDATE cart SET quantity = ?, updated_at = NOW() WHERE user_id = ? AND product_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$quantity, $userId, $productId]);
        return $stmt->rowCount();
    }
    
    /**
     * Удалить товар из корзины
     */
    public static function remove($userId, $productId) {
        $pdo = getDBConnection();
        $sql = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId, $productId]);
        return $stmt->rowCount();
    }
    
    /**
     * Очистить корзину
     */
    public static function clear($userId) {
        $pdo = getDBConnection();
        $sql = "DELETE FROM cart WHERE user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->rowCount();
    }
}