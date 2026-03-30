<?php
/**
 * RDOM - Landing Page
 * Reserve Digital Overseas Money v2.0
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="relative overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 gradient-primary opacity-90"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PHBhdGggZD0iTTM2IDM0djJoLTJ2LTJoMnptMC00aDJ2MmgtMnYtMnptLTQgNHYyaC0ydi0yaDJ6bTQtOGgydjJoLTJ2LTJ6bTgtOGgydjJoLTJ2LTJ6bS04IDhoMnYyaC0ydi0yek0zMiAzNnYyaC0ydi0yaDJ6Ii8+PC9nPjwvZz48L3N2Zz4=')] opacity-30"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
        <div class="text-center">
            <!-- Badge -->
            <div class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/90 text-sm mb-8 animate-fade-in">
                <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                Live Exchange Rates • 50+ Currencies
            </div>
            
            <!-- Main Heading -->
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6 animate-fade-in" style="animation-delay: 0.1s;">
                Reserve Digital<br>
                <span class="text-secondary">Overseas Money</span>
            </h1>
            
            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-white/80 mb-10 max-w-3xl mx-auto animate-fade-in" style="animation-delay: 0.2s;">
                A world-class, decentralized currency transaction platform for seamless cross-border payments. 
                Send money globally with automatic currency conversion.
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in" style="animation-delay: 0.3s;">
                <a href="auth/register.php" class="px-8 py-4 gradient-gold text-gray-900 font-semibold rounded-xl hover:opacity-90 transition-all transform hover:scale-105 shadow-lg">
                    Get Started Free
                </a>
                <a href="rates/live.php" class="px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-xl hover:bg-white/20 transition-all border border-white/20">
                    View Live Rates
                </a>
            </div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-20 left-10 w-20 h-20 bg-secondary/20 rounded-full blur-xl animate-float"></div>
        <div class="absolute bottom-20 right-10 w-32 h-32 bg-blue-400/20 rounded-full blur-xl animate-float" style="animation-delay: 1s;"></div>
    </div>
</section>

<!-- Live Rates Ticker -->
<section class="bg-gray-900 dark:bg-black py-3 overflow-hidden">
    <div class="ticker-wrap">
        <div class="ticker">
            <?php
            // Get live rates from database
            $pdo = getDBConnection();
            $rates = [];
            if ($pdo) {
                $stmt = $pdo->query("SELECT from_currency, to_currency, bid_rate FROM exchange_rates ORDER BY from_currency LIMIT 20");
                $rates = $stmt->fetchAll();
            }
            
            $tickerItems = array_merge($rates, $rates); // Duplicate for seamless loop
            foreach ($tickerItems as $rate): ?>
                <div class="ticker-item flex items-center space-x-2 mx-6">
                    <span class="text-white/60"><?php echo htmlspecialchars($rate['from_currency']); ?>/<?php echo htmlspecialchars($rate['to_currency']); ?></span>
                    <span class="text-green-400 font-semibold"><?php echo number_format($rate['bid_rate'], 4); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gray-50 dark:bg-darker">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Why Choose RDOM?
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Experience the future of cross-border payments with our revolutionary platform.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white dark:bg-dark rounded-2xl p-8 shadow-lg card-hover">
                <div class="w-14 h-14 gradient-primary rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Instant Transfers</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Send money globally in seconds. Automatic currency conversion at real-time exchange rates with minimal fees.
                </p>
            </div>
            
            <!-- Feature 2 -->
            <div class="bg-white dark:bg-dark rounded-2xl p-8 shadow-lg card-hover">
                <div class="w-14 h-14 gradient-gold rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Secure Blockchain</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Your funds are protected by military-grade encryption. 12-word seed phrase authentication for maximum security.
                </p>
            </div>
            
            <!-- Feature 3 -->
            <div class="bg-white dark:bg-dark rounded-2xl p-8 shadow-lg card-hover">
                <div class="w-14 h-14 bg-green-500 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">50+ Currencies</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Support for over 50 major world currencies. Real-time rates updated every 30 seconds from global markets.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Supported Currencies -->
<section class="py-20 bg-white dark:bg-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Supported Currencies
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Major currencies from around the world
            </p>
        </div>
        
        <div class="grid grid-cols-4 md:grid-cols-8 lg:grid-cols-10 gap-4">
            <?php
            $currencies = ['USD', 'EUR', 'GBP', 'JPY', 'INR', 'RUB', 'CNY', 'BRL', 'ZAR', 'AED', 'CAD', 'AUD', 'CHF', 'SEK', 'NOK', 'DKK', 'SGD', 'HKD', 'KRW', 'MXN'];
            foreach ($currencies as $currency): ?>
                <div class="flex items-center justify-center p-4 bg-gray-50 dark:bg-gray-800 rounded-xl hover:bg-primary/10 transition-colors cursor-pointer">
                    <span class="font-semibold text-gray-700 dark:text-gray-300"><?php echo $currency; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-8">
            <a href="rates/live.php" class="inline-flex items-center text-primary hover:text-secondary font-semibold">
                View All Rates
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-20 bg-gray-50 dark:bg-darker">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                How It Works
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Get started in three simple steps
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Step 1 -->
            <div class="text-center">
                <div class="w-16 h-16 gradient-primary rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold">
                    1
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Create Your Wallet</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Generate your secure 12-word seed phrase. This is your unique identity on the RDOM blockchain.
                </p>
            </div>
            
            <!-- Step 2 -->
            <div class="text-center">
                <div class="w-16 h-16 gradient-primary rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold">
                    2
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Add Funds</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Deposit funds in your preferred currency. We support 50+ currencies with real-time conversion.
                </p>
            </div>
            
            <!-- Step 3 -->
            <div class="text-center">
                <div class="w-16 h-16 gradient-primary rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold">
                    3
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Send Globally</h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Send money to anyone, anywhere. Automatic conversion to recipient's local currency.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-20 gradient-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">50+</div>
                <div class="text-white/80">Currencies</div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">0.5%</div>
                <div class="text-white/80">Platform Fee</div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">30s</div>
                <div class="text-white/80">Rate Updates</div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">24/7</div>
                <div class="text-white/80">Support</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-white dark:bg-dark">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-6">
            Ready to Get Started?
        </h2>
        <p class="text-lg text-gray-600 dark:text-gray-400 mb-8">
            Join thousands of users worldwide using RDOM for seamless cross-border payments.
        </p>
        <a href="auth/register.php" class="inline-flex items-center px-8 py-4 gradient-gold text-gray-900 font-semibold rounded-xl hover:opacity-90 transition-all transform hover:scale-105 shadow-lg">
            Create Your Wallet
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

