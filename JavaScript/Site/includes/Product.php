<?php
require_once __DIR__ . '/../config/database.php';

class Product {
    
    /**
     * Получить товары с пагинацией, фильтрацией, сортировкой и поиском
     */
    public static function getProducts($page = 1, $perPage = 12, $filters = [], $sort = 'newest', $search = '') {
        $pdo = getDBConnection();
        $offset = ($page - 1) * $perPage;
        
        // Базовый запрос (без параметров)
        $where = "p.is_active = 1";
        $params = [];
        
        // Поиск
        if (!empty($search)) {
            $searchParam = '%' . $search . '%';
            $where .= " AND (p.name LIKE ? OR p.description LIKE ? OR p.sku LIKE ?)";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
        }
        
        // Фильтр по категории
        if (!empty($filters['category_id'])) {
            $where .= " AND p.category_id = ?";
            $params[] = (int)$filters['category_id'];
        }
        
        // Фильтр по цене
        if (!empty($filters['price_min'])) {
            $where .= " AND p.price >= ?";
            $params[] = (float)$filters['price_min'];
        }
        if (!empty($filters['price_max'])) {
            $where .= " AND p.price <= ?";
            $params[] = (float)$filters['price_max'];
        }
        
        // Фильтр по новинкам
        if (!empty($filters['is_new'])) {
            $where .= " AND p.is_new = 1";
        }
        
        // Фильтр по популярным
        if (!empty($filters['is_popular'])) {
            $where .= " AND p.is_popular = 1";
        }
        
        // Фильтр по наличию
        if (!empty($filters['in_stock'])) {
            $where .= " AND p.stock > 0";
        }
        
        // Сортировка
        $orderBy = "ORDER BY p.created_at DESC, p.id DESC";
        switch ($sort) {
            case 'price_asc':
                $orderBy = "ORDER BY p.price ASC";
                break;
            case 'price_desc':
                $orderBy = "ORDER BY p.price DESC";
                break;
            case 'popular':
                $orderBy = "ORDER BY p.views DESC, p.id DESC";
                break;
            case 'name_asc':
                $orderBy = "ORDER BY p.name ASC";
                break;
            case 'name_desc':
                $orderBy = "ORDER BY p.name DESC";
                break;
            case 'newest':
            default:
                $orderBy = "ORDER BY p.created_at DESC, p.id DESC";
                break;
        }
        
        // Полный SQL запрос
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE {$where} 
                {$orderBy} 
                LIMIT ? OFFSET ?";
        
        // SQL для подсчета количества
        $countSql = "SELECT COUNT(*) 
                     FROM products p 
                     LEFT JOIN categories c ON p.category_id = c.id 
                     WHERE {$where}";
        
        // Добавляем параметры для лимита и оффсета
        $queryParams = array_merge($params, [$perPage, $offset]);
        
        try {
            // Получаем общее количество
            $stmt = $pdo->prepare($countSql);
            foreach ($params as $i => $param) {
                $stmt->bindValue($i + 1, $param);
            }
            $stmt->execute();
            $total = (int) $stmt->fetchColumn();
            
            // Получаем товары
            $stmt = $pdo->prepare($sql);
            foreach ($queryParams as $i => $param) {
                $stmt->bindValue($i + 1, $param);
            }
            $stmt->execute();
            $items = $stmt->fetchAll();
            
        } catch (PDOException $e) {
            // Если ошибка - пробуем без параметров (для отладки)
            error_log("SQL Error: " . $e->getMessage());
            $items = [];
            $total = 0;
        }
        
        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $total > 0 ? ceil($total / $perPage) : 1
        ];
    }
    
    /**
     * Получить товар по ID
     */
    public static function getById($id) {
        $pdo = getDBConnection();
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = ? AND p.is_active = 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Получить товар по SLUG
     */
    public static function getBySlug($slug) {
        $pdo = getDBConnection();
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.slug = ? AND p.is_active = 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }
    
    /**
     * Получить новинки
     */
    public static function getNewProducts($limit = 5) {
        $pdo = getDBConnection();
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.is_active = 1 AND p.is_new = 1 
                ORDER BY p.created_at DESC 
                LIMIT ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([(int)$limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Получить популярные товары
     */
    public static function getPopularProducts($limit = 5) {
        $pdo = getDBConnection();
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.is_active = 1 AND p.is_popular = 1 
                ORDER BY p.views DESC 
                LIMIT ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([(int)$limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Получить товары категории
     */
    public static function getByCategory($categoryId, $limit = 10) {
        $pdo = getDBConnection();
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.is_active = 1 AND p.category_id = ? 
                ORDER BY p.id DESC 
                LIMIT ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([(int)$categoryId, (int)$limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Увеличить счетчик просмотров
     */
    public static function incrementViews($id) {
        $pdo = getDBConnection();
        $sql = "UPDATE products SET views = views + 1 WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
    }
    
    /**
     * Получить все категории
     */
    public static function getCategories() {
        $pdo = getDBConnection();
        $sql = "SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order, name";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Получить категорию по ID
     */
    public static function getCategoryById($id) {
        $pdo = getDBConnection();
        $sql = "SELECT * FROM categories WHERE id = ? AND is_active = 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}