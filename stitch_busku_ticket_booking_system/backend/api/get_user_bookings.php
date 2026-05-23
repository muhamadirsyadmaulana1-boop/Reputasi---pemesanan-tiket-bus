<?php
/**
 * API: Get User Bookings
 * Endpoint untuk mendapatkan pemesanan user
 */

// Start session
session_start();

// Include configuration
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Set header JSON
header('Content-Type: application/json');

// Require login
if (!isLoggedIn()) {
    jsonResponse(false, 'Anda harus login terlebih dahulu', null, 401);
}

$user_id = $_SESSION['user_id'];

// Get bookings
$query = "
    SELECT 
        b.id,
        b.booking_code,
        b.passenger_name,
        b.passenger_email,
        b.seat_numbers,
        b.ticket_type,
        b.total_price,
        b.discount_amount,
        b.final_price,
        b.promo_code,
        b.status,
        b.payment_status,
        b.created_at,
        r.origin_city,
        r.destination_city,
        s.departure_date,
        s.departure_time,
        s.arrival_time,
        bus.bus_name,
        bo.name as operator_name
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN buses bus ON s.bus_id = bus.id
    JOIN bus_operators bo ON bus.operator_id = bo.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
    // Convert seat numbers from JSON
    $row['seat_numbers'] = json_decode($row['seat_numbers'], true);
    $bookings[] = $row;
}

jsonResponse(true, 'Bookings retrieved successfully', $bookings);

?>
