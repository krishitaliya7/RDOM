<?php
/**
 * RDOM - Market News Page
 * Global market intelligence
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getDBConnection();
$news = [];
$category = $_GET['category'] ?? '';

if ($pdo) {
    if ($category) {
        $stmt = $pdo->prepare("SELECT * FROM market_news WHERE category = ? ORDER BY date_event DESC, created_at DESC");
        $stmt->execute([$category]);
    } else {
        $stmt = $pdo->query("SELECT * FROM market_news ORDER BY date_event DESC, created_at DESC LIMIT 20");
    }
    $news = $stmt->fetchAll();
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Market Intelligence</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Latest currency news and economic events</p>
        </div>
        
        <!-- Category Filter -->
        <div class="mt-4 md:mt-0 flex flex-wrap gap-2">
            <a href="?" class="px-4 py-2 rounded-lg <?php echo !$category ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300'; ?>">All</a>
            <a href="?category=trade" class="px-4 py-2 rounded-lg <?php echo $category === 'trade' ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300'; ?>">Trade</a>
            <a href="?category=policy" class="px-4 py-2 rounded-lg <?php echo $category === 'policy' ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300'; ?>">Policy</a>
            <a href="?category=central_bank" class="px-4 py-2 rounded-lg <?php echo $category === 'central_bank' ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300'; ?>">Central Bank</a>
            <a href="?category=market" class="px-4 py-2 rounded-lg <?php echo $category === 'market' ? 'bg-primary text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300'; ?>">Market</a>
        </div>
    </div>
    
    <!-- News Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($news as $item): ?>
        <div class="bg-white dark:bg-dark rounded-2xl shadow-lg overflow-hidden card-hover">
            <div class="p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="px-2 py-1 text-xs rounded-full <?php 
                        echo $item['category'] === 'trade' ? 'bg-blue-100 text-blue-800' :
                             ($item['category'] === 'policy' ? 'bg-purple-100 text-purple-800' :
                             ($item['category'] === 'central_bank' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'));
                    ?>">
                        <?php echo ucfirst(str_replace('_', ' ', $item['category'])); ?>
                    </span>
                    <span class="text-sm text-gray-500"><?php echo date('M d, Y', strtotime($item['date_event'])); ?></span>
                </div>
                
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                    <?php echo htmlspecialchars($item['title']); ?>
                </h3>
                
                <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">
                    <?php echo htmlspecialchars(substr($item['content'], 0, 150)); ?>...
                </p>
                
                <?php if ($item['source_url']): ?>
                    <a href="<?php echo htmlspecialchars($item['source_url']); ?>" target="_blank" class="text-primary hover:underline text-sm">
                        Read more →
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (empty($news)): ?>
        <div class="text-center py-12">
            <p class="text-gray-500 dark:text-gray-400">No news available</p>
        </div>
    <?php endif; ?>
    
    <!-- Economic Calendar -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Upcoming Economic Events</h2>
        <div class="bg-white dark:bg-dark rounded-2xl shadow-lg p-6">
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">FOMC Meeting</p>
                        <p class="text-sm text-gray-500">US Federal Reserve</p>
                    </div>
                    <span class="text-sm text-gray-500">Dec 18, 2024</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">ECB Interest Rate Decision</p>
                        <p class="text-sm text-gray-500">European Central Bank</p>
                    </div>
                    <span class="text-sm text-gray-500">Jan 15, 2025</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">BOE Rate Decision</p>
                        <p class="text-sm text-gray-500">Bank of England</p>
                    </div>
                    <span class="text-sm text-gray-500">Jan 30, 2025</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

