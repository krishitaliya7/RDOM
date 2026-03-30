<?php
/**
 * RDOM - Send Money Page
 * P2P transfer with auto-currency conversion
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';

if (!isLoggedIn()) {
    header('Location: /auth/login.php');
    exit;
}

$walletAddress = $_SESSION['wallet_address'];
$error = '';
$success = '';

// Get user balances
$pdo = getDBConnection();
$user = null;
$balances = [];

if ($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE wallet_address = ?");
    $stmt->execute([$walletAddress]);
    $user = $stmt->fetch();
    
    if ($user) {
        $balances = json_decode($user['balances'], true);
    }
    
    // Get exchange rates (not used in this page but kept for reference)
    $stmt = $pdo->query("SELECT from_currency, to_currency, ask_rate FROM exchange_rates WHERE from_currency = 'USD'");
    $rates = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receiverWallet = $_POST['receiver_wallet'] ?? '';
    $amount = floatval($_POST['amount'] ?? 0);
    $fromCurrency = $_POST['from_currency'] ?? 'USD';
    $toCurrency = $_POST['to_currency'] ?? 'USD';
    
    if (empty($receiverWallet)) {
        $error = 'Please enter recipient wallet address';
    } elseif ($amount <= 0) {
        $error = 'Please enter a valid amount';
    } elseif (!isset($balances[$fromCurrency]) || $balances[$fromCurrency] < $amount) {
        $error = 'Insufficient balance';
    } else {
        // Get exchange rate
        $stmt = $pdo->prepare("SELECT * FROM exchange_rates WHERE from_currency = ? AND to_currency = ?");
        $stmt->execute([$fromCurrency, $toCurrency]);
        $rate = $stmt->fetch();
        
        if ($rate) {
            $exchangeRate = $rate['ask_rate'];
            $toAmount = $amount * $exchangeRate;
            $platformFee = $toAmount * (PLATFORM_FEE_PERCENT / 100);
            $finalAmount = $toAmount - $platformFee;
            
            // Generate transaction hash
            $txHash = hash('sha256', $walletAddress . $receiverWallet . time());
            
            // Create transaction
            $stmt = $pdo->prepare("INSERT INTO transactions (tx_hash, sender_wallet, receiver_wallet, from_currency, from_amount, to_currency, to_amount, exchange_rate, platform_fee, signature, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $signature = hash('sha256', $txHash . $walletAddress);
            
            if ($stmt->execute([$txHash, $walletAddress, $receiverWallet, $fromCurrency, $amount, $toCurrency, $finalAmount, $exchangeRate, $platformFee, $signature, 'confirmed'])) {
                // Update sender balance
                $balances[$fromCurrency] -= $amount;
                $stmt = $pdo->prepare("UPDATE users SET balances = ? WHERE wallet_address = ?");
                $stmt->execute([json_encode($balances), $walletAddress]);
                
                $success = "Successfully sent $amount $fromCurrency to $receiverWallet. Recipient will receive $finalAmount $toCurrency.";
            } else {
                $error = 'Transaction failed. Please try again.';
            }
        } else {
            $error = 'Exchange rate not available for this currency pair';
        }
    }
}
?>

<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Send Money</h1>
    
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
        <form method="POST">
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Recipient Wallet Address</label>
                <input type="text" name="receiver_wallet" required placeholder="Enter wallet address"
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary font-mono">
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">From Currency</label>
                    <select name="from_currency" class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary">
                        <?php foreach ($balances as $currency => $balance): ?>
                            <?php if ($balance > 0): ?>
                                <option value="<?php echo $currency; ?>"><?php echo $currency; ?> (<?php echo number_format($balance, 2); ?>)</option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amount</label>
                    <input type="number" name="amount" required step="0.01" min="0.01" placeholder="0.00"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">To Currency</label>
                <select name="to_currency" class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary">
                    <option value="USD">USD - US Dollar</option>
                    <option value="EUR">EUR - Euro</option>
                    <option value="GBP">GBP - British Pound</option>
                    <option value="INR">INR - Indian Rupee</option>
                    <option value="CNY">CNY - Chinese Yuan</option>
                    <option value="JPY">JPY - Japanese Yen</option>
                    <option value="BRL">BRL - Brazilian Real</option>
                    <option value="RUB">RUB - Russian Ruble</option>
                    <option value="ZAR">ZAR - South African Rand</option>
                </select>
            </div>
            
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 mb-6">
                <p class="text-sm text-gray-600 dark:text-gray-400">Platform Fee: <?php echo PLATFORM_FEE_PERCENT; ?>%</p>
                <p class="text-sm text-gray-600 dark:text-gray-400">Exchange rate will be applied at time of transaction</p>
            </div>
            
            <button type="submit" class="w-full px-6 py-3 gradient-primary text-white font-semibold rounded-xl hover:opacity-90 transition-all">
                Send Money
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

