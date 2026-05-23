<?php
/**
 * Database Configuration
 * Koneksi ke MySQL melalui XAMPP
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP password kosong
define('DB_NAME', 'busku_db');
define('DB_PORT', 3306);

// Session Configuration
define('SESSION_TIMEOUT', 86400); // 24 hours
define('COOKIE_SECURE', false); // true untuk HTTPS only
define('COOKIE_HTTPONLY', true);

// Application Settings
define('APP_NAME', 'BusKu');
define('APP_URL', 'http://localhost/stitch_busku_ticket_booking_system');

define('TRANSITLAND_API_BASE', 'https://transit.land/api/v2/rest');
define('TRANSITLAND_API_KEY', 'b8XRgZLe3x5BIMY63ribWJynE9q7SrRX'); // Masukkan API key Transitland jika tersedia
define('TRANSITLAND_ROUTE_TYPE', 3); // 3 = bus (GTFS vehicle type)
define('UPLOAD_DIR', __DIR__ . '/../uploads/');

// Create MySQLi Connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check Connection
if ($conn->connect_error) {
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]));
}

// Set Charset to UTF-8
$conn->set_charset('utf8mb4');

// Error Reporting (untuk development)
if ($_SERVER['SERVER_NAME'] === 'localhost') {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    ini_set('display_errors', 0);
}

// Return connection untuk digunakan di file lain
?>
