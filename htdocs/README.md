# RDOM - Reserve Digital Overseas Money v2.0

A world-class, decentralized currency transaction platform for seamless cross-border payments.

## Features

- **Blockchain-Based Authentication**: 12-word BIP39 seed phrase authentication
- **Multi-Currency Wallet**: Support for 50+ major world currencies
- **Live Exchange Rates**: Real-time rates updated every 30 seconds
- **P2P Transfers**: Send money globally with automatic currency conversion
- **Market Intelligence**: Currency news and economic events
- **Secure**: Military-grade encryption, seed phrase never stored in plain text

## Tech Stack

- Backend: PHP 8.2+ with PDO/MySQLi
- Frontend: HTML5, Tailwind CSS 3.x, Vanilla JavaScript
- Database: MySQL 8.x
- Server: XAMPP (Apache + MySQL)

## Installation

1. **Install XAMPP**
   - Download and install XAMPP from https://www.apachefriends.org/

2. **Setup Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `rdom_db`
   - Import the `database.sql` file

3. **Configure**
   - Edit `includes/config.php` if needed (database credentials)

4. **Run**
   - Start Apache and MySQL in XAMPP Control Panel
   - Access the project at http://localhost/

## Project Structure

```
rdom/
├── index.php              # Landing page
├── auth/                  # Authentication
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── dashboard/             # Main dashboard
│   └── index.php
├── rates/                 # Live rates
│   └── live.php
├── news/                  # Market news
│   └── feed.php
├── wallet/                # Wallet management
│   └── backup.php
├── admin/                 # Admin panel
│   └── index.php
├── send.php               # Send money
├── receive.php            # Receive money
├── history.php            # Transaction history
├── includes/              # Core files
│   ├── config.php
│   ├── header.php
│   └── footer.php
├── assets/                # Static assets
│   ├── css/
│   └── js/
├── database.sql           # Database schema
└── README.md
```

## Supported Currencies

- USD, EUR, GBP, JPY, INR, RUB, CNY, BRL, ZAR
- AED, CAD, AUD, CHF, SEK, NOK, DKK, SGD, HKD, KRW
- And 20+ more...

## Security Features

- BIP39 12-word seed phrase
- SHA256 + PBKDF2 hashing
- Transaction signing
- Session management
- SQL injection prevention (PDO prepared statements)
- CSRF protection

## Platform Fee

- 0.5% per transaction

## License

MIT License

