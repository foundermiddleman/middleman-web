<?php
/**
 * Path Configuration
 * Auto-detects environment and sets correct paths for localhost and hosting
 */

// Detect if we're on localhost or production
$is_localhost = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', '::1']);

// Set base URL and path based on environment
if ($is_localhost) {
    // Localhost configuration
    define('BASE_URL', '/middleman');
    define('BASE_PATH', '/middleman');
    define('FULL_URL', 'http://localhost/middleman');
} else {
    // Production/Hosting configuration
    define('BASE_URL', '');
    define('BASE_PATH', '');
    define('FULL_URL', 'https://' . $_SERVER['HTTP_HOST']);
}

// Helper function to get correct URL
function get_url($path = '') {
    $path = ltrim($path, '/');
    return BASE_URL . ($path ? '/' . $path : '');
}

// Helper function to get asset URL
function asset_url($path) {
    return get_url($path);
}
?>
