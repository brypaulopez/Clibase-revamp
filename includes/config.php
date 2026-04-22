<?php
// ============================================
// SITE CONFIGURATION
// ============================================

// Define absolute root path (go up one level from includes folder)
define('ROOT_PATH', dirname(__DIR__));  // This goes from /includes to root folder

// Site Information
$site_name = "Clibase Technology Inc.";
$site_url = "http://localhost/Revamp-clibase-site";  // Change to your domain
$site_email = "info@clibase.com";

// Set default timezone
date_default_timezone_set('Asia/Manila');

// Error Reporting (turn OFF in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start Session (for user data, cart, etc.)
session_start();

// ============================================
// DATABASE CONFIGURATION (Optional)
// ============================================
// Uncomment when you have database
// define('DB_HOST', 'localhost');
// define('DB_NAME', 'my_database');
// define('DB_USER', 'root');
// define('DB_PASSWORD', '');

// Function to get site URL
function site_url($path = '') {
    global $site_url;
    return rtrim($site_url, '/') . '/' . ltrim($path, '/');
}

// Function to get asset URL
function asset_url($path = '') {
    global $site_url;
    return rtrim($site_url, '/') . '/assets/' . ltrim($path, '/');
}

function pages_url($path = '') {
    global $site_url;
    return rtrim($site_url, '/') . '/pages/' . ltrim($path, '/');
}

function includes_url($path = '') {
    global $site_url;
    return rtrim($site_url, '/') . '/includes/' . ltrim($path, '/');
}

// File system path helper (returns absolute path from site root)
function root($path = '') {
    return ROOT_PATH . '/' . ltrim($path, '/');
}
?>