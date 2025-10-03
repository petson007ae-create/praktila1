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

// Добавление заказа
if ($_POST && isset($_POST['add_order'])) {
    $client_id = $_POST['client_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("INSERT INTO orders (client_id, product_id, quantity, order_date, status) VALUES (?, ?, ?, NOW(), ?)");
    $stmt->execute([$client_id, $product_id, $quantity, $status]);
    header("Location: orders.php");
    exit();
}


$orders = $pdo->query("
    SELECT o.*, c.name as client_name, p.name as product_name 
    FROM orders o 
    LEFT JOIN Clients c ON o.client_id = c.client_id 
    LEFT JOIN Products p ON o.product_id = p.product_id
")->fetchAll();

$clients = $pdo->query("SELECT * FROM Clients")->fetchAll();
$products = $pdo->query("SELECT * FROM Products")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Заказы - Компьютерный салон</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>📋 Управление заказами</h2>
    <a href="dashboard.php">← Назад</a>
    
    <h3>Создать заказ:</h3>
    <form method="post">
        <select name="client_id" required>
            <option value="">Выберите клиента</option>
            <?php foreach($clients as $client): ?>
            <option value="<?php echo $client['client_id']; ?>"><?php echo $client['name']; ?></option>
            <?php endforeach; ?>
        </select><br>
        
        <select name="product_id" required>
            <option value="">Выберите товар</option>
            <?php foreach($products as $product): ?>
            <option value="<?php echo $product['product_id']; ?>"><?php echo $product['name']; ?> - <?php echo $product['price']; ?> руб.</option>
            <?php endforeach; ?>
        </select><br>
        
        <input type="number" name="quantity" placeholder="Количество" required><br>
        <input type="text" name="status" placeholder="Статус" value="новый"><br>
        <button type="submit" name="add_order">Создать заказ</button>
    </form>
    
    <h3>Список заказов:</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Клиент</th>
            <th>Товар</th>
            <th>Количество</th>
            <th>Дата</th>
            <th>Статус</th>
        </tr>
        <?php foreach($orders as $order): ?>
        <tr>
            <td><?php echo $order['order_id']; ?></td>
            <td><?php echo $order['client_name']; ?></td>
            <td><?php echo $order['product_name']; ?></td>
            <td><?php echo $order['quantity']; ?></td>
            <td><?php echo $order['order_date']; ?></td>
            <td><?php echo $order['status']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>