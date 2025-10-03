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


$client_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM Clients WHERE client_id = ?");
$stmt->execute([$client_id]);
$client = $stmt->fetch();

if (!$client) {
    die("Клиент не найден");
}


if ($_POST && isset($_POST['update_client'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    
    $stmt = $pdo->prepare("UPDATE Clients SET name = ?, phone = ? WHERE client_id = ?");
    $stmt->execute([$name, $phone, $client_id]);
    header("Location: clients.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Редактирование клиента</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>✏️ Редактирование клиента</h2>
    <a href="clients.php">← Назад к клиентам</a>
    
    <form method="post">
        <input type="text" name="name" value="<?php echo $client['name']; ?>" required><br>
        <input type="text" name="phone" value="<?php echo $client['phone']; ?>" required><br>
        <button type="submit" name="update_client">Обновить клиента</button>
    </form>
</body>
</html>