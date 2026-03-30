<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'rdom_db';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("USE $dbname");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        wallet_address VARCHAR(64) UNIQUE NOT NULL,
        seed_hash VARCHAR(255) NOT NULL,
        country VARCHAR(100),
        balances JSON DEFAULT '{\"USD\":0,\"EUR\":0}',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS exchange_rates (
        id INT PRIMARY KEY AUTO_INCREMENT,
        from_currency VARCHAR(3) NOT NULL,
        to_currency VARCHAR(3) NOT NULL,
        bid_rate DECIMAL(12,8) NOT NULL,
        ask_rate DECIMAL(12,8) NOT NULL,
        volatility DECIMAL(5,2) DEFAULT 0.00,
        last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_pair (from_currency, to_currency)
    )");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS market_news (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(500) NOT NULL,
        content TEXT,
        category VARCHAR(50) DEFAULT 'market',
        date_event DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS transactions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        tx_hash VARCHAR(64) UNIQUE NOT NULL,
        sender_wallet VARCHAR(64) NOT NULL,
        receiver_wallet VARCHAR(64) NOT NULL,
        from_currency VARCHAR(3) NOT NULL,
        from_amount DECIMAL(15,8) NOT NULL,
        to_currency VARCHAR(3) NOT NULL,
        to_amount DECIMAL(15,8) NOT NULL,
        exchange_rate DECIMAL(12,8) NOT NULL,
        platform_fee DECIMAL(10,8) DEFAULT 0,
        signature VARCHAR(256),
        status VARCHAR(20) DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS sessions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        session_token VARCHAR(128) UNIQUE NOT NULL,
        wallet_address VARCHAR(64) NOT NULL,
        expires_at TIMESTAMP NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    echo "Tables created successfully!\n";
    
    // Insert sample data
    $pdo->exec("INSERT IGNORE INTO exchange_rates (from_currency, to_currency, bid_rate, ask_rate, volatility) VALUES 
        ('USD', 'EUR', 0.92, 0.925, 0.5),
        ('USD', 'GBP', 0.79, 0.795, 0.45),
        ('USD', 'INR', 83.12, 83.45, 0.65),
        ('USD', 'JPY', 149.5, 149.8, 0.6),
        ('EUR', 'USD', 1.08, 1.085, 0.5)");
    
    $pdo->exec("INSERT IGNORE INTO market_news (title, content, category, date_event) VALUES 
        ('Federal Reserve Holds Rates', 'The Fed maintains rates at 5.25-5.50%', 'central_bank', '2024-12-15'),
        ('EUR/USD Hits 6-Month High', 'Euro strengthens against dollar', 'market', '2024-12-14')");
    
    echo "Sample data inserted!\nDone!";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
