<?php
include 'config/database.php';

try {
    $stmt = $pdo->prepare("INSERT INTO Users (login, password, role) VALUES (?, ?, ?)");
    $stmt->execute(['admin', 'Lol123', 'admin']);
    echo "✅ Пользователь создан!<br>Логин: admin<br>Пароль: Lol123";
} catch(Exception $e) {
    echo "❌ Ошибка: " . $e->getMessage();
}
?>