<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection for admin panel
$config_path = dirname(__DIR__, 2) . '/config/database.php';
if (file_exists($config_path)) {
    require_once $config_path;
}

// Admin authentication check
function checkAdminAuth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: login.php');
        exit;
    }
}

// Admin login function
function adminLogin($username, $password) {
    // For demo purposes, using hardcoded credentials
    // In production, store hashed passwords in database
    $admin_username = 'admin';
    $admin_password = 'admin123'; // In production, use password_hash()
    
    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        return true;
    }
    return false;
}

// Admin logout function
function adminLogout() {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Check if admin is logged in for display purposes
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}
?>

<!-- DELETE THIS FILE - Not needed with current structure -->