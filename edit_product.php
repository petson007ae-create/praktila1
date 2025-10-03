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


$product_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM Products WHERE product_id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    die("Товар не найден");
}


if ($_POST && isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];
    $specifications = $_POST['specifications'];
    
    $stmt = $pdo->prepare("UPDATE Products SET name = ?, price = ?, quantity = ?, description = ?, specifications = ? WHERE product_id = ?");
    $stmt->execute([$name, $price, $quantity, $description, $specifications, $product_id]);
    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Редактирование товара</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>✏️ Редактирование товара</h2>
    <a href="products.php">← Назад к товарам</a>
    
    <form method="post">
        <input type="text" name="name" value="<?php echo $product['name']; ?>" required><br>
        <input type="number" name="price" value="<?php echo $product['price']; ?>" required><br>
        <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" required><br>
        <textarea name="description"><?php echo $product['description']; ?></textarea><br>
        <textarea name="specifications"><?php echo $product['specifications']; ?></textarea><br>
        <button type="submit" name="update_product">Обновить товар</button>
    </form>
</body>
</html>