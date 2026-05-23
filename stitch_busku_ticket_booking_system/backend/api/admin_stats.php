<?php
/**
 * API: Admin Dashboard Stats
 * Endpoint untuk mendapatkan metrik utama dashboard admin
 */

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

header('Content-Type: application/json');

// Get Total Sales (paid/confirmed bookings)
$sales_query = "SELECT COALESCE(SUM(final_price), 0) as total_sales FROM bookings WHERE payment_status = 'paid' OR status = 'confirmed'";
$sales_result = $conn->query($sales_query);
$total_sales = $sales_result->fetch_assoc()['total_sales'] ?? 0;

// Get Total Registered Users
$users_query = "SELECT COUNT(id) as total_users FROM users WHERE status = 'active'";
$users_result = $conn->query($users_query);
$total_users = $users_result->fetch_assoc()['total_users'] ?? 0;

// Get Total Tickets Sold
$tickets_query = "SELECT COALESCE(SUM(JSON_LENGTH(seat_numbers)), 0) as total_tickets FROM bookings WHERE status != 'cancelled'";
$tickets_result = $conn->query($tickets_query);
$total_tickets = $tickets_result->fetch_assoc()['total_tickets'] ?? 0;

// Get Pending Bookings count
$pending_query = "SELECT COUNT(id) as pending_bookings FROM bookings WHERE status = 'pending'";
$pending_result = $conn->query($pending_query);
$pending_bookings = $pending_result->fetch_assoc()['pending_bookings'] ?? 0;

// Get Recent Bookings with user info
$recent_query = "
    SELECT 
        b.id, b.booking_code, b.passenger_name, b.passenger_email, b.passenger_phone,
        b.seat_numbers, b.ticket_type, b.total_price, b.discount_amount, b.final_price,
        b.promo_code, b.status, b.payment_status, b.created_at,
        s.departure_date, s.departure_time,
        r.origin_city, r.destination_city
    FROM bookings b
    LEFT JOIN schedules s ON b.schedule_id = s.id
    LEFT JOIN routes r ON s.route_id = r.id
    ORDER BY b.created_at DESC
    LIMIT 10
";
$recent_result = $conn->query($recent_query);
$recent_bookings = [];
if ($recent_result) {
    while ($row = $recent_result->fetch_assoc()) {
        $recent_bookings[] = $row;
    }
}

// Get current admin user
$admin_name = 'Admin';
$admin_email = '';
if (isLoggedIn()) {
    $admin = getCurrentUser($conn);
    if ($admin) {
        $admin_name = $admin['full_name'];
        $admin_email = $admin['email'];
    }
}

// Return data
jsonResponse(true, 'Stats retrieved', [
    'total_sales' => (float) $total_sales,
    'total_users' => (int) $total_users,
    'total_tickets' => (int) $total_tickets,
    'pending_bookings' => (int) $pending_bookings,
    'recent_bookings' => $recent_bookings,
    'admin' => [
        'name' => $admin_name,
        'email' => $admin_email
    ]
]);
?>
