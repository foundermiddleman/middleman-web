<?php
/**
 * Middleman Corporates - Configuration File
 * 
 * Central configuration for the entire website
 * Loads sensitive data from .env file
 */

// Load environment variables
require_once __DIR__ . '/env_loader.php';

// Site Configuration
define('SITE_NAME', env('SITE_NAME', 'Middleman Corporates'));
define('SITE_TAGLINE', 'Your Trusted Partner for Corporate Supplies');
define('SITE_URL', env('SITE_URL', 'https://middlemancorporates.com'));
define('SITE_EMAIL', env('SITE_EMAIL', 'sales@middlemancorporates.com'));
define('SITE_PHONE', env('SITE_PHONE', '+1 (555) 123-4567'));
define('SITE_ADDRESS', env('SITE_ADDRESS', '123 Business Avenue, Corporate District'));

// SEO Configuration
define('SITE_DESCRIPTION', 'Your trusted partner for premium corporate supplies. We connect businesses with leading brands to deliver quality products for all your corporate needs.');
define('SITE_KEYWORDS', 'corporate supplies, business supplies, corporate gifting, branded products, wholesale corporate supplies, office supplies');
define('SITE_AUTHOR', 'Middleman Corporates');

// Social Media Links
define('FACEBOOK_URL', env('FACEBOOK_URL', 'https://facebook.com/middlemancorporates'));
define('TWITTER_URL', env('TWITTER_URL', 'https://twitter.com/middlemancorp'));
define('LINKEDIN_URL', env('LINKEDIN_URL', 'https://linkedin.com/company/middleman-corporates'));
define('INSTAGRAM_URL', env('INSTAGRAM_URL', 'https://instagram.com/middlemancorporates'));

// Email Configuration
define('CONTACT_EMAIL', env('CONTACT_EMAIL', 'sales@middlemancorporates.com'));
define('NEWSLETTER_EMAIL', env('NEWSLETTER_EMAIL', 'sales@middlemancorporates.com'));
define('EMAIL_FROM_NAME', 'Middleman Corporates Website');

// Environment
define('ENVIRONMENT', env('APP_ENV', 'development')); // development or production
define('DEBUG_MODE', env('APP_DEBUG', ENVIRONMENT === 'development'));

// Error Reporting
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone
date_default_timezone_set('America/New_York'); // Update to your timezone

// Security
define('ENABLE_CSRF_PROTECTION', true);
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Logging
define('LOG_DIRECTORY', __DIR__ . '/' . env('LOG_DIRECTORY', 'logs/'));
define('ENABLE_LOGGING', env('ENABLE_LOGGING', true));

// File Upload (if needed in future)
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']);

/**
 * Helper Functions
 */

/**
 * Get configuration value
 */
function get_config($key, $default = null) {
    return defined($key) ? constant($key) : $default;
}

/**
 * Log message to file
 */
function log_message($message, $type = 'info') {
    if (!ENABLE_LOGGING) return;
    
    $log_dir = LOG_DIRECTORY;
    
    // Create logs directory if it doesn't exist
    if (!is_dir($log_dir)) {
        @mkdir($log_dir, 0777, true);
    }
    
    $log_file = $log_dir . date('Y-m-d') . '.log';
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[{$timestamp}] [{$type}] {$message}\n";
    
    // Suppress warnings and check if write was successful
    @file_put_contents($log_file, $log_entry, FILE_APPEND);
}

/**
 * Sanitize input
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Validate email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get client IP address
 */
function get_client_ip() {
    $ip = '';
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

/**
 * Send JSON response
 */

function send_json_response($data, $status_code = 200) {
    http_response_code($status_code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>
