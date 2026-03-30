<?php
/**
 * RDOM - Dashboard
 * Main wallet dashboard
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/header.php';

// Check if logged in
if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

$walletAddress = $_SESSION['wallet_address'];

// Get user data
$pdo = getDBConnection();
$user = null;
$recentTransactions = [];

if ($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE wallet_address = ?");
    $stmt->execute([$walletAddress]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Get recent transactions
        $stmt = $pdo->prepare("SELECT * FROM transactions WHERE sender_wallet = ? OR receiver_wallet = ? ORDER BY created_at DESC LIMIT 5");
        $stmt->execute([$walletAddress, $walletAddress]);
        $recentTransactions = $stmt->fetchAll();
    }
}

$balances = $user ? json_decode($user['balances'], true) : [];
?>

<!-- Dashboard Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Welcome Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
            Welcome back!
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">
            Your wallet: <span class="font-mono bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded"><?php echo htmlspecialchars($walletAddress); ?></span>
        </p>
    </div>
    
    <!-- Balance Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <?php
        $displayCurrencies = ['USD', 'EUR', 'GBP'];
        foreach ($displayCurrencies as $currency):
            $balance = isset($balances[$currency]) ? $balances[$currency] : 0;
        ?>
        <div class="bg-white dark:bg-dark rounded-2xl p-6 shadow-lg card-hover">
            <div class="flex items-center justify-between mb-4">
                <span class="text-gray-500 dark:text-gray-400"><?php echo $currency; ?> Balance</span>
                <div class="w-10 h-10 gradient-primary rounded-full flex items-center justify-center">
                    <span class="text-white font-bold"><?php echo substr($currency, 0, 1); ?></span>
                </div>
            </div>
            <div class="text-3xl font-bold text-gray-900 dark:text-white">
                <?php echo number_format($balance, 2); ?>
            </div>
            <div class="mt-2 text-sm text-green-500">
                Available
            </div>
        </div>
        <?php endforeach; ?>
        
        <!-- Total Value Card -->
        <div class="bg-gradient-to-br from-primary to-blue-600 rounded-2xl p-6 shadow-lg text-white">
            <div class="flex items-center justify-between mb-4">
                <span class="text-white/80">Total Portfolio Value</span>
                <svg class="w-10 h-10 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="text-3xl font-bold">
                $<?php echo number_format(array_sum($balances), 2); ?>
            </div>
            <div class="mt-2 text-sm text-white/70">
                USD Equivalent
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white dark:bg-dark rounded-2xl p-6 shadow-lg">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Quick Actions</h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="../send.php" class="flex flex-col items-center justify-center p-4 bg-primary/10 rounded-xl hover:bg-primary/20 transition-colors">
                    <svg class="w-8 h-8 text-primary mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    <span class="text-gray-900 dark:text-white font-medium">Send</span>
                </a>
                <a href="../receive.php" class="flex flex-col items-center justify-center p-4 bg-green-500/10 rounded-xl hover:bg-green-500/20 transition-colors">
                    <svg class="w-8 h-8 text-green-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="text-gray-900 dark:text-white font-medium">Receive</span>
                </a>
                <a href="../rates/live.php" class="flex flex-col items-center justify-center p-4 bg-secondary/10 rounded-xl hover:bg-secondary/20 transition-colors">
                    <svg class="w-8 h-8 text-secondary mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span class="text-gray-900 dark:text-white font-medium">Rates</span>
                </a>
                <a href="../history.php" class="flex flex-col items-center justify-center p-4 bg-purple-500/10 rounded-xl hover:bg-purple-500/20 transition-colors">
                    <svg class="w-8 h-8 text-purple-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span class="text-gray-900 dark:text-white font-medium">History</span>
                </a>
            </div>
        </div>
        
        <!-- Recent Transactions -->
        <div class="bg-white dark:bg-dark rounded-2xl p-6 shadow-lg">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Recent Transactions</h2>
            <?php if (empty($recentTransactions)): ?>
                <p class="text-gray-500 dark:text-gray-400 text-center py-8">No transactions yet</p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($recentTransactions as $tx): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 <?php echo $tx['sender_wallet'] === $walletAddress ? 'bg-red-100 dark:bg-red-900' : 'bg-green-100 dark:bg-green-900'; ?> rounded-full flex items-center justify-center">
                                    <?php if ($tx['sender_wallet'] === $walletAddress): ?>
                                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                        </svg>
                                    <?php else: ?>
                                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white">
                                        <?php echo $tx['sender_wallet'] === $walletAddress ? 'Sent' : 'Received'; ?>
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        <?php echo $tx['from_amount'] . ' ' . $tx['from_currency']; ?>
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-medium <?php echo $tx['sender_wallet'] === $walletAddress ? 'text-red-500' : 'text-green-500'; ?>">
                                    <?php echo $tx['sender_wallet'] === $walletAddress ? '-' : '+'; ?><?php echo $tx['to_amount'] . ' ' . $tx['to_currency']; ?>
                                </p>
                                <p class="text-xs text-gray-500">
                                    <?php echo date('M d, H:i', strtotime($tx['created_at'])); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a href="../history.php" class="block mt-4 text-center text-primary hover:underline">View All Transactions</a>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Market Overview -->
    <div class="bg-white dark:bg-dark rounded-2xl p-6 shadow-lg">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Market Overview</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <?php
            $stmt = $pdo->query("SELECT * FROM exchange_rates WHERE from_currency = 'USD' LIMIT 6");
            $rates = $stmt->fetchAll();
            foreach ($rates as $rate):
            ?>
            <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                <p class="text-sm text-gray-500">USD/<?php echo $rate['to_currency']; ?></p>
                <p class="text-lg font-bold text-gray-900 dark:text-white"><?php echo number_format($rate['bid_rate'], 4); ?></p>
                <p class="text-xs <?php echo $rate['volatility'] > 1 ? 'text-red-500' : 'text-green-500'; ?>">
                    Vol: <?php echo $rate['volatility']; ?>%
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

