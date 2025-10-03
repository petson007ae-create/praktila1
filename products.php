<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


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


if ($_POST && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];
    $specifications = $_POST['specifications'];
    
    $stmt = $pdo->prepare("INSERT INTO Products (name, price, quantity, description, specifications) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $price, $quantity, $description, $specifications]);
    header("Location: products.php");
    exit();
}


$products = $pdo->query("SELECT * FROM Products")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Товары - Компьютерный салон</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>📦 Управление товарами</h2>
    <a href="dashboard.php">← Назад</a>
    
    <h3>Добавить товар:</h3>
    <form method="post">
        <input type="text" name="name" placeholder="Название" required><br>
        <input type="number" name="price" placeholder="Цена" required><br>
        <input type="number" name="quantity" placeholder="Количество" required><br>
        <textarea name="description" placeholder="Описание"></textarea><br>
        <textarea name="specifications" placeholder="Характеристики"></textarea><br>
        <button type="submit" name="add_product">Добавить товар</button>
    </form>
    
    <h3>Список товаров:</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Действия</th>
        </tr>
        <?php foreach($products as $product): ?>
        <tr>
            <td><?php echo $product['product_id']; ?></td>
            <td><?php echo $product['name']; ?></td>
            <td><?php echo $product['price']; ?> руб.</td>
            <td><?php echo $product['quantity']; ?></td>
            <td>
                <a href="edit_product.php?id=<?php echo $product['product_id']; ?>">✏️</a>
                <a href="delete_product.php?id=<?php echo $product['product_id']; ?>">❌</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>