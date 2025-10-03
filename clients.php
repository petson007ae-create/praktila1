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

// Добавление клиента
if ($_POST && isset($_POST['add_client'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    
    $stmt = $pdo->prepare("INSERT INTO Clients (name, phone) VALUES (?, ?)");
    $stmt->execute([$name, $phone]);
    header("Location: clients.php");
    exit();
}


$clients = $pdo->query("SELECT * FROM Clients")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Клиенты - Компьютерный салон</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>👥 Управление клиентами</h2>
    <a href="dashboard.php">← Назад</a>
    
    <h3>Добавить клиента:</h3>
    <form method="post">
        <input type="text" name="name" placeholder="Имя клиента" required><br>
        <input type="text" name="phone" placeholder="Телефон" required><br>
        <button type="submit" name="add_client">Добавить клиента</button>
    </form>
    
    <h3>Список клиентов:</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Имя</th>
            <th>Телефон</th>
            <th>Действия</th>
        </tr>
        <?php foreach($clients as $client): ?>
        <tr>
            <td><?php echo $client['client_id']; ?></td>
            <td><?php echo $client['name']; ?></td>
            <td><?php echo $client['phone']; ?></td>
            <td>
                <a href="edit_client.php?id=<?php echo $client['client_id']; ?>">✏️</a>
                <a href="delete_client.php?id=<?php echo $client['client_id']; ?>">❌</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>