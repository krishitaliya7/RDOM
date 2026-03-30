-- RDOM - Reserve Digital Overseas Money v2.0
-- Complete Database Schema

-- Database Creation
CREATE DATABASE IF NOT EXISTS rdom_db;
USE rdom_db;

-- RDOM Users (BLOCKCHAIN AUTH)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    wallet_address VARCHAR(64) UNIQUE NOT NULL,
    seed_hash VARCHAR(255) NOT NULL,
    country VARCHAR(100),
    balances JSON DEFAULT '{"USD":0,"EUR":0,"INR":0,"RUB":0,"CNY":0,"BRL":0,"ZAR":0,"GBP":0,"JPY":0,"AED":0,"CAD":0,"AUD":0,"CHF":0,"SEK":0,"NOK":0,"DKK":0,"SGD":0,"HKD":0,"KRW":0}',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_wallet (wallet_address)
);

-- RDOM Live Exchange Rates
CREATE TABLE IF NOT EXISTS exchange_rates (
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
);

-- RDOM Market News & Events
CREATE TABLE IF NOT EXISTS market_news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(500) NOT NULL,
    content TEXT,
    category ENUM('trade','policy','central_bank','market') DEFAULT 'market',
    date_event DATE,
    source_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_date (date_event)
);

-- RDOM Transactions (BLOCKCHAIN STYLE)
CREATE TABLE IF NOT EXISTS transactions (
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
);

-- RDOM Rate Alerts
CREATE TABLE IF NOT EXISTS rate_alerts (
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
);

-- RDOM Sessions (for blockchain auth)
CREATE TABLE IF NOT EXISTS sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    session_token VARCHAR(128) UNIQUE NOT NULL,
    wallet_address VARCHAR(64) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_token (session_token),
    INDEX idx_wallet (wallet_address)
);

-- Insert default exchange rates (base: USD)
INSERT INTO exchange_rates (from_currency, to_currency, bid_rate, ask_rate, volatility) VALUES
('USD', 'EUR', 0.92000000, 0.92500000, 0.50),
('USD', 'GBP', 0.79000000, 0.79500000, 0.45),
('USD', 'INR', 83.12000000, 83.45000000, 0.65),
('USD', 'RUB', 91.50000000, 92.00000000, 2.50),
('USD', 'CNY', 7.24000000, 7.26000000, 0.35),
('USD', 'BRL', 4.97000000, 5.01000000, 0.85),
('USD', 'ZAR', 18.75000000, 18.95000000, 1.20),
('USD', 'AED', 3.67250000, 3.67350000, 0.15),
('USD', 'CAD', 1.35600000, 1.35800000, 0.40),
('USD', 'AUD', 1.53200000, 1.53500000, 0.55),
('USD', 'CHF', 0.88200000, 0.88500000, 0.38),
('USD', 'JPY', 149.50000000, 149.80000000, 0.60),
('USD', 'SEK', 10.42000000, 10.48000000, 0.70),
('USD', 'NOK', 10.65000000, 10.72000000, 0.75),
('USD', 'DKK', 6.87000000, 6.90000000, 0.30),
('USD', 'SGD', 1.34200000, 1.34500000, 0.25),
('USD', 'HKD', 7.81500000, 7.82000000, 0.12),
('USD', 'KRW', 1320.00000000, 1325.00000000, 0.80),
('EUR', 'USD', 1.08000000, 1.08500000, 0.50),
('EUR', 'GBP', 0.85500000, 0.86000000, 0.40),
('EUR', 'INR', 89.80000000, 90.20000000, 0.65),
('GBP', 'USD', 1.25700000, 1.26200000, 0.45),
('GBP', 'EUR', 1.16200000, 1.16700000, 0.40),
('INR', 'USD', 0.01200000, 0.01205000, 0.65),
('CNY', 'USD', 0.13750000, 0.13800000, 0.35),
('BRL', 'USD', 0.20000000, 0.20100000, 0.85),
('JPY', 'USD', 0.00668000, 0.00670000, 0.60),
('RUB', 'USD', 0.01085000, 0.01095000, 2.50),
('ZAR', 'USD', 0.05300000, 0.05350000, 1.20),
('AED', 'USD', 0.27220000, 0.27230000, 0.15);

-- Insert sample market news
INSERT INTO market_news (title, content, category, date_event, source_url) VALUES
('Federal Reserve Holds Interest Rates Steady', 'The Fed maintains rates at 5.25-5.50% signaling caution on inflation.', 'central_bank', '2024-12-15', 'https://federalreserve.gov'),
('EUR/USD Hits 6-Month High', 'Euro strengthens against dollar amid improving eurozone economic data.', 'market', '2024-12-14', 'https://ecb.europa.eu'),
('Bank of England Rate Decision', 'BOE keeps bank rate at 5.25% following latest inflation report.', 'central_bank', '2024-12-14', 'https://bankofengland.co.uk'),
('Global Currency Markets Update', 'Asian currencies mixed as China maintains lending rates.', 'trade', '2024-12-13', 'https://bloomberg.com'),
('ECB Maintains Policy Stance', 'European Central Bank holds rates, monitors wage growth.', 'central_bank', '2024-12-12', 'https://ecb.europa.eu');

