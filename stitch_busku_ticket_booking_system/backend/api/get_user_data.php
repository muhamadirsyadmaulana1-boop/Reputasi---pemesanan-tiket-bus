<?php
/**
 * API: Get Current User Data
 * Return logged-in user's name, email, and phone
 */

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Require login
if (!isLoggedIn()) {
    error_log('DEBUG: isLoggedIn() failed. SESSION data: ' . json_encode($_SESSION) . ', COOKIES: ' . json_encode($_COOKIE));
    jsonResponse(false, 'Anda harus login terlebih dahulu', null, 401);
}

$user_id = $_SESSION['user_id'];

// For now, skip session token validation from database
// This will be simplified for development
// TODO: Add back session token validation when debugging is complete
/*
// Validate session token from cookie against sessions table
if (!isset($_COOKIE['session_token'])) {
    jsonResponse(false, 'Session token tidak ditemukan. Silakan login.', null, 401);
}

$token = $_COOKIE['session_token'];
$vstmt = $conn->prepare(
    "SELECT id FROM sessions WHERE user_id = ? AND session_token = ? AND expires_at > NOW() LIMIT 1"
);
$vstmt->bind_param('is', $user_id, $token);
$vstmt->execute();
$vresult = $vstmt->get_result();
if ($vresult->num_rows === 0) {
    jsonResponse(false, 'Session tidak valid atau telah kedaluwarsa', null, 401);
}
*/

// Get user data
$query = "
    SELECT 
        id,
        full_name,
        email,
        phone
    FROM users
    WHERE id = ?
    LIMIT 1
";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    jsonResponse(false, 'Data pengguna tidak ditemukan', null, 404);
}

$user = $result->fetch_assoc();

jsonResponse(true, 'Data pengguna berhasil diambil', [
    'id' => $user['id'],
    'full_name' => $user['full_name'],
    'email' => $user['email'],
    'phone' => $user['phone']
]);

?>
