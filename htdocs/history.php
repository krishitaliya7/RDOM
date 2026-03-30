<?php
/**
 * RDOM - Transaction History Page
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';

if (!isLoggedIn()) {
    header('Location: /auth/login.php');
    exit;
}

$walletAddress = $_SESSION['wallet_address'];
$pdo = getDBConnection();
$transactions = [];

if ($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE sender_wallet = ? OR receiver_wallet = ? ORDER BY created_at DESC LIMIT 50");
    $stmt->execute([$walletAddress, $walletAddress]);
    $transactions = $stmt->fetchAll();
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Transaction History</h1>
    
    <div class="bg-white dark:bg-dark rounded-2xl shadow-xl overflow-hidden">
        <?php if (empty($transactions)): ?>
            <div class="p-8 text-center">
                <p class="text-gray-500 dark:text-gray-400">No transactions yet</p>
                <a href="/send.php" class="inline-block mt-4 text-primary hover:underline">Send your first transaction</a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Converted</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Rate</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tx Hash</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php foreach ($transactions as $tx): ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-white">
                                <?php echo date('M d, Y H:i', strtotime($tx['created_at'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($tx['sender_wallet'] === $walletAddress): ?>
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Sent</span>
                                <?php else: ?>
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Received</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-white">
                                <?php echo $tx['from_amount']; ?> <?php echo $tx['from_currency']; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-white">
                                <?php echo $tx['to_amount']; ?> <?php echo $tx['to_currency']; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                <?php echo number_format($tx['exchange_rate'], 6); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full <?php 
                                    echo $tx['status'] === 'confirmed' ? 'bg-green-100 text-green-800' : 
                                        ($tx['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); 
                                ?>">
                                    <?php echo ucfirst($tx['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono text-xs text-gray-500"><?php echo substr($tx['tx_hash'], 0, 16); ?>...</span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

