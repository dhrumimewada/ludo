<?php
/**
 * PHPUnit Bootstrap File
 * 
 * Initializes the test environment and handles session/output issues
 */

// Set error handling to suppress warnings about session/headers
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Define test mode to prevent code execution
define('TESTING_MODE', true);

// Start output buffering before anything else
if (!ob_get_level()) {
    ob_start();
}

// Initialize session handling in test environment
if (session_status() === PHP_SESSION_NONE) {
    // Session hasn't started yet, which is what we want for tests
    // Each test will handle its own session initialization
}

// Autoload classes if needed
spl_autoload_register(function ($class) {
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    $file = __DIR__ . DIRECTORY_SEPARATOR . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

