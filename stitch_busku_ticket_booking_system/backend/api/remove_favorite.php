<?php
/**
 * API: Remove Favorite Route
 * Endpoint untuk menghapus rute favorit
 */

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Require login
if (!isLoggedIn()) {
    jsonResponse(false, 'Anda harus login terlebih dahulu', null, 401);
}

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

$favorite_id = $data['favorite_id'] ?? null;

if (empty($favorite_id)) {
    jsonResponse(false, 'ID favorit tidak diberikan', null, 400);
}

$user_id = $_SESSION['user_id'];

// Verify favorite belongs to user before deleting
$verify = $conn->prepare("SELECT id FROM favorite_routes WHERE id = ? AND user_id = ? LIMIT 1");
$verify->bind_param('ii', $favorite_id, $user_id);
$verify->execute();
$verify_result = $verify->get_result();

if ($verify_result->num_rows === 0) {
    jsonResponse(false, 'Favorit tidak ditemukan', null, 404);
}

// Delete favorite
$delete = $conn->prepare("DELETE FROM favorite_routes WHERE id = ? AND user_id = ?");
$delete->bind_param('ii', $favorite_id, $user_id);

if ($delete->execute()) {
    jsonResponse(true, 'Favorit berhasil dihapus', ['favorite_id' => $favorite_id]);
} else {
    jsonResponse(false, 'Gagal menghapus favorit', null, 500);
}

?>
