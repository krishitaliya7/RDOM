/**
 * RDOM - Main Application JavaScript
 */

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('RDOM v2.0 loaded');
    
    // Check for saved dark mode preference
    if (localStorage.getItem('darkMode') === 'true' || 
        (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    }
});

// Dark mode toggle functionality
function initDarkMode() {
    const toggle = document.getElementById('darkModeToggle');
    if (toggle) {
        toggle.addEventListener('click', function() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
        });
    }
}

// Mobile menu toggle
function initMobileMenu() {
    const btn = document.getElementById('mobileMenuBtn');
    const menu = document.getElementById('mobileMenu');
    
    if (btn && menu) {
        btn.addEventListener('click', function() {
            menu.classList.toggle('hidden');
        });
    }
}

// User dropdown toggle
function initUserDropdown() {
    const btn = document.getElementById('userMenuBtn');
    const dropdown = document.getElementById('userDropdown');
    
    if (btn && dropdown) {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
        });
        
        document.addEventListener('click', function(e) {
            if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    }
}

// Format currency
function formatCurrency(amount, currency = 'USD') {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: currency
    }).format(amount);
}

// Copy to clipboard
function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(function() {
            showNotification('Copied to clipboard!');
        });
    } else {
        // Fallback
        const textarea = document.createElement('textarea');
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        showNotification('Copied to clipboard!');
    }
}

// Show notification
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `fixed top-20 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    } text-white`;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(function() {
        notification.remove();
    }, 3000);
}

// Format wallet address (truncate)
function formatWalletAddress(address, chars = 8) {
    if (!address) return '';
    if (address.length <= chars * 2) return address;
    return address.substring(0, chars) + '...' + address.substring(address.length - chars);
}

// Validate seed phrase (12 words)
function validateSeedPhrase(phrase) {
    const words = phrase.trim().split(/\s+/);
    return words.length === 12;
}

// Generate transaction signature
async function generateSignature(data, seedPhrase) {
    const encoder = new TextEncoder();
    const dataBuffer = encoder.encode(data + seedPhrase);
    const hashBuffer = await crypto.subtle.digest('SHA-256', dataBuffer);
    const hashArray = Array.from(new Uint8Array(hashBuffer));
    return hashArray.map(b => b.toString(16).padStart(2, '0')).join('');
}

// Rate converter
function convertCurrency(amount, fromRate, toRate) {
    if (!fromRate || !toRate) return amount;
    // Convert to USD first, then to target
    const usdAmount = amount / fromRate;
    return usdAmount * toRate;
}

// Auto-refresh rates (every 30 seconds)
function initRateAutoRefresh(refreshCallback) {
    setInterval(function() {
        if (refreshCallback && typeof refreshCallback === 'function') {
            refreshCallback();
        }
    }, 30000);
}

// Initialize all
initDarkMode();
initMobileMenu();
initUserDropdown();

