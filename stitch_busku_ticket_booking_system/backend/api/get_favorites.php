<?php
/**
 * API: Get User Favorite Routes
 * Endpoint untuk mengambil rute favorit pengguna
 */

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Require login
if (!isLoggedIn()) {
    jsonResponse(false, 'Anda harus login terlebih dahulu', null, 401);
}

$user_id = $_SESSION['user_id'];

// Get favorite routes
$query = "
    SELECT 
        fr.id as favorite_id,
        r.id as route_id,
        r.origin_city as origin,
        r.destination_city as destination,
        r.distance,
        r.estimated_duration,
        fr.created_at
    FROM favorite_routes fr
    JOIN routes r ON fr.route_id = r.id
    WHERE fr.user_id = ?
    ORDER BY fr.created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

$favorites = [];
while ($row = $result->fetch_assoc()) {
    $favorites[] = $row;
}

jsonResponse(true, 'Daftar favorit berhasil diambil', $favorites);

?>
