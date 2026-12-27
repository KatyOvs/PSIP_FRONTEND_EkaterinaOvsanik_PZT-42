CREATE DATABASE IF NOT EXISTS izumi_market 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE izumi_market;

-- 1. Таблица пользователей
CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(32) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Таблица категорий
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    parent_id INT DEFAULT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_slug (slug),
    INDEX idx_parent (parent_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Таблица товаров
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    old_price DECIMAL(10, 2) DEFAULT NULL,
    stock INT DEFAULT 0,
    sku VARCHAR(100) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    images JSON DEFAULT NULL,
    category_id INT DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    is_new TINYINT(1) DEFAULT 0,
    is_popular TINYINT(1) DEFAULT 0,
    views INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_slug (slug),
    INDEX idx_price (price),
    INDEX idx_is_active (is_active),
    FULLTEXT idx_fulltext (name, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Таблица дизайнов
CREATE TABLE IF NOT EXISTS designs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    image VARCHAR(255) DEFAULT NULL,
    category ENUM('children', 'women', 'men', 'universal') DEFAULT 'universal',
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Таблица вопросов-ответов (FAQ)
CREATE TABLE IF NOT EXISTS faq (
    id VARCHAR(32) PRIMARY KEY,
    question TEXT NOT NULL,
    answer TEXT,
    name VARCHAR(100) DEFAULT 'Гость',
    status ENUM('pending', 'published') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Таблица обратной связи
CREATE TABLE IF NOT EXISTS feedback (
    id VARCHAR(32) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'processing', 'completed') DEFAULT 'new',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Таблица корзины
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(32) NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    design_id INT DEFAULT NULL,
    custom_text VARCHAR(255) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (design_id) REFERENCES designs(id) ON DELETE SET NULL,
    UNIQUE KEY uk_user_product (user_id, product_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Таблица заказов
CREATE TABLE IF NOT EXISTS orders (
    id VARCHAR(32) PRIMARY KEY,
    user_id VARCHAR(32) NOT NULL,
    order_number VARCHAR(20) NOT NULL UNIQUE,
    total_amount DECIMAL(10, 2) NOT NULL DEFAULT 0,
    status ENUM('new', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'new',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT NULL,
    shipping_address TEXT NOT NULL,
    shipping_method VARCHAR(50) DEFAULT NULL,
    tracking_number VARCHAR(100) DEFAULT NULL,
    comment TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_order_number (order_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Таблица позиций заказа
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(32) NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    design_id INT DEFAULT NULL,
    custom_text VARCHAR(255) DEFAULT NULL,
    total DECIMAL(10, 2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    FOREIGN KEY (design_id) REFERENCES designs(id) ON DELETE SET NULL,
    INDEX idx_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ВСТАВКА НАЧАЛЬНЫХ ДАННЫХ

-- Категории
INSERT INTO categories (name, slug, description, sort_order) VALUES
('Термосы', 'termosy', 'Термосы для детей и взрослых', 1),
('Керамика', 'keramika', 'Керамическая посуда', 2),
('Пластик', 'plastik', 'Пластиковые изделия', 3),
('Металлоизделия', 'metalloizdeliya', 'Металлические изделия', 4),
('Текстиль', 'tekstil', 'Текстильные изделия', 5),
('Наборы', 'nabory', 'Готовые наборы посуды', 6);

-- Товары (примеры)
INSERT INTO products (name, slug, description, price, old_price, stock, sku, image, category_id, is_active, is_new, is_popular) VALUES
('Детский термос "Зайка"', 'detskiy-termos-zayka', 'Термос для детей с дизайном "Зайка". Объем 350 мл.', 1490.00, 1890.00, 25, 'TH-001', 'product.jpg', 1, 1, 1, 1),
('Кружка керамическая "Цветы"', 'kruzhka-keramicheskaya-cvety', 'Керамическая кружка с дизайном "Цветы". Объем 300 мл.', 890.00, NULL, 50, 'KR-002', 'product.jpg', 2, 1, 0, 1),
('Ланч-бокс "Космос"', 'lanch-boks-kosmos', 'Ланч-бокс с дизайном "Космос". Объем 500 мл.', 1290.00, NULL, 30, 'LB-003', 'product.jpg', 3, 1, 1, 0),
('Тарелка детская "Единорог"', 'tarelka-detskaya-edinorog', 'Детская тарелка с дизайном "Единорог".', 690.00, 890.00, 40, 'TR-004', 'product.jpg', 2, 1, 0, 0),
('Спортивная бутылка "Сила"', 'sportivnaya-butylka-sila', 'Спортивная бутылка с дизайном "Сила". Объем 750 мл.', 1590.00, NULL, 20, 'SB-005', 'product.jpg', 3, 1, 0, 1),
('Набор посуды "Для девочки"', 'nabor-posudy-dlya-devochki', 'Набор посуды для девочки: тарелка, кружка, термос.', 2990.00, 3990.00, 15, 'NB-006', 'product.jpg', 6, 1, 1, 1);

-- Дизайны
INSERT INTO designs (name, slug, image, category) VALUES
('Зайка', 'zayka', 'kiddesign.jpg', 'children'),
('Единорог', 'edinorog', 'kiddesign.jpg', 'children'),
('Цветы', 'cvety', 'kiddesign.jpg', 'women'),
('Космос', 'kosmos', 'kiddesign.jpg', 'men'),
('Сила', 'sila', 'kiddesign.jpg', 'men'),
('Бабочки', 'babochki', 'kiddesign.jpg', 'women'),
('Дракон', 'drakon', 'kiddesign.jpg', 'children'),
('Лес', 'les', 'kiddesign.jpg', 'universal');

-- Администратор (пароль: admin123)
INSERT INTO users (id, name, email, password, role) VALUES
('admin', 'Администратор', 'admin@izumi-market.ru', '$2y$12$KzaO0y9haIxf55h56PN8RuDEldesjF1h4iVaQ33XQ4lYgtuThGCmy', 'admin');