<?php
/**
 * Direct Database Setup - Fix tables
 */

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'rdom_db';

try {
    // Connect
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Use database
    $pdo->exec("USE $dbname");
    
    // Create tables one by one
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        wallet_address VARCHAR(64) UNIQUE NOT NULL,
        seed_hash VARCHAR(255) NOT NULL,
        country VARCHAR(100),
        balances JSON DEFAULT '{\"USD\":0,\"EUR\":0,\"INR\":0,\"RUB\":0,\"CNY\":0,\"BRL\":0,\"ZAR\":0,\"GBP\":0,\"JPY\":0,\"AED\":0,\"CAD\":0,\"AUD\":0,\"CHF\":0,\"SEK\":0,\"NOK\":0,\"DKK\":0,\"SGD\":0,\"HKD\":0,\"KRW\":0}',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_wallet (wallet_address)
    ) ENGINE=InnoDB");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS exchange_rates (
        id INT PRIMARY KEY AUTO_INCREMENT,
        from_currency VARCHAR(3) NOT NULL,
        to_currency VARCHAR(3) NOT NULL,
        bid_rate DECIMAL(12,8) NOT NULL,
        ask_rate DECIMAL(12,8) NOT NULL,
        volatility DECIMAL(5,2) DEFAULT 0.00,
        last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_pair (from_currency, to_currency),
        INDEX idx_from (from_currency),
        INDEX idx_to (to_currency)
    ) ENGINE=InnoDB");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS market_news (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(500) NOT NULL,
        content TEXT,
        category ENUM('trade','policy','central_bank','market') DEFAULT 'market',
        date_event DATE,
        source_url VARCHAR(500),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_category (category),
        INDEX idx_date (date_event)
    ) ENGINE=InnoDB");
    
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
        status ENUM('pending','confirmed','failed') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_sender (sender_wallet),
        INDEX idx_receiver (receiver_wallet),
        INDEX idx_tx_hash (tx_hash),
        INDEX idx_status (status)
    ) ENGINE=InnoDB");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS rate_alerts (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_wallet VARCHAR(64) NOT NULL,
        from_currency VARCHAR(3) NOT NULL,
        to_currency VARCHAR(3) NOT NULL,
        target_rate DECIMAL(12,8) NOT NULL,
        alert_type ENUM('above','below') DEFAULT 'above',
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user (user_wallet),
        INDEX idx_active (is_active)
    ) ENGINE=InnoDB");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS sessions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        session_token VARCHAR(128) UNIQUE NOT NULL,
        wallet_address VARCHAR(64) NOT NULL,
        expires_at TIMESTAMP NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_token (session_token),
        INDEX idx_wallet (wallet_address)
    ) ENGINE=InnoDB");
    
    echo "Tables created!\n";
    
    // Insert default rates
    $rates = [
        ['USD', 'EUR', 0.92000000, 0.92500000, 0.50],
        ['USD', 'GBP', 0.79000000, 0.79500000, 0.45],
        ['USD', 'INR', 83.12000000, 83.45000000, 0.65],
        ['USD', 'RUB', 91.50000000, 92.00000000, 2.50],
        ['USD', 'CNY', 7.24000000, 7.26000000, 0.35],
        ['USD', 'BRL', 4.97000000, 5.01000000, 0.85],
        ['USD', 'ZAR', 18.75000000, 18.95000000, 1.20],
        ['USD', 'JPY', 149.50000000, 149.80000000, 0.60],
        ['EUR', 'USD', 1.08000000, 1.08500000, 0.50],
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO exchange_rates (from_currency, to_currency, bid_rate, ask_rate, volatility) VALUES (?, ?, ?, ?, ?)");
    foreach ($rates as $rate) {
        $stmt->execute($rate);
    }
    
    // Insert sample news
    $news = [
        ['Federal Reserve Holds Interest Rates Steady', 'The Fed maintains rates at 5.25-5.50% signaling caution on inflation.', 'central_bank', '2024-12-15'],
        ['EUR/USD Hits 6-Month High', 'Euro strengthens against dollar amid improving eurozone economic data.', 'market', '2024-12-14'],
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO market_news (title, content, category, date_event) VALUES (?, ?, ?, ?)");
    foreach ($news as $n) {
        $stmt->execute($n);
    }
    
    echo "Data inserted!\nDone!";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
