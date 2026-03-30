<?php
/**
 * RDOM - Header Template
 */
if (!defined('APP_NAME')) {
    require_once __DIR__ . '/config.php';
}
startSecureSession();

$isLoggedIn = isLoggedIn();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$darkMode = isset($_COOKIE['dark_mode']) && $_COOKIE['dark_mode'] === 'true';
?>
<!DOCTYPE html>
<html lang="en" class="<?php echo $darkMode ? 'dark' : ''; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="RDOM - Reserve Digital Overseas Money. Decentralized currency transaction platform for seamless cross-border payments.">
    <title><?php echo defined('APP_FULL_NAME') ? APP_FULL_NAME : 'Reserve Digital Overseas Money'; ?></title>
    
    <!-- Tailwind CSS -->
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
                        danger: '#EF4444',
                        dark: '#1F2937',
                        darker: '#111827'
                    },
                    animation: {
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' }
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 5px #F4C430, 0 0 10px #F4C430' },
                            '100%': { boxShadow: '0 0 20px #F4C430, 0 0 30px #F4C430' }
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- QRCode.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/tailwind.rdom.css">
    
    <style>
        :root {
            --primary: #1E3A8A;
            --secondary: #F4C430;
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
        }
        
        .dark {
            --glass-bg: rgba(0, 0, 0, 0.3);
            --glass-border: rgba(255, 255, 255, 0.1);
        }
        
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
        }
        
        .gradient-primary {
            background: linear-gradient(135deg, #1E3A8A 0%, #3B82F6 100%);
        }
        
        .gradient-gold {
            background: linear-gradient(135deg, #F4C430 0%, #F59E0B 100%);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #F4C430 0%, #F59E0B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .skeleton {
            background: linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
        
        .dark .skeleton {
            background: linear-gradient(90deg, #374151 25%, #4B5563 50%, #374151 75%);
            background-size: 200% 100%;
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        .ticker-wrap {
            overflow: hidden;
        }
        
        .ticker {
            display: flex;
            animation: ticker 30s linear infinite;
        }
        
        @keyframes ticker {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1F2937;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #F4C430;
            border-radius: 4px;
        }
        
        .dark ::-webkit-scrollbar-track {
            background: #1F2937;
        }
        
        .dark ::-webkit-scrollbar-thumb {
            background: #F4C430;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-darker text-gray-800 dark:text-gray-100 min-h-screen transition-colors duration-300">
    
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass bg-white/80 dark:bg-dark/80 border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
<!-- Logo -->
                <a href="/index.php" class="flex items-center space-x-2">
                    <div class="w-10 h-10 gradient-primary rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-xl">R</span>
                    </div>
                    <span class="font-bold text-xl text-primary dark:text-white">RDOM</span>
                </a>
                
<!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="/index.php" class="px-3 py-2 rounded-lg <?php echo $currentPage == 'index' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'; ?>">
                        Home
                    </a>
                    <?php if ($isLoggedIn): ?>
                        <a href="/dashboard/index.php" class="px-3 py-2 rounded-lg <?php echo $currentPage == 'dashboard' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'; ?>">
                            Dashboard
                        </a>
                        <a href="/rates/live.php" class="px-3 py-2 rounded-lg <?php echo $currentPage == 'rates' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'; ?>">
                            Rates
                        </a>
                        <a href="/news/feed.php" class="px-3 py-2 rounded-lg <?php echo $currentPage == 'news' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'; ?>">
                            News
                        </a>
                        <a href="/send.php" class="px-3 py-2 rounded-lg <?php echo $currentPage == 'send' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'; ?>">
                            Send
                        </a>
                        <a href="/receive.php" class="px-3 py-2 rounded-lg <?php echo $currentPage == 'receive' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'; ?>">
                            Receive
                        </a>
                        <a href="/history.php" class="px-3 py-2 rounded-lg <?php echo $currentPage == 'history' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'; ?>">
                            History
                        </a>
                    <?php endif; ?>
                </div>
                
                <!-- Right Side -->
                <div class="flex items-center space-x-3">
                    <!-- Dark Mode Toggle -->
                    <button id="darkModeToggle" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                        <svg id="sunIcon" class="w-5 h-5 hidden dark:block" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"/>
                        </svg>
                        <svg id="moonIcon" class="w-5 h-5 block dark:hidden" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                        </svg>
                    </button>
                    
                    <?php if ($isLoggedIn): ?>
                        <!-- User Menu -->
                        <div class="relative">
                            <button id="userMenuBtn" class="flex items-center space-x-2 px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700">
                                <div class="w-8 h-8 gradient-primary rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm font-bold">
                                        <?php echo strtoupper(substr($_SESSION['wallet_address'], 0, 2)); ?>
                                    </span>
                                </div>
                                <span class="hidden sm:block text-sm font-medium">
                                    <?php echo htmlspecialchars(substr($_SESSION['wallet_address'], 0, 8)) . '...'; ?>
                                </span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            
                            <!-- Dropdown -->
                            <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white dark:bg-dark rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 py-1">
<a href="/wallet/backup.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                                    Backup Wallet
                                </a>
                                <a href="/dashboard/index.php" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                                    Dashboard
                                </a>
                                <hr class="my-1 border-gray-200 dark:border-gray-700">
                                <a href="/auth/logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-800">
                                    Logout
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
<a href="/auth/login.php" class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary">
                            Login
                        </a>
                        <a href="/auth/register.php" class="px-4 py-2 gradient-primary text-white rounded-lg hover:opacity-90 transition-opacity">
                            Get Started
                        </a>
                    <?php endif; ?>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuBtn" class="md:hidden p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
<!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white dark:bg-dark border-t border-gray-200 dark:border-gray-700">
            <div class="px-4 py-3 space-y-2">
                <a href="/index.php" class="block px-3 py-2 rounded-lg <?php echo $currentPage == 'index' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300'; ?>">
                    Home
                </a>
                <?php if ($isLoggedIn): ?>
                    <a href="/dashboard/index.php" class="block px-3 py-2 rounded-lg <?php echo $currentPage == 'dashboard' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300'; ?>">
                        Dashboard
                    </a>
                    <a href="/rates/live.php" class="block px-3 py-2 rounded-lg <?php echo $currentPage == 'rates' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300'; ?>">
                        Rates
                    </a>
                    <a href="/news/feed.php" class="block px-3 py-2 rounded-lg <?php echo $currentPage == 'news' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300'; ?>">
                        News
                    </a>
                    <a href="/send.php" class="block px-3 py-2 rounded-lg <?php echo $currentPage == 'send' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300'; ?>">
                        Send
                    </a>
                    <a href="/receive.php" class="block px-3 py-2 rounded-lg <?php echo $currentPage == 'receive' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300'; ?>">
                        Receive
                    </a>
                    <a href="/history.php" class="block px-3 py-2 rounded-lg <?php echo $currentPage == 'history' ? 'bg-primary text-white' : 'text-gray-600 dark:text-gray-300'; ?>">
                        History
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <!-- Spacer -->
    <div class="h-16"></div>
    
    <!-- Main Content Start -->
    <main class="min-h-screen">
    
    <!-- JavaScript for interactivity -->
    <script>
        // Dark mode toggle
        const darkModeToggle = document.getElementById('darkModeToggle');
        if (darkModeToggle) {
            darkModeToggle.addEventListener('click', () => {
                document.documentElement.classList.toggle('dark');
                const isDark = document.documentElement.classList.contains('dark');
                document.cookie = 'dark_mode=' + isDark + ';path=/;max-age=31536000';
            });
        }
        
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
        
        // User dropdown toggle
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');
        if (userMenuBtn && userDropdown) {
            userMenuBtn.addEventListener('click', () => {
                userDropdown.classList.toggle('hidden');
            });
            
            document.addEventListener('click', (e) => {
                if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                    userDropdown.classList.add('hidden');
                }
            });
        }
    </script>

