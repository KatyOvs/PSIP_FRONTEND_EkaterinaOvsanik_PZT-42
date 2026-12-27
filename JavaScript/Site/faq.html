<?php
/**
 * Страница "Вопрос-Ответ"
 */

// Подключаем функции
require_once __DIR__ . '/admin/includes/functions.php';
// Получаем опубликованные вопросы
$faqs = getPublishedFaqs();

$successMessage = '';
$errorMessage = '';

// Обработка отправки вопроса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'ask_question') {
    $question = trim($_POST['question'] ?? '');
    $name = trim($_POST['name'] ?? 'Гость');
    
    if (strlen($question) < 10) {
        $errorMessage = 'Вопрос должен содержать минимум 10 символов';
    } else {
        addFaqQuestion($question, $name);
        $successMessage = 'Ваш вопрос отправлен! Мы ответим в ближайшее время.';
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вопрос-Ответ | Izumi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .faq-page-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 15px;
        }
        
        .faq-page-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .faq-page-header h1 {
            font-size: 36px;
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 10px;
        }
        
        .faq-page-header p {
            color: var(--color-gray);
            font-size: 16px;
        }
        
        .faq-item {
            border: 1px solid #CBDFF0;
            margin-bottom: 15px;
            border-radius: 8px;
            overflow: hidden;
            background: var(--color-white);
        }
        
        .faq-question {
            padding: 18px 25px;
            background: var(--color-light-bg);
            font-weight: 600;
            font-size: 17px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background var(--transition);
            user-select: none;
        }
        
        .faq-question:hover {
            background: #d5e4f0;
        }
        
        .faq-question .toggle-icon {
            font-size: 24px;
            color: var(--color-primary);
            transition: transform 0.3s ease;
            flex-shrink: 0;
            margin-left: 15px;
        }
        
        .faq-answer {
            padding: 0 25px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .faq-answer.active {
            padding: 20px 25px;
            max-height: 1000px;
        }
        
        .faq-answer p {
            font-size: 16px;
            line-height: 1.6;
            color: var(--color-dark);
        }
        
        .faq-empty {
            text-align: center;
            padding: 40px;
            color: var(--color-gray);
            font-size: 16px;
            border: 1px solid #CBDFF0;
            border-radius: 8px;
            background: var(--color-white);
        }
        
        .faq-form-section {
            margin-top: 50px;
            padding: 30px;
            border: 1px solid #CBDFF0;
            border-radius: 8px;
            background: var(--color-white);
        }
        
        .faq-form-section h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--color-dark);
        }
        
        .faq-form-section p {
            color: var(--color-gray);
            margin-bottom: 20px;
        }
        
        .faq-form .form-group {
            margin-bottom: 15px;
        }
        
        .faq-form .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            font-size: 14px;
            color: var(--color-dark);
        }
        
        .faq-form .form-group input,
        .faq-form .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #CBDFF0;
            border-radius: 8px;
            font-size: 16px;
            font-family: var(--font-family);
            transition: border-color var(--transition);
            box-sizing: border-box;
        }
        
        .faq-form .form-group input:focus,
        .faq-form .form-group textarea:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(125, 176, 217, 0.1);
        }
        
        .faq-form .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .faq-form .submit-btn {
            padding: 12px 40px;
            background: var(--color-primary);
            color: var(--color-white);
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background var(--transition);
            font-family: var(--font-family);
        }
        
        .faq-form .submit-btn:hover {
            background: var(--color-primary-dark);
        }
        
        .faq-success {
            padding: 15px 20px;
            background: rgba(0, 184, 148, 0.1);
            border: 1px solid rgba(0, 184, 148, 0.3);
            border-radius: 8px;
            color: var(--color-success);
            margin-bottom: 20px;
        }
        
        .faq-error {
            padding: 15px 20px;
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid rgba(255, 71, 87, 0.3);
            border-radius: 8px;
            color: var(--color-danger);
            margin-bottom: 20px;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 500;
            transition: color var(--transition);
        }
        
        .back-link:hover {
            color: var(--color-primary-dark);
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .faq-page-container {
                margin: 20px auto;
            }
            
            .faq-page-header h1 {
                font-size: 28px;
            }
            
            .faq-question {
                font-size: 15px;
                padding: 15px 20px;
            }
            
            .faq-answer.active {
                padding: 15px 20px;
            }
            
            .faq-form-section {
                padding: 20px;
            }
        }
        
        @media (max-width: 480px) {
            .faq-question {
                font-size: 14px;
                padding: 12px 15px;
            }
            
            .faq-form .submit-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Включаем хедер -->
    <header class="header">
        <div class="header__line header__line--top"></div>
        <div class="header__container">
            <div class="header__top">
                <div class="header__search">
                    <input type="text" placeholder="Поиск" class="header__search-input">
                    <button class="header__search-btn" aria-label="Искать">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="M21 21l-4.35-4.35"/>
                        </svg>
                    </button>
                </div>
                <div class="header__icons">
                    <button class="header__icon-btn" id="profile-btn" aria-label="Профиль">
                        <img src="img/auth.png" alt="Профиль" class="header__icon-img header__icon-img--profile">
                    </button>
                    <button class="header__icon-btn" aria-label="Избранное">
                        <img src="img/fav.png" alt="Избранное" class="header__icon-img header__icon-img--fav">
                    </button>
                    <button class="header__icon-btn" aria-label="Корзина">
                        <img src="img/cart.png" alt="Корзина" class="header__icon-img header__icon-img--cart">
                    </button>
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
                    <li><a href="index.html#catalog">Каталог продукции</a></li>
                    <li class="header__menu-spacer"></li>
                    <li><a href="index.html#onas">О нас</a></li>
                    <li><a href="faq.php">Вопрос-Ответ</a></li>
                    <li><a href="index.html#feedback-popup">Обратная связь</a></li>
                </ul>
            </nav>
        </div>
    </header>
    
    <main>
        <div class="faq-page-container">
            <div class="faq-page-header">
                <h1>Вопрос-Ответ</h1>
                <p>Здесь вы найдете ответы на часто задаваемые вопросы</p>
            </div>
            
            <?php if ($successMessage): ?>
                <div class="faq-success">
                    <?php echo htmlspecialchars($successMessage); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($errorMessage): ?>
                <div class="faq-error">
                    <?php echo htmlspecialchars($errorMessage); ?>
                </div>
            <?php endif; ?>
            
            <!-- Список вопросов и ответов -->
            <?php if (empty($faqs)): ?>
                <div class="faq-empty">
                    <p>Пока нет опубликованных вопросов. Задайте свой вопрос, и мы ответим на него в ближайшее время!</p>
                </div>
            <?php else: ?>
                <?php foreach ($faqs as $faq): ?>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleAnswer(this)">
                            <span><?php echo htmlspecialchars($faq['question']); ?></span>
                            <span class="toggle-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p><?php echo nl2br(htmlspecialchars($faq['answer'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <!-- Форма для отправки вопроса -->
            <div class="faq-form-section">
                <h2>Задать вопрос</h2>
                <p>Если вы не нашли ответ на свой вопрос, напишите нам, и мы обязательно ответим</p>
                
                <form method="POST" action="" class="faq-form">
                    <input type="hidden" name="action" value="ask_question">
                    
                    <div class="form-group">
                        <label for="faq-name">Ваше имя</label>
                        <input type="text" id="faq-name" name="name" placeholder="Введите ваше имя" maxlength="100">
                    </div>
                    
                    <div class="form-group">
                        <label for="faq-question">Ваш вопрос <span style="color: var(--color-danger);">*</span></label>
                        <textarea 
                            id="faq-question" 
                            name="question" 
                            placeholder="Опишите ваш вопрос подробнее..." 
                            required
                            minlength="10"
                        ></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn">Отправить вопрос</button>
                </form>
            </div>
            
            <a href="index.html" class="back-link">← Вернуться на главную</a>
        </div>
    </main>
    
    <!-- Включаем футер -->
    <footer class="footer">
        <div class="footer__strip">
            <div class="footer__strip-inner">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
                <img src="img/logofon.png" alt="" class="footer__strip-img">
            </div>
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
    
    <script>
        function toggleAnswer(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('.toggle-icon');
            
            if (answer.classList.contains('active')) {
                answer.classList.remove('active');
                icon.textContent = '+';
            } else {
                document.querySelectorAll('.faq-answer').forEach(function(el) {
                    el.classList.remove('active');
                });
                document.querySelectorAll('.toggle-icon').forEach(function(el) {
                    el.textContent = '+';
                });
                
                answer.classList.add('active');
                icon.textContent = '−';
            }
        }
    </script>
</body>
</html>