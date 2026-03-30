<?php
/**
 * RDOM Database Setup Script
 * Run this file to set up the database
 */

echo "RDOM Database Setup\n";
echo "====================\n\n";

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'rdom_db';

try {
    // Connect to MySQL
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Connected to MySQL\n";
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    echo "✓ Database '$dbname' created/verified\n";
    
    // Select database
    $pdo->exec("USE $dbname");
    
    // Read and execute SQL file
    $sql = file_get_contents(__DIR__ . '/database.sql');
    
    // Split by semicolons and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && strpos($statement, '--') !== 0) {
            try {
                $pdo->exec($statement);
            } catch (Exception $e) {
                // Ignore duplicate key errors
                if (strpos($e->getMessage(), 'Duplicate') === false) {
                    echo "Warning: " . $e->getMessage() . "\n";
                }
            }
        }
    }
    
    echo "✓ Tables created successfully\n";
    echo "\n✅ Database setup complete!\n";
    echo "Access your app at: http://localhost/\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "\nMake sure XAMPP MySQL is running!\n";
}
?>

