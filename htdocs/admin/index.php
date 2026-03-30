<?php
/**
 * RDOM - Admin Panel
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/header.php';

// Simple admin check (in production, implement proper admin authentication)
$isAdmin = true; // For demo purposes

$pdo = getDBConnection();
$stats = [
    'total_users' => 0,
    'total_transactions' => 0,
    'total_volume' => 0,
];

if ($pdo) {
    // Get stats
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $stats['total_users'] = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM transactions");
    $stats['total_transactions'] = $stmt->fetch()['count'];
    
    $stmt = $pdo->query("SELECT SUM(from_amount) as total FROM transactions");
    $stats['total_volume'] = $stmt->fetch()['total'] ?? 0;
    
    // Get recent transactions
    $stmt = $pdo->query("SELECT * FROM transactions ORDER BY created_at DESC LIMIT 10");
    $recentTx = $stmt->fetchAll();
    
    // Get all users
    $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 10");
    $users = $stmt->fetchAll();
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Admin Dashboard</h1>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-dark rounded-xl p-6 shadow-lg">
            <div class="text-gray-500 dark:text-gray-400 mb-2">Total Users</div>
            <div class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo number_format($stats['total_users']); ?></div>
        </div>
        <div class="bg-white dark:bg-dark rounded-xl p-6 shadow-lg">
            <div class="text-gray-500 dark:text-gray-400 mb-2">Total Transactions</div>
            <div class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo number_format($stats['total_transactions']); ?></div>
        </div>
        <div class="bg-white dark:bg-dark rounded-xl p-6 shadow-lg">
            <div class="text-gray-500 dark:text-gray-400 mb-2">Total Volume</div>
            <div class="text-3xl font-bold text-gray-900 dark:text-white">$<?php echo number_format($stats['total_volume'], 2); ?></div>
        </div>
        <div class="bg-white dark:bg-dark rounded-xl p-6 shadow-lg">
            <div class="text-gray-500 dark:text-gray-400 mb-2">Active Currencies</div>
            <div class="text-3xl font-bold text-gray-900 dark:text-white">30</div>
        </div>
    </div>
    
    <!-- Recent Transactions -->
    <div class="bg-white dark:bg-dark rounded-2xl shadow-xl mb-8">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Recent Transactions</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tx Hash</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">From</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">To</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php foreach ($recentTx as $tx): ?>
                    <tr>
                        <td class="px-6 py-4 font-mono text-sm"><?php echo substr($tx['tx_hash'], 0, 16); ?>...</td>
                        <td class="px-6 py-4"><?php echo $tx['sender_wallet']; ?></td>
                        <td class="px-6 py-4"><?php echo $tx['receiver_wallet']; ?></td>
                        <td class="px-6 py-4"><?php echo $tx['from_amount'] . ' ' . $tx['from_currency']; ?></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full <?php echo $tx['status'] === 'confirmed' ? 'bg-green-100' : 'bg-yellow-100'; ?>">
                                <?php echo $tx['status']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Users Table -->
    <div class="bg-white dark:bg-dark rounded-2xl shadow-xl">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Recent Users</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Wallet</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Country</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="px-6 py-4 font-mono text-sm"><?php echo $user['wallet_address']; ?></td>
                        <td class="px-6 py-4"><?php echo $user['country']; ?></td>
                        <td class="px-6 py-4"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

