<?php
session_start();

// Если уже авторизован
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit();
}

// Защита от брутфорса
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}
$_SESSION['last_attempt_time'] = $_SESSION['last_attempt_time'] ?? time();

$error = '';
$remaining = 0;

if ($_SESSION['login_attempts'] >= 5 && (time() - $_SESSION['last_attempt_time']) < 900) {
    $remaining = 900 - (time() - $_SESSION['last_attempt_time']);
    $error = "Слишком много попыток. Подождите " . ceil($remaining/60) . " минут.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error) {
    $password = $_POST['password'] ?? '';
    
    // ПАРОООЛЬ
    $adminPassword = '123';
    
    if ($password === $adminPassword) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_role'] = 'admin';
        $_SESSION['login_attempts'] = 0;
        header('Location: index.php');
        exit();
    } else {
        $_SESSION['login_attempts']++;
        $_SESSION['last_attempt_time'] = time();
        $remaining_attempts = 5 - $_SESSION['login_attempts'];
        $error = 'Неверный пароль! Осталось попыток: ' . $remaining_attempts;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админ-панель | Izumi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-logo">
            <h2>Izumi Admin</h2>
            <p>Вход в панель управления</p>
        </div>

        <?php if ($error): ?>
            <div class="error-message">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (!$error || strpos($error, 'Слишком много') === false): ?>
        <form method="POST" class="login-form">
            <div class="input-group">
                <label>Пароль администратора</label>
                <input type="password" name="password" required autofocus placeholder="Введите пароль">
            </div>
            <button type="submit" class="login-btn">Войти</button>
        </form>
        <?php endif; ?>

        <div class="back-link">
            <a href="../index.html">Вернуться на сайт</a>
        </div>
    </div>
</body>
</html>