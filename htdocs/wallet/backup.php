<?php
/**
 * RDOM - Wallet Backup Page
 * View and backup seed phrase
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

$walletAddress = $_SESSION['wallet_address'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seedPhrase = $_POST['seed_phrase'] ?? '';
    $walletAddressInput = $_POST['wallet_address'] ?? '';
    
    // Verify seed phrase
    $seedPhrase = trim($seedPhrase);
    $words = preg_split('/\s+/', $seedPhrase);
    
    if (count($words) !== 12) {
        $error = 'Seed phrase must have exactly 12 words';
    } else {
        // Derive wallet address
        $seedHash = hash('sha256', $seedPhrase);
        $derivedAddress = strtoupper(substr($seedHash, 0, 16));
        
        if ($derivedAddress !== $walletAddress) {
            $error = 'Invalid seed phrase. This seed phrase does not match your wallet.';
        } else {
            $success = 'Wallet verified successfully!';
        }
    }
}
?>

<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Backup Wallet</h1>
    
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
    
    <div class="bg-white dark:bg-dark rounded-2xl shadow-xl p-6">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-yellow-100 dark:bg-yellow-900 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Important Security Notice</h2>
            <p class="text-gray-600 dark:text-gray-400">
                Your seed phrase is the only way to recover your wallet. Never share it with anyone!
            </p>
        </div>
        
        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-400 rounded-xl p-4 mb-6">
            <ul class="text-sm text-yellow-800 dark:text-yellow-200 space-y-2">
                <li>✓ Write down these 12 words in order</li>
                <li>✓ Store them in a safe, offline location</li>
                <li>✓ Never share with anyone</li>
                <li>✓ We never ask for your seed phrase</li>
            </ul>
        </div>
        
        <?php if (!$success): ?>
        <form method="POST">
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Enter Your Seed Phrase to View Backup
                </label>
                <textarea name="seed_phrase" rows="3" required placeholder="Enter your 12 words"
                          class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary font-mono text-sm"></textarea>
                <input type="hidden" name="wallet_address" value="<?php echo htmlspecialchars($walletAddress); ?>">
            </div>
            
            <button type="submit" class="w-full px-6 py-3 gradient-primary text-white font-semibold rounded-xl hover:opacity-90 transition-all">
                Verify & Show Backup
            </button>
        </form>
        <?php else: ?>
        <div class="text-center">
            <p class="text-gray-500 mb-4">Your wallet is verified. Contact support for wallet recovery assistance.</p>
<a href="/dashboard/index.php" class="text-primary hover:underline">Return to Dashboard</a>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- QR Code Backup -->
    <div class="mt-6 bg-white dark:bg-dark rounded-2xl shadow-xl p-6 text-center">
        <h3 class="font-bold text-gray-900 dark:text-white mb-4">Export Wallet</h3>
        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">Scan to import into mobile wallet</p>
        <div id="qrcode" class="inline-block"></div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById("qrcode"), {
        text: "<?php echo $walletAddress; ?>",
        width: 150,
        height: 150
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

