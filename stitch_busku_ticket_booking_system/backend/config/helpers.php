<?php
/**
 * Helper Functions
 * Fungsi-fungsi utility untuk digunakan di seluruh aplikasi
 */

// Include Database Configuration
require_once __DIR__ . '/database.php';

/**
 * Generate Random Token
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Hash Password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify Password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Sanitize Input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate Email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate Phone Number (Indonesian format)
 */
function validatePhone($phone) {
    // Accepts: +62xxx, 0xxx, 62xxx formats
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return preg_match('/^(\+62|62|0)[0-9]{9,12}$/', $phone);
}

/**
 * Generate Booking Code
 */
function generateBookingCode() {
    $prefix = 'BK';
    $timestamp = date('YmdHi');
    $random = strtoupper(substr(uniqid(), -4));
    return $prefix . $timestamp . $random;
}

/**
 * Format Currency (Rupiah)
 */
function formatRupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Format Date (Indonesian format)
 */
function formatDateID($date) {
    $months = [
        'January' => 'Januari',
        'February' => 'Februari',
        'March' => 'Maret',
        'April' => 'April',
        'May' => 'Mei',
        'June' => 'Juni',
        'July' => 'Juli',
        'August' => 'Agustus',
        'September' => 'September',
        'October' => 'Oktober',
        'November' => 'November',
        'December' => 'Desember'
    ];
    
    $formatted = date('d F Y', strtotime($date));
    foreach ($months as $en => $id) {
        $formatted = str_replace($en, $id, $formatted);
    }
    return $formatted;
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header('Location: ' . $url);
    exit();
}

/**
 * JSON Response
 */
function jsonResponse($success, $message, $data = null, $code = 200) {
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit();
}

/**
 * Call Transitland REST API
 */
function transitlandRequest($endpoint, $params = []) {
    if (empty(TRANSITLAND_API_KEY)) {
        return null;
    }

    $params['apikey'] = TRANSITLAND_API_KEY;
    $url = rtrim(TRANSITLAND_API_BASE, '/') . '/' . ltrim($endpoint, '/');
    $url .= '?' . http_build_query($params);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'User-Agent: BusKu Transitland Proxy/1.0'
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error || $httpCode !== 200) {
        return [
            'error' => true,
            'http_code' => $httpCode,
            'message' => $error ?: 'Transitland request failed with HTTP ' . $httpCode,
            'response' => $response
        ];
    }

    return json_decode($response, true);
}

/**
 * Check if User is Logged In
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get Current User
 */
function getCurrentUser($conn) {
    if (!isLoggedIn()) {
        return null;
    }
    
    $user_id = $_SESSION['user_id'];
    $result = $conn->query("SELECT * FROM users WHERE id = $user_id LIMIT 1");
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

/**
 * Check User Role
 */
function hasRole($role) {
    if (!isLoggedIn()) {
        return false;
    }
    
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Check if User is Admin
 */
function isAdmin() {
    return hasRole('admin');
}

/**
 * Check if User is Driver
 */
function isDriver() {
    return hasRole('driver');
}

/**
 * Check if User is Regular User
 */
function isRegularUser() {
    return hasRole('user');
}

/**
 * Require Login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        redirect(APP_URL . '/backend/auth/login.php');
    }
}

/**
 * Require Admin Role
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        http_response_code(403);
        die('Access Denied');
    }
}

/**
 * Require Driver Role
 */
function requireDriver() {
    requireLogin();
    if (!isDriver()) {
        http_response_code(403);
        die('Access Denied');
    }
}

/**
 * Get Query Parameter
 */
function getParam($key, $default = null) {
    return isset($_GET[$key]) ? sanitize($_GET[$key]) : $default;
}

/**
 * Get Post Parameter
 */
function postParam($key, $default = null) {
    return isset($_POST[$key]) ? sanitize($_POST[$key]) : $default;
}

/**
 * Escape SQL String
 */
function escapeSql($conn, $string) {
    return $conn->real_escape_string($string);
}

?>
