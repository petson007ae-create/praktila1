<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ПОДКЛЮЧЕНИЕ К БД
$host = 'localhost';
$dbname = 'artem2cd_2';
$username = 'artem2cd_2';
$password = 'Lol123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Главная - Компьютерный салон</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">💻 <span>CompStore</span></div>
            <div class="user-info">
                Добро пожаловать, <strong><?php echo $_SESSION['login']; ?></strong>! 
                (<a href="logout.php" style="color: #667eea;">Выйти</a>)
            </div>
        </div>

        <div class="nav-menu">
            <a href="products.php" class="nav-btn">📦 Товары</a>
            <a href="clients.php" class="nav-btn">👥 Клиенты</a>
            <a href="orders.php" class="nav-btn">📋 Заказы</a>
        </div>

        <div class="card">
            <h2>🚀 Быстрый старт</h2>
            <p>Используйте панель навигации выше для управления системой:</p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-top: 2rem;">
                <div style="text-align: center; padding: 1rem; background: #f7fafc; border-radius: 10px;">
                    <h3>📦 Товары</h3>
                    <p>Управление компьютерной техникой</p>
                    <a href="products.php" class="btn btn-primary" style="margin-top: 1rem;">Перейти</a>
                </div>
                
                <div style="text-align: center; padding: 1rem; background: #f7fafc; border-radius: 10px;">
                    <h3>👥 Клиенты</h3>
                    <p>База клиентов и заказчиков</p>
                    <a href="clients.php" class="btn btn-primary" style="margin-top: 1rem;">Перейти</a>
                </div>
                
                <div style="text-align: center; padding: 1rem; background: #f7fafc; border-radius: 10px;">
                    <h3>📋 Заказы</h3>
                    <p>История и создание заказов</p>
                    <a href="orders.php" class="btn btn-primary" style="margin-top: 1rem;">Перейти</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>