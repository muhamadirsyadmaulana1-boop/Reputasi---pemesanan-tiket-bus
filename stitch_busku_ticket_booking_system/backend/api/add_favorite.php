<?php
/**
 * API: Add Favorite Route
 * Endpoint untuk menambahkan rute favorit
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

$origin = $data['origin'] ?? null;
$destination = $data['destination'] ?? null;

if (empty($origin) || empty($destination)) {
    jsonResponse(false, 'Data tidak lengkap', null, 400);
}

$user_id = $_SESSION['user_id'];

// Find or create route
$route_check = $conn->prepare("SELECT id FROM routes WHERE origin_city = ? AND destination_city = ? LIMIT 1");
$route_check->bind_param('ss', $origin, $destination);
$route_check->execute();
$route_result = $route_check->get_result();

if ($route_result->num_rows > 0) {
    $route = $route_result->fetch_assoc();
    $route_id = $route['id'];
} else {
    // Create new route
    $distance = rand(150, 800);
    $duration = rand(240, 600);
    $insert_route = $conn->prepare("INSERT INTO routes (origin_city, destination_city, distance, estimated_duration, status) VALUES (?, ?, ?, ?, 'active')");
    $insert_route->bind_param('ssii', $origin, $destination, $distance, $duration);
    if (!$insert_route->execute()) {
        jsonResponse(false, 'Gagal membuat rute', null, 500);
    }
    $route_id = $insert_route->insert_id;
}

// Add to favorites (check if already exists)
$check_favorite = $conn->prepare("SELECT id FROM favorite_routes WHERE user_id = ? AND route_id = ? LIMIT 1");
$check_favorite->bind_param('ii', $user_id, $route_id);
$check_favorite->execute();
$fav_check = $check_favorite->get_result();

if ($fav_check->num_rows > 0) {
    jsonResponse(false, 'Rute ini sudah ditambahkan ke favorit', null, 400);
}

// Insert favorite
$insert_fav = $conn->prepare("INSERT INTO favorite_routes (user_id, route_id) VALUES (?, ?)");
$insert_fav->bind_param('ii', $user_id, $route_id);

if ($insert_fav->execute()) {
    jsonResponse(true, 'Rute berhasil ditambahkan ke favorit', [
        'route_id' => $route_id,
        'origin' => $origin,
        'destination' => $destination
    ]);
} else {
    jsonResponse(false, 'Gagal menambahkan favorit', null, 500);
}

?>
