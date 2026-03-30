<?php
/**
 * RDOM - Register Page
 * Blockchain-based registration with 12-word seed phrase
 */
require_once __DIR__ . '/../includes/config.php';

$error = '';
$success = '';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: ../dashboard/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'generate_seed') {
        // Generate 12-word BIP39 seed phrase
        $words = [];
        global $BIP39_WORDS;
        $wordCount = count($BIP39_WORDS);
        
        for ($i = 0; $i < 12; $i++) {
            $words[] = $BIP39_WORDS[random_int(0, $wordCount - 1)];
        }
        
        $seedPhrase = implode(' ', $words);
        $seedHash = hash('sha256', $seedPhrase);
        $walletAddress = strtoupper(substr($seedHash, 0, 16));
        
        // Hash the seed for storage (NEVER store plain seed)
        $seedHashStorage = hash('sha256', $seedPhrase . SALT);
        
        $response = [
            'success' => true,
            'seed_phrase' => $seedPhrase,
            'wallet_address' => $walletAddress,
            'seed_hash' => $seedHashStorage
        ];
        
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    
    if ($action === 'register') {
        $walletAddress = $_POST['wallet_address'] ?? '';
        $seedHash = $_POST['seed_hash'] ?? '';
        $country = $_POST['country'] ?? 'Unknown';
        
        if (empty($walletAddress) || empty($seedHash)) {
            $error = 'Missing required fields';
        } else {
            // Check if wallet already exists
            $pdo = getDBConnection();
            if ($pdo) {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE wallet_address = ?");
                $stmt->execute([$walletAddress]);
                
                if ($stmt->fetch()) {
                    $error = 'Wallet address already registered. Please login.';
                } else {
                    // Create new user
                    $defaultBalances = json_encode([
                        'USD' => 0, 'EUR' => 0, 'GBP' => 0, 'JPY' => 0, 'INR' => 0,
                        'RUB' => 0, 'CNY' => 0, 'BRL' => 0, 'ZAR' => 0, 'AED' => 0
                    ]);
                    
                    $stmt = $pdo->prepare("INSERT INTO users (wallet_address, seed_hash, country, balances) VALUES (?, ?, ?, ?)");
                    
                    if ($stmt->execute([$walletAddress, $seedHash, $country, $defaultBalances])) {
                        // Auto-login after registration
                        $_SESSION['wallet_address'] = $walletAddress;
                        $_SESSION['session_token'] = generateRandomString(64);
                        
                        $success = 'Registration successful! Redirecting...';
                        header('Location: ../dashboard/index.php');
                        exit;
                    } else {
                        $error = 'Registration failed. Please try again.';
                    }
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
    <title>Register - RDOM</title>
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
        .gradient-gold { background: linear-gradient(135deg, #F4C430 0%, #F59E0B 100%); }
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
        
        <!-- Error/Success Messages -->
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <!-- Register Form -->
        <div class="bg-white dark:bg-dark rounded-2xl shadow-xl p-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 text-center">
                Create Your Wallet
            </h1>
            
            <p class="text-gray-600 dark:text-gray-400 mb-6 text-center">
                Generate your unique 12-word seed phrase. This is your identity on the RDOM blockchain.
            </p>
            
            <!-- Seed Phrase Display -->
            <div id="seedPhraseSection" class="mb-6">
                <button type="button" id="generateBtn" class="w-full px-6 py-3 gradient-gold text-gray-900 font-semibold rounded-xl hover:opacity-90 transition-all">
                    Generate Seed Phrase
                </button>
                
                <div id="seedPhraseContainer" class="hidden mt-6">
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border-2 border-yellow-400 rounded-xl p-4 mb-4">
                        <p class="text-sm text-yellow-800 dark:text-yellow-200 font-semibold mb-2">
                            ⚠️ Important: Write down these 12 words in order and store them safely!
                        </p>
                        <div id="seedWords" class="grid grid-cols-3 gap-2 text-sm font-mono"></div>
                    </div>
                    
                    <div class="flex items-center mb-4">
                        <input type="checkbox" id="confirmBackup" class="w-4 h-4 text-primary">
                        <label for="confirmBackup" class="ml-2 text-sm text-gray-600 dark:text-gray-400">
                            I have securely backed up my seed phrase
                        </label>
                    </div>
                    
                    <div id="walletInfo" class="hidden">
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Your Wallet Address:</p>
                        <div class="bg-gray-100 dark:bg-gray-800 rounded-lg px-4 py-3 font-mono text-sm break-all" id="walletAddress"></div>
                    </div>
                </div>
            </div>
            
            <!-- Registration Form (Hidden until seed generated) -->
            <form id="registerForm" method="POST" class="hidden">
                <input type="hidden" name="action" value="register">
                <input type="hidden" name="wallet_address" id="walletAddressInput">
                <input type="hidden" name="seed_hash" id="seedHashInput">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Select Country
                    </label>
                    <select name="country" required class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary">
                        <option value="">Select your country</option>
                        <option value="US">United States</option>
                        <option value="UK">United Kingdom</option>
                        <option value="EU">European Union</option>
                        <option value="IN">India</option>
                        <option value="CN">China</option>
                        <option value="JP">Japan</option>
                        <option value="BR">Brazil</option>
                        <option value="ZA">South Africa</option>
                        <option value="AE">United Arab Emirates</option>
                        <option value="OTHER">Other</option>
                    </select>
                </div>
                
                <button type="submit" class="w-full px-6 py-3 gradient-primary text-white font-semibold rounded-xl hover:opacity-90 transition-all">
                    Create Wallet
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Already have a wallet? 
                    <a href="login.php" class="text-primary hover:underline">Login here</a>
                </p>
            </div>
        </div>
        
        <p class="mt-6 text-center text-sm text-gray-500">
            <a href="../index.php" class="hover:text-primary">← Back to Home</a>
        </p>
    </div>
    
    <script>
        const generateBtn = document.getElementById('generateBtn');
        const seedPhraseContainer = document.getElementById('seedPhraseContainer');
        const seedWords = document.getElementById('seedWords');
        const confirmBackup = document.getElementById('confirmBackup');
        const walletInfo = document.getElementById('walletInfo');
        const registerForm = document.getElementById('registerForm');
        
        let currentSeedPhrase = '';
        let currentWalletAddress = '';
        let currentSeedHash = '';
        
        generateBtn.addEventListener('click', async () => {
            generateBtn.disabled = true;
            generateBtn.textContent = 'Generating...';
            
            const formData = new FormData();
            formData.append('action', 'generate_seed');
            
            try {
                const response = await fetch('', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    currentSeedPhrase = data.seed_phrase;
                    currentWalletAddress = data.wallet_address;
                    currentSeedHash = data.seed_hash;
                    
                    // Display seed words
                    const words = currentSeedPhrase.split(' ');
                    seedWords.innerHTML = words.map((word, index) => 
                        `<div class="bg-white dark:bg-gray-800 rounded px-2 py-1 text-center">
                            <span class="text-gray-500">${index + 1}.</span> ${word}
                        </div>`
                    ).join('');
                    
                    // Show container
                    seedPhraseContainer.classList.remove('hidden');
                    generateBtn.classList.add('hidden');
                    
                    // Show wallet address
                    document.getElementById('walletAddress').textContent = currentWalletAddress;
                } else {
                    alert('Failed to generate seed phrase. Please try again.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            }
            
            generateBtn.disabled = false;
        });
        
        confirmBackup.addEventListener('change', () => {
            if (confirmBackup.checked) {
                walletInfo.classList.remove('hidden');
                registerForm.classList.remove('hidden');
                
                // Set hidden inputs
                document.getElementById('walletAddressInput').value = currentWalletAddress;
                document.getElementById('seedHashInput').value = currentSeedHash;
            } else {
                walletInfo.classList.add('hidden');
                registerForm.classList.add('hidden');
            }
        });
    </script>
</body>
</html>

