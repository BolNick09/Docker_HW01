<?php

echo "<h1>Добро пожаловать в Docker тестовое приложение!</h1>";
echo "<p>Текущее время: " . date('Y-m-d H:i:s') . "</p>";

// Проверка подключения к базе данных
try 
{
    $host = getenv('DB_HOST') ?: 'mysql';
    $dbname = getenv('DB_NAME') ?: 'testdb';
    $username = getenv('DB_USER') ?: 'dockerRoot';
    $password = getenv('DB_PASSWORD') ?: 'password';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ Подключение к базе данных успешно!</p>";
    

    $pdo->exec("CREATE TABLE IF NOT EXISTS visits (
        id INT AUTO_INCREMENT PRIMARY KEY,
        visit_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Добавить запись о посещении
    $pdo->exec("INSERT INTO visits (visit_time) VALUES (NOW())");
    
    // ПОлучить количество посещений
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM visits");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    echo "<p>Количество посещений: $count</p>";
    
} 
catch (PDOException $e) 
{
    echo "<p style='color: red;'>❌ Ошибка подключения к базе данных: " . $e->getMessage() . "</p>";
}
