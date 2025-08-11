<?php
/**
 * Application Configuration
 * 
 * This file contains global configuration settings for the application.
 */

// Application settings
define('APP_NAME', 'LMS Course Registration');
define('APP_VERSION', '1.0.0');
define('BASE_URL', '/'); // Update this with your base URL if needed

// Session settings
define('SESSION_LIFETIME', 3600); // 1 hour

// Error reporting settings
define('DISPLAY_ERRORS', true); // Set to false in production

// Initialize application settings
function initApp() {
    // Set error reporting based on configuration
    if (DISPLAY_ERRORS) {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
    } else {
        error_reporting(0);
        ini_set('display_errors', 0);
    }
    
    // Start session with secure settings
    if (session_status() === PHP_SESSION_NONE) {
        // Set session cookie parameters for better security
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => true
        ]);
        
        session_start();
    }
}