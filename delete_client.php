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


$stmt = $pdo->prepare("DELETE FROM Clients WHERE client_id = ?");
$stmt->execute([$client_id]);

header("Location: clients.php");
exit();
?>