<?php
/**
 * RDOM - Live Rates Page
 * Real-time currency exchange rates
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getDBConnection();
$rates = [];
$search = $_GET['search'] ?? '';

// Get rates from database
if ($pdo) {
    if ($search) {
        $stmt = $pdo->prepare("SELECT * FROM exchange_rates WHERE from_currency LIKE ? OR to_currency LIKE ? ORDER BY from_currency, to_currency");
        $stmt->execute(["%$search%", "%$search%"]);
    } else {
        $stmt = $pdo->query("SELECT * FROM exchange_rates ORDER BY from_currency, to_currency");
    }
    $rates = $stmt->fetchAll();
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Live Exchange Rates</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Real-time rates updated every 30 seconds</p>
        </div>
        
        <!-- Search -->
        <form method="GET" class="mt-4 md:mt-0">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search currencies..."
                   class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
        </form>
    </div>
    
    <!-- Top Pairs -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <?php
        $topPairs = [
            ['USD', 'EUR'], ['USD', 'INR'], ['EUR', 'GBP'], ['USD', 'JPY'], ['USD', 'CNY']
        ];
        foreach ($topPairs as $pair):
            $stmt = $pdo->prepare("SELECT * FROM exchange_rates WHERE from_currency = ? AND to_currency = ?");
            $stmt->execute([$pair[0], $pair[1]]);
            $rate = $stmt->fetch();
            if ($rate):
        ?>
        <div class="bg-white dark:bg-dark rounded-xl p-4 shadow-lg card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg font-bold text-gray-900 dark:text-white"><?php echo $pair[0]; ?>/<?php echo $pair[1]; ?></p>
                    <p class="text-sm text-gray-500">US Dollar / <?php echo $pair[1]; ?></p>
                </div>
                <div class="text-right">
                    <p class="text-lg font-bold text-gray-900 dark:text-white"><?php echo number_format($rate['bid_rate'], 4); ?></p>
                    <p class="text-xs <?php echo $rate['volatility'] > 1 ? 'text-red-500' : 'text-green-500'; ?>">
                        Vol: <?php echo $rate['volatility']; ?>%
                    </p>
                </div>
            </div>
        </div>
        <?php endif; endforeach; ?>
    </div>
    
    <!-- All Rates Table -->
    <div class="bg-white dark:bg-dark rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Currency Pair</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Bid Rate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ask Rate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Volatility</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Last Updated</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php foreach ($rates as $rate): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="text-lg font-bold text-gray-900 dark:text-white"><?php echo $rate['from_currency']; ?></span>
                                <span class="mx-2 text-gray-400">→</span>
                                <span class="text-lg font-bold text-gray-900 dark:text-white"><?php echo $rate['to_currency']; ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-white"><?php echo number_format($rate['bid_rate'], 6); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-white"><?php echo number_format($rate['ask_rate'], 6); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full <?php echo $rate['volatility'] > 1 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'; ?>">
                                <?php echo $rate['volatility']; ?>%
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500"><?php echo date('M d, H:i', strtotime($rate['last_updated'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

