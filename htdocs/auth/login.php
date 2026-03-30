<?php
/**
 * RDOM - Login Page
 * Login with 12-word seed phrase
 */
require_once __DIR__ . '/../includes/config.php';

$error = '';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: ../dashboard/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seedPhrase = $_POST['seed_phrase'] ?? '';
    $walletAddress = $_POST['wallet_address'] ?? '';
    
    if (empty($seedPhrase)) {
        $error = 'Please enter your seed phrase';
    } else {
        // Clean up seed phrase
        $seedPhrase = trim($seedPhrase);
        $words = preg_split('/\s+/', $seedPhrase);
        
        if (count($words) !== 12) {
            $error = 'Seed phrase must have exactly 12 words';
        } else {
            // Generate wallet address from seed
            $seedHash = hash('sha256', $seedPhrase);
            $derivedWalletAddress = strtoupper(substr($seedHash, 0, 16));
            
            // Hash the seed for verification
            $seedHashStorage = hash('sha256', $seedPhrase . SALT);
            
            // Verify in database
            $pdo = getDBConnection();
            if ($pdo) {
                $stmt = $pdo->prepare("SELECT id, wallet_address, seed_hash FROM users WHERE wallet_address = ?");
                $stmt->execute([$derivedWalletAddress]);
                $user = $stmt->fetch();
                
                if ($user && $user['seed_hash'] === $seedHashStorage) {
                    // Login successful
                    $_SESSION['wallet_address'] = $user['wallet_address'];
                    $_SESSION['session_token'] = generateRandomString(64);
                    
                    header('Location: ../dashboard/index.php');
                    exit;
                } else {
                    $error = 'Invalid seed phrase or wallet not found. Please check your words and try again.';
                }
            } else {
                $error = 'Database connection failed';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RDOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',
                        secondary: '#F4C430',
                        success: '#10B981',
                        dark: '#1F2937',
                        darker: '#111827'
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-primary { background: linear-gradient(135deg, #1E3A8A 0%, #3B82F6 100%); }
    </style>
</head>
<body class="bg-gray-50 dark:bg-darker min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="../index.php" class="inline-flex items-center space-x-2">
                <div class="w-12 h-12 gradient-primary rounded-xl flex items-center justify-center">
                    <span class="text-white font-bold text-2xl">R</span>
                </div>
                <span class="font-bold text-2xl text-primary dark:text-white">RDOM</span>
            </a>
        </div>
        
        <!-- Error Message -->
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Login Form -->
        <div class="bg-white dark:bg-dark rounded-2xl shadow-xl p-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 text-center">
                Login to Your Wallet
            </h1>
            
            <p class="text-gray-600 dark:text-gray-400 mb-6 text-center">
                Enter your 12-word seed phrase to access your wallet.
            </p>
            
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Wallet Address (Optional)
                    </label>
                    <input type="text" name="wallet_address" placeholder="e.g., A1B2C3D4E5F6G7H8" 
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary font-mono">
                    <p class="text-xs text-gray-500 mt-1">If you have your wallet address, enter it for faster verification</p>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        12-Word Seed Phrase
                    </label>
                    <textarea name="seed_phrase" rows="3" required placeholder="Enter your 12 words separated by spaces"
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary font-mono text-sm"></textarea>
                </div>
                
                <button type="submit" class="w-full px-6 py-3 gradient-primary text-white font-semibold rounded-xl hover:opacity-90 transition-all">
                    Login
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Don't have a wallet? 
                    <a href="register.php" class="text-primary hover:underline">Create one here</a>
                </p>
            </div>
        </div>
        
        <p class="mt-6 text-center text-sm text-gray-500">
            <a href="../index.php" class="hover:text-primary">← Back to Home</a>
        </p>
    </div>
</body>
</html>

