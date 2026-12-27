<?php
session_start();
require_once __DIR__ . '/includes/Product.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 12;

$filters = [];
if (isset($_GET['category_id']) && $_GET['category_id']) {
    $filters['category_id'] = (int)$_GET['category_id'];
}
if (isset($_GET['price_min']) && $_GET['price_min']) {
    $filters['price_min'] = (float)$_GET['price_min'];
}
if (isset($_GET['price_max']) && $_GET['price_max']) {
    $filters['price_max'] = (float)$_GET['price_max'];
}
if (isset($_GET['is_new']) && $_GET['is_new']) {
    $filters['is_new'] = 1;
}
if (isset($_GET['is_popular']) && $_GET['is_popular']) {
    $filters['is_popular'] = 1;
}
if (isset($_GET['in_stock']) && $_GET['in_stock']) {
    $filters['in_stock'] = 1;
}

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$result = Product::getProducts($page, $perPage, $filters, $sort, $search);
$categories = Product::getCategories();

// Получаем корзину
$cartCount = 0;
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/includes/Cart.php';
    $cartCount = Cart::getCount($_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог товаров | Izumi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .catalog-container {
            max-width: 1220px;
            margin: 40px auto;
            padding: 0 15px;
        }
        .catalog-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .catalog-header h1 {
            font-size: 36px;
            font-weight: 600;
            color: var(--color-dark);
        }
        .catalog-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
            padding: 20px;
            background: var(--color-light-bg);
            border-radius: 8px;
            align-items: center;
        }
        .catalog-toolbar .search-box {
            flex: 1;
            min-width: 200px;
        }
        .catalog-toolbar .search-box input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #CBDFF0;
            border-radius: 30px;
            font-family: var(--font-family);
            font-size: 14px;
        }
        .catalog-toolbar .search-box input:focus {
            outline: none;
            border-color: var(--color-primary);
        }
        .catalog-toolbar select {
            padding: 10px 15px;
            border: 1px solid #CBDFF0;
            border-radius: 30px;
            font-family: var(--font-family);
            font-size: 14px;
            background: white;
            cursor: pointer;
        }
        .catalog-toolbar select:focus {
            outline: none;
            border-color: var(--color-primary);
        }
        .catalog-toolbar .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .catalog-toolbar .filters label {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            cursor: pointer;
        }
        .catalog-toolbar .filters input[type="checkbox"] {
            accent-color: var(--color-primary);
        }
        .catalog-toolbar .clear-filters {
            color: var(--color-primary);
            text-decoration: none;
            font-size: 14px;
        }
        .catalog-toolbar .clear-filters:hover {
            text-decoration: underline;
        }
        .products-grid-catalog {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        .product-card-catalog {
            transition: transform 0.2s;
        }
        .product-card-catalog:hover {
            transform: translateY(-5px);
        }
        .product-card-catalog .product-image {
            width: 100%;
            aspect-ratio: 220/240;
            border: 1px solid var(--color-black);
            overflow: hidden;
        }
        .product-card-catalog .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .product-card-catalog .product-info {
            padding: 10px 0;
        }
        .product-card-catalog .product-name {
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 5px;
        }
        .product-card-catalog .product-name a {
            color: var(--color-dark);
            text-decoration: none;
        }
        .product-card-catalog .product-name a:hover {
            color: var(--color-primary);
        }
        .product-card-catalog .product-price {
            font-size: 18px;
            font-weight: 600;
            color: var(--color-primary);
        }
        .product-card-catalog .product-old-price {
            font-size: 14px;
            color: var(--color-gray);
            text-decoration: line-through;
            margin-right: 10px;
        }
        .product-card-catalog .product-category {
            font-size: 12px;
            color: var(--color-gray);
        }
        .product-card-catalog .add-to-cart-btn {
            margin-top: 10px;
            padding: 8px 20px;
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 30px;
            font-family: var(--font-family);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }
        .product-card-catalog .add-to-cart-btn:hover {
            background: var(--color-primary-dark);
        }
        .product-card-catalog .product-badges {
            display: flex;
            gap: 5px;
            margin-top: 5px;
        }
        .product-card-catalog .badge {
            padding: 2px 10px;
            font-size: 10px;
            font-weight: 600;
            border-radius: 12px;
            text-transform: uppercase;
        }
        .badge-new {
            background: rgba(0, 184, 148, 0.2);
            color: #00b894;
        }
        .badge-popular {
            background: rgba(243, 156, 18, 0.2);
            color: #f39c12;
        }
        .badge-sale {
            background: rgba(255, 71, 87, 0.2);
            color: #ff4757;
        }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }
        .pagination a, .pagination span {
            padding: 8px 15px;
            border: 1px solid #CBDFF0;
            border-radius: 30px;
            text-decoration: none;
            color: var(--color-dark);
            transition: all 0.2s;
            font-size: 14px;
        }
        .pagination a:hover {
            border-color: var(--color-primary);
            color: var(--color-primary);
        }
        .pagination .active {
            background: var(--color-primary);
            color: white;
            border-color: var(--color-primary);
        }
        .pagination .disabled {
            color: var(--color-gray);
            cursor: not-allowed;
        }
        .empty-result {
            text-align: center;
            padding: 60px 20px;
            color: var(--color-gray);
        }
        .empty-result h3 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .cart-counter {
            position: relative;
        }
        .cart-counter .count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--color-danger);
            color: white;
            font-size: 10px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
        @media (max-width: 768px) {
            .catalog-toolbar {
                flex-direction: column;
                align-items: stretch;
            }
            .catalog-toolbar .filters {
                flex-wrap: wrap;
            }
            .products-grid-catalog {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
        }
        @media (max-width: 480px) {
            .products-grid-catalog {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
            .product-card-catalog .product-name {
                font-size: 13px;
            }
            .product-card-catalog .product-price {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <!-- Хедер (такой же как на основном сайте) -->
    <header class="header">
        <div class="header__line header__line--top"></div>
        <div class="header__container">
            <div class="header__top">
                <div class="header__search">
                    <form action="catalog.php" method="GET" style="display:flex;width:100%;">
                        <input type="text" name="search" placeholder="Поиск товаров..." value="<?php echo htmlspecialchars($search); ?>" class="header__search-input">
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
                    <a href="cart.php" class="header__icon-btn cart-counter" aria-label="Корзина">
                        <img src="img/cart.png" alt="Корзина" class="header__icon-img header__icon-img--cart">
                        <?php if ($cartCount > 0): ?>
                            <span class="count"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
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
                <li><a href="cart.php">Корзина</a></li>
                    <li><a href="faq.php">Вопрос-Ответ</a></li>
                    <li><a href="#feedback-popup" id="feedback-link">Обратная связь</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="catalog-container">
            <div class="catalog-header">
                <h1>Каталог продукции</h1>
            </div>

            <!-- Панель инструментов -->
            <div class="catalog-toolbar">
                <div class="search-box">
                    <form method="GET" action="catalog.php" style="display:flex;gap:5px;">
                        <input type="text" name="search" placeholder="Поиск товаров..." value="<?php echo htmlspecialchars($search); ?>">
                        <?php foreach ($filters as $key => $value): ?>
                            <?php if ($key !== 'search' && $key !== 'page'): ?>
                                <input type="hidden" name="<?php echo $key; ?>" value="<?php echo htmlspecialchars($value); ?>">
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <button type="submit" style="padding:10px 20px;background:var(--color-primary);color:white;border:none;border-radius:30px;cursor:pointer;font-family:var(--font-family);">Найти</button>
                    </form>
                </div>

                <select name="sort" onchange="this.form.submit()" form="filter-form">
                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Новинки</option>
                    <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Популярные</option>
                    <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Цена: по возрастанию</option>
                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Цена: по убыванию</option>
                    <option value="name_asc" <?php echo $sort === 'name_asc' ? 'selected' : ''; ?>>Название: А-Я</option>
                    <option value="name_desc" <?php echo $sort === 'name_desc' ? 'selected' : ''; ?>>Название: Я-А</option>
                </select>

                <div class="filters">
                    <label>
                        <input type="checkbox" name="is_new" value="1" form="filter-form" <?php echo !empty($filters['is_new']) ? 'checked' : ''; ?>>
                        Новинки
                    </label>
                    <label>
                        <input type="checkbox" name="is_popular" value="1" form="filter-form" <?php echo !empty($filters['is_popular']) ? 'checked' : ''; ?>>
                        Популярные
                    </label>
                    <label>
                        <input type="checkbox" name="in_stock" value="1" form="filter-form" <?php echo !empty($filters['in_stock']) ? 'checked' : ''; ?>>
                        В наличии
                    </label>
                </div>

                <form id="filter-form" method="GET" action="catalog.php" style="display:none;">
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                    <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
                    <?php if (!empty($filters['category_id'])): ?>
                        <input type="hidden" name="category_id" value="<?php echo $filters['category_id']; ?>">
                    <?php endif; ?>
                    <?php if (!empty($filters['price_min'])): ?>
                        <input type="hidden" name="price_min" value="<?php echo $filters['price_min']; ?>">
                    <?php endif; ?>
                    <?php if (!empty($filters['price_max'])): ?>
                        <input type="hidden" name="price_max" value="<?php echo $filters['price_max']; ?>">
                    <?php endif; ?>
                </form>

                <?php if (!empty($filters) || !empty($search)): ?>
                    <a href="catalog.php" class="clear-filters">Сбросить фильтры</a>
                <?php endif; ?>
            </div>

            <!-- Фильтр по категориям -->
            <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;">
                <a href="catalog.php" class="category-filter" style="padding:8px 16px;border:1px solid #CBDFF0;border-radius:30px;text-decoration:none;color:var(--color-dark);font-size:14px;transition:all 0.2s;<?php echo empty($filters['category_id']) ? 'background:var(--color-primary);color:white;border-color:var(--color-primary);' : ''; ?>">
                    Все
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="?category_id=<?php echo $cat['id']; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo urlencode($sort); ?>" 
                       class="category-filter" 
                       style="padding:8px 16px;border:1px solid #CBDFF0;border-radius:30px;text-decoration:none;color:var(--color-dark);font-size:14px;transition:all 0.2s;<?php echo (!empty($filters['category_id']) && $filters['category_id'] == $cat['id']) ? 'background:var(--color-primary);color:white;border-color:var(--color-primary);' : ''; ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Сетка товаров -->
            <?php if (empty($result['items'])): ?>
                <div class="empty-result">
                    <h3>Товары не найдены</h3>
                    <p>Попробуйте изменить параметры поиска или фильтрации</p>
                </div>
            <?php else: ?>
                <div class="products-grid-catalog">
                    <?php foreach ($result['items'] as $product): ?>
                        <div class="product-card-catalog">
                            <div class="product-image">
                                <a href="product.php?slug=<?php echo htmlspecialchars($product['slug']); ?>">
                                    <img src="img/<?php echo htmlspecialchars($product['image'] ?? 'product.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </a>
                            </div>
                            <div class="product-info">
                                <div class="product-badges">
                                    <?php if ($product['is_new']): ?>
                                        <span class="badge badge-new">Новинка</span>
                                    <?php endif; ?>
                                    <?php if ($product['is_popular']): ?>
                                        <span class="badge badge-popular">Хит</span>
                                    <?php endif; ?>
                                    <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                                        <span class="badge badge-sale">Скидка</span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-name">
                                    <a href="product.php?slug=<?php echo htmlspecialchars($product['slug']); ?>">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </div>
                                <div class="product-category"><?php echo htmlspecialchars($product['category_name'] ?? ''); ?></div>
                                <div>
                                    <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                                        <span class="product-old-price"><?php echo number_format($product['old_price'], 0, '', ' '); ?> ₽</span>
                                    <?php endif; ?>
                                    <span class="product-price"><?php echo number_format($product['price'], 0, '', ' '); ?> ₽</span>
                                </div>
<form action="cart.php" method="POST" style="display:inline;">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
    <input type="hidden" name="quantity" value="1">
    <input type="hidden" name="redirect" value="catalog.php">
    <button type="submit" class="add-to-cart-btn">В корзину</button>
</form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Пагинация -->
                <?php if ($result['totalPages'] > 1): ?>
                    <div class="pagination">
                        <?php if ($result['page'] > 1): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $result['page'] - 1])); ?>">←</a>
                        <?php else: ?>
                            <span class="disabled">←</span>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $result['totalPages']; $i++): ?>
                            <?php if ($i == $result['page']): ?>
                                <span class="active"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($result['page'] < $result['totalPages']): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $result['page'] + 1])); ?>">→</a>
                        <?php else: ?>
                            <span class="disabled">→</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div style="text-align:center;color:var(--color-gray);font-size:14px;margin-top:10px;">
                    Найдено товаров: <?php echo $result['total']; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <div class="footer__strip">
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