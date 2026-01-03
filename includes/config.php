<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hanimor_db');

// Site Configuration
define('SITE_NAME', 'Hanimor Garments');
define('SITE_URL', 'http://localhost/Hanimor/');
define('UPLOADS_DIR', __DIR__ . '/../images/');
define('UPLOADS_URL', SITE_URL . 'images/');

// Payment Gateway Configuration
// bKash - Get your credentials from https://www.bkash.com
define('BKASH_APP_KEY', 'YOUR_BKASH_APP_KEY_HERE');
define('BKASH_APP_SECRET', 'YOUR_BKASH_APP_SECRET_HERE');
define('BKASH_USERNAME', 'YOUR_BKASH_USERNAME_HERE');
define('BKASH_PASSWORD', 'YOUR_BKASH_PASSWORD_HERE');
define('BKASH_MODE', 'sandbox'); // 'sandbox' or 'production'

// Payment Settings
define('CURRENCY', 'BDT'); // Bangladeshi Taka
define('PAYMENT_METHOD', 'multiple'); // 'credit_card', 'bkash', 'cod', or 'multiple'

// Session settings
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enable error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
