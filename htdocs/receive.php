<?php
/**
 * RDOM - Receive Page
 * QR Code and wallet address display
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';

if (!isLoggedIn()) {
    header('Location: /auth/login.php');
    exit;
}

$walletAddress = $_SESSION['wallet_address'];
?>

<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Receive Money</h1>
    
    <div class="bg-white dark:bg-dark rounded-2xl shadow-xl p-6">
        <div class="text-center mb-6">
            <p class="text-gray-600 dark:text-gray-400 mb-4">Share this QR code or wallet address to receive money</p>
            
            <!-- QR Code -->
            <div class="bg-white p-4 rounded-xl inline-block mb-6" id="qrcode"></div>
            
            <!-- Wallet Address -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Your Wallet Address</label>
                <div class="flex items-center justify-center">
                    <input type="text" value="<?php echo htmlspecialchars($walletAddress); ?>" readonly
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white font-mono text-center" id="walletAddress">
                    <button onclick="copyAddress()" class="ml-2 px-4 py-2 bg-primary text-white rounded-lg hover:opacity-90">
                        Copy
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Supported Currencies -->
        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
            <h3 class="font-semibold text-gray-900 dark:text-white mb-4">Supported Currencies for Deposit</h3>
            <div class="flex flex-wrap gap-2">
                <?php
                $currencies = ['USD', 'EUR', 'GBP', 'JPY', 'INR', 'CNY', 'BRL', 'RUB', 'ZAR', 'AED', 'CAD', 'AUD'];
                foreach ($currencies as $currency): ?>
                    <span class="px-3 py-1 bg-gray-100 dark:bg-gray-800 rounded-full text-sm"><?php echo $currency; ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <!-- Info -->
    <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4">
        <h3 class="font-semibold text-blue-900 dark:text-blue-200 mb-2">How it works</h3>
        <ul class="text-sm text-blue-800 dark:text-blue-300 space-y-2">
            <li>1. Share your wallet address or QR code with the sender</li>
            <li>2. The sender initiates a transfer from their wallet</li>
            <li>3. Funds will be converted to your preferred currency automatically</li>
            <li>4. You'll receive a notification once the transaction is confirmed</li>
        </ul>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    // Generate QR Code
    new QRCode(document.getElementById("qrcode"), {
        text: "<?php echo $walletAddress; ?>",
        width: 200,
        height: 200
    });
    
    function copyAddress() {
        const input = document.getElementById('walletAddress');
        input.select();
        document.execCommand('copy');
        alert('Wallet address copied!');
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

