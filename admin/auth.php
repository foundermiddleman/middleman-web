<?php
/**
 * Admin Authentication Guard
 * Include this file at the top of admin pages
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Regenerate session ID periodically for security
if (!isset($_SESSION['last_regenerate'])) {
    $_SESSION['last_regenerate'] = time();
} elseif (time() - $_SESSION['last_regenerate'] > 300) { // 5 minutes
    session_regenerate_id(true);
    $_SESSION['last_regenerate'] = time();
}

/**
 * Logout function
 */
function admin_logout() {
    session_destroy();
    header('Location: login.php');
    exit;
}

/**
 * Check if user is logged in
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Get current admin user info
 */
function get_current_admin() {
    if (!is_admin_logged_in()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['admin_user_id'] ?? null,
        'username' => $_SESSION['admin_username'] ?? null,
        'email' => $_SESSION['admin_email'] ?? null
    ];
}
?>
