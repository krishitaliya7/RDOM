<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=rdom_db', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo 'Tables in database: ' . implode(', ', $tables);
} catch(Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
