-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Июн 26 2026 г., 15:40
-- Версия сервера: 9.6.0
-- Версия PHP: 8.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `izumi_market`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `design_id` int DEFAULT NULL,
  `custom_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `parent_id` int DEFAULT NULL,
  `sort_order` int DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `parent_id`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Термосы', 'termosy', 'Термосы для детей и взрослых', NULL, 1, 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(2, 'Керамика', 'keramika', 'Керамическая посуда', NULL, 2, 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(3, 'Пластик', 'plastik', 'Пластиковые изделия', NULL, 3, 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(4, 'Металлоизделия', 'metalloizdeliya', 'Металлические изделия', NULL, 4, 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(5, 'Текстиль', 'tekstil', 'Текстильные изделия', NULL, 5, 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(6, 'Наборы', 'nabory', 'Готовые наборы посуды', NULL, 6, 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27');

-- --------------------------------------------------------

--
-- Структура таблицы `designs`
--

CREATE TABLE `designs` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` enum('children','women','men','universal') COLLATE utf8mb4_unicode_ci DEFAULT 'universal',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `designs`
--

INSERT INTO `designs` (`id`, `name`, `slug`, `image`, `category`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Зайка', 'zayka', 'kiddesign.jpg', 'children', 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(2, 'Единорог', 'edinorog', 'kiddesign.jpg', 'children', 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(3, 'Цветы', 'cvety', 'kiddesign.jpg', 'women', 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(4, 'Космос', 'kosmos', 'kiddesign.jpg', 'men', 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(5, 'Сила', 'sila', 'kiddesign.jpg', 'men', 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(6, 'Бабочки', 'babochki', 'kiddesign.jpg', 'women', 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(7, 'Дракон', 'drakon', 'kiddesign.jpg', 'children', 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(8, 'Лес', 'les', 'kiddesign.jpg', 'universal', 1, '2026-06-24 22:46:27', '2026-06-24 22:46:27');

-- --------------------------------------------------------

--
-- Структура таблицы `faq`
--

CREATE TABLE `faq` (
  `id` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Гость',
  `status` enum('pending','published') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `feedback`
--

CREATE TABLE `feedback` (
  `id` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('new','processing','completed') COLLATE utf8mb4_unicode_ci DEFAULT 'new',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('new','processing','shipped','delivered','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'new',
  `payment_status` enum('pending','paid','failed') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `payment_method` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_method` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tracking_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `total_amount`, `status`, `payment_status`, `payment_method`, `shipping_address`, `shipping_method`, `tracking_number`, `comment`, `created_at`, `updated_at`) VALUES
('6a3c3e933f794', '6a2a532470395', 'IZ-20260624-33F78E', 9660.00, 'shipped', 'pending', 'card', 'Ул. Курчатова домой мне', 'courier', NULL, '324234241', '2026-06-24 23:31:15', '2026-06-24 23:41:20'),
('6a3c4357da461', '6a2a532470395', 'IZ-20260624-7DA455', 1590.00, 'new', 'pending', 'cash', 'глпнлнпгл', 'pickup', NULL, 'шлшлпнглг', '2026-06-24 23:51:35', '2026-06-24 23:51:35'),
('6a3d0b64e31d4', 'user_6a3d0a90ce805', 'IZ-20260625-4E31C7', 9030.00, 'shipped', 'pending', 'online', 'Дом', 'pickup', NULL, 'аукауцкакуцацукауцка', '2026-06-25 14:05:08', '2026-06-25 14:05:46'),
('6a3d185cdfd10', 'user_6a3d17d4d1aa6', 'IZ-20260625-CDFD0B', 8970.00, 'shipped', 'pending', 'online', 'ujhjl', 'pickup', NULL, 'erfcecfec', '2026-06-25 15:00:28', '2026-06-25 15:01:04'),
('6a3d93a019f45', '6a2a532470395', 'IZ-20260625-019F3B', 1590.00, 'new', 'pending', 'card', 'ewdwdqwdw', 'pickup', NULL, 'dwdwdw', '2026-06-25 23:46:24', '2026-06-25 23:46:24');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `design_id` int DEFAULT NULL,
  `custom_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_price`, `quantity`, `design_id`, `custom_text`, `total`, `created_at`) VALUES
(1, '6a3c3e933f794', 4, 'Тарелка детская \"Единорог\"', 690.00, 1, NULL, NULL, 690.00, '2026-06-24 23:31:15'),
(2, '6a3c3e933f794', 6, 'Набор посуды \"Для девочки\"', 2990.00, 3, NULL, NULL, 8970.00, '2026-06-24 23:31:15'),
(3, '6a3c4357da461', 5, 'Спортивная бутылка \"Сила\"', 1590.00, 1, NULL, NULL, 1590.00, '2026-06-24 23:51:35'),
(4, '6a3d0b64e31d4', 3, 'Ланч-бокс \"Космос\"', 1290.00, 7, NULL, NULL, 9030.00, '2026-06-25 14:05:08'),
(5, '6a3d185cdfd10', 6, 'Набор посуды \"Для девочки\"', 2990.00, 3, NULL, NULL, 8970.00, '2026-06-25 15:00:28'),
(6, '6a3d93a019f45', 5, 'Спортивная бутылка \"Сила\"', 1590.00, 1, NULL, NULL, 1590.00, '2026-06-25 23:46:24');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `old_price` decimal(10,2) DEFAULT NULL,
  `stock` int DEFAULT '0',
  `sku` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `images` json DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `is_new` tinyint(1) DEFAULT '0',
  `is_popular` tinyint(1) DEFAULT '0',
  `views` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `price`, `old_price`, `stock`, `sku`, `image`, `images`, `category_id`, `is_active`, `is_new`, `is_popular`, `views`, `created_at`, `updated_at`) VALUES
(1, 'Детский термос \"Зайка\"', 'detskiy-termos-zayka', 'Термос для детей с дизайном \"Зайка\". Объем 350 мл.', 1490.00, 1890.00, 25, 'TH-001', 'product.jpg', NULL, 1, 1, 1, 1, 0, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(2, 'Кружка керамическая \"Цветы\"', 'kruzhka-keramicheskaya-cvety', 'Керамическая кружка с дизайном \"Цветы\". Объем 300 мл.', 890.00, NULL, 50, 'KR-002', 'product.jpg', NULL, 2, 1, 0, 1, 0, '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
(3, 'Ланч-бокс \"Космос\"', 'lanch-boks-kosmos', 'Ланч-бокс с дизайном \"Космос\". Объем 500 мл.', 1290.00, NULL, 23, 'LB-003', 'product.jpg', NULL, 3, 1, 1, 0, 0, '2026-06-24 22:46:27', '2026-06-25 14:05:08'),
(4, 'Тарелка детская \"Единорог\"', 'tarelka-detskaya-edinorog', 'Детская тарелка с дизайном \"Единорог\".', 690.00, 890.00, 39, 'TR-004', 'product.jpg', NULL, 2, 1, 0, 0, 0, '2026-06-24 22:46:27', '2026-06-24 23:31:15'),
(5, 'Спортивная бутылка \"Сила\"', 'sportivnaya-butylka-sila', 'Спортивная бутылка с дизайном \"Сила\". Объем 750 мл.', 1590.00, NULL, 18, 'SB-005', 'product.jpg', NULL, 3, 1, 0, 1, 0, '2026-06-24 22:46:27', '2026-06-25 23:46:24'),
(6, 'Набор посуды \"Для девочки\"', 'nabor-posudy-dlya-devochki', 'Набор посуды для девочки: тарелка, кружка, термос.', 2990.00, 3990.00, 9, 'NB-006', 'product.jpg', NULL, 6, 1, 1, 1, 0, '2026-06-24 22:46:27', '2026-06-25 15:00:28');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `role`, `created_at`, `updated_at`) VALUES
('6a2a532470395', 'Екатерина', 'ekaterinaovsanik7@gmail.com', '$2y$12$jbFnx54A0c81r0RaTwj3MOcOye6utbW16xqhtyut1yo3XPvVe3t82', NULL, NULL, 'user', '2026-06-24 23:17:46', '2026-06-24 23:17:46'),
('6a3c39d566c42', 'Новый', 'ovaianike@yandex.by', '$2y$12$g4UHDJRLjnXPyGSpxBEBm.qt1Eq7pVvth43POi4xF.iikJ5HRPrji', NULL, NULL, 'user', '2026-06-24 23:17:46', '2026-06-24 23:17:46'),
('admin', 'Администратор', 'admin@izumi-market.ru', '$2y$12$KzaO0y9haIxf55h56PN8RuDEldesjF1h4iVaQ33XQ4lYgtuThGCmy', NULL, NULL, 'admin', '2026-06-24 22:46:27', '2026-06-24 22:46:27'),
('user_6a3c3d151f3be', 'USER', 'new@gmail.com', '$2y$12$jC1TTg7FJaAT9HbWFrqZCeGKIENWm5BHZqUGFw/Pq3CKxpWwjHZc2', NULL, NULL, 'user', '2026-06-24 23:24:53', '2026-06-24 23:24:53'),
('user_6a3d0a90ce805', 'Юзер', 'newpost@email.com', '$2y$12$zeK7j.IkLk.xPUWwibeoberegm8MVZIL0E9mEvLavUdelZZjC2edC', NULL, NULL, 'user', '2026-06-25 14:01:37', '2026-06-25 14:01:37'),
('user_6a3d17d4d1aa6', 'НОвый', 'email@email.com', '$2y$12$IYwcMETsaGc4XWYLDD4Qy.zaV/1HQ8pl7QZi/eJMinlPH.GG42X/6', NULL, NULL, 'user', '2026-06-25 14:58:13', '2026-06-25 14:58:13'),
('user1', 'Тестовый пользователь', 'user@test.com', '$2y$12$6P1K7tQ3Y8VZ2XW4N5M6O7P8Q9R0S1T2U3V4W5X6Y7Z8A9B0C1D2E3F4G5H6', NULL, NULL, 'user', '2026-06-24 23:07:43', '2026-06-24 23:07:43');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_product` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `design_id` (`design_id`),
  ADD KEY `idx_user` (`user_id`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_slug` (`slug`),
  ADD KEY `idx_parent` (`parent_id`);

--
-- Индексы таблицы `designs`
--
ALTER TABLE `designs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_category` (`category`);

--
-- Индексы таблицы `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`);

--
-- Индексы таблицы `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_email` (`email`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_order_number` (`order_number`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `design_id` (`design_id`),
  ADD KEY `idx_order` (`order_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_slug` (`slug`),
  ADD KEY `idx_price` (`price`),
  ADD KEY `idx_is_active` (`is_active`);
ALTER TABLE `products` ADD FULLTEXT KEY `idx_fulltext` (`name`,`description`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `designs`
--
ALTER TABLE `designs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_3` FOREIGN KEY (`design_id`) REFERENCES `designs` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`design_id`) REFERENCES `designs` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
