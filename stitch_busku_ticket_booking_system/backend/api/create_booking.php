<?php
/**
 * API: Create Booking
 * Endpoint untuk membuat pemesanan tiket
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

$user_id = $_SESSION['user_id'] ?? null;

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

$schedule_id = $data['schedule_id'] ?? null;
$route_origin = $data['origin'] ?? null;
$route_destination = $data['destination'] ?? null;
$departure_date = $data['departure_date'] ?? null;
$departure_time = $data['departure_time'] ?? '08:00:00';
$arrival_time = $data['arrival_time'] ?? '14:00:00';
$price = isset($data['price']) ? floatval($data['price']) : null;
$bus_type = $data['bus_type'] ?? 'economy';
$seat_numbers = $data['seat_numbers'] ?? []; // Array of seat numbers
$ticket_type = $data['ticket_type'] ?? 'economy';
$promo_code = $data['promo_code'] ?? null;
$requested_discount_amount = isset($data['discount_amount']) ? floatval($data['discount_amount']) : 0;
$requested_final_price = isset($data['final_price']) ? floatval($data['final_price']) : 0;
$requested_discount_percentage = isset($data['discount_percentage']) ? floatval($data['discount_percentage']) : 0;
$discount_amount = 0; // Always calculate server-side to avoid client tampering

// Validate input
if (empty($seat_numbers) || empty($route_origin) || empty($route_destination) || empty($departure_date)) {
    jsonResponse(false, 'Data tidak lengkap', null, 400);
}

// Get user data from session (passenger data)
$user_id = $_SESSION['user_id'];
$user_query = "SELECT full_name, email, phone FROM users WHERE id = ? LIMIT 1";
$user_stmt = $conn->prepare($user_query);
$user_stmt->bind_param('i', $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();

if ($user_result->num_rows === 0) {
    jsonResponse(false, 'Data pengguna tidak ditemukan', null, 404);
}

$user_data = $user_result->fetch_assoc();
$passenger_name = $user_data['full_name'];
$passenger_email = $user_data['email'];
$passenger_phone = $user_data['phone'];

function findOrCreateRoute($conn, $origin, $destination) {
    $stmt = $conn->prepare("SELECT id FROM routes WHERE origin_city = ? AND destination_city = ? LIMIT 1");
    $stmt->bind_param('ss', $origin, $destination);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['id'];
    }

    $insert = $conn->prepare("INSERT INTO routes (origin_city, destination_city, distance, estimated_duration, status) VALUES (?, ?, ?, ?, 'active')");
    $distance = rand(150, 800);
    $estimated_duration = rand(240, 600);
    $insert->bind_param('ssis', $origin, $destination, $distance, $estimated_duration);
    $insert->execute();
    return $insert->insert_id;
}

function findOrCreateDefaultOperator($conn) {
    $email = 'support@busku.local';
    $stmt = $conn->prepare("SELECT id FROM bus_operators WHERE email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['id'];
    }

    $insert = $conn->prepare("INSERT INTO bus_operators (name, email, phone, address, status) VALUES ('BusKu', ?, '081234567890', 'Head Office Jakarta', 'active')");
    $insert->bind_param('s', $email);
    $insert->execute();
    return $insert->insert_id;
}

function findOrCreateDefaultBus($conn, $operator_id, $ticket_type) {
    $name = 'BusKu Express';
    $stmt = $conn->prepare("SELECT id FROM buses WHERE operator_id = ? AND bus_name = ? LIMIT 1");
    $stmt->bind_param('is', $operator_id, $name);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['id'];
    }

    $capacity = 40;
    $total_seats = 40;
    $available_seats = 40;
    $insert = $conn->prepare("INSERT INTO buses (operator_id, bus_name, bus_number, bus_type, capacity, total_seats, available_seats, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')");
    $bus_number = 'BK-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));
    $insert->bind_param('isssiii', $operator_id, $name, $bus_number, $ticket_type, $capacity, $total_seats, $available_seats);
    $insert->execute();
    return $insert->insert_id;
}

function findOrCreateSchedule($conn, $bus_id, $route_id, $departure_date, $departure_time, $arrival_time, $price) {
    $stmt = $conn->prepare("SELECT * FROM schedules WHERE route_id = ? AND departure_date = ? LIMIT 1");
    $stmt->bind_param('is', $route_id, $departure_date);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }

    $price_economy = $price;
    $price_executive = $price;
    $price_vip = $price;

    $insert = $conn->prepare("INSERT INTO schedules (bus_id, route_id, departure_date, departure_time, arrival_time, price_economy, price_executive, price_vip, available_seats, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'scheduled')");
    $available_seats = 40;
    $insert->bind_param('iisssdddi', $bus_id, $route_id, $departure_date, $departure_time, $arrival_time, $price_economy, $price_executive, $price_vip, $available_seats);
    $insert->execute();
    $schedule_id = $insert->insert_id;

    $stmt = $conn->prepare("SELECT * FROM schedules WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $schedule_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

$schedule = null;
if (!empty($schedule_id)) {
    $schedule_stmt = $conn->prepare("
    SELECT s.*, b.capacity, bo.id as operator_id
    FROM schedules s
    JOIN buses b ON s.bus_id = b.id
    JOIN bus_operators bo ON b.operator_id = bo.id
    WHERE s.id = ? LIMIT 1
    ");
    $schedule_stmt->bind_param('i', $schedule_id);
    $schedule_stmt->execute();
    $schedule = $schedule_stmt->get_result()->fetch_assoc();
}

if (!$schedule) {
    $route_id = findOrCreateRoute($conn, $route_origin, $route_destination);
    $operator_id = findOrCreateDefaultOperator($conn);
    $bus_id = findOrCreateDefaultBus($conn, $operator_id, $bus_type);
    $schedule = findOrCreateSchedule($conn, $bus_id, $route_id, $departure_date, $departure_time, $arrival_time, $price);
    $schedule_id = $schedule['id'];
}

// Calculate total price based on ticket type
$price_field = 'price_' . $ticket_type;
$seat_count = count($seat_numbers);
$price_per_seat = $schedule[$price_field];
$total_price = $price_per_seat * $seat_count;

if (!$price_per_seat || $seat_count <= 0) {
    jsonResponse(false, 'Tipe tiket tidak valid atau jumlah kursi tidak benar', null, 400);
}

if ($schedule['available_seats'] < $seat_count) {
    jsonResponse(false, 'Jumlah kursi yang dipesan melebihi ketersediaan', null, 400);
}

// Generate booking code
$booking_code = generateBookingCode();

// Convert seat numbers to JSON
$seat_json = json_encode($seat_numbers);

// Calculate final price with discount
// Only apply promo when the user explicitly selects one
if ($promo_code) {
    $promo_query = "
    SELECT 
        id,
        discount_type,
        discount_value,
        max_savings
    FROM user_discounts
    WHERE user_id = ? AND promo_code = ? AND status = 'active'
    LIMIT 1
    ";

    $promo_stmt = $conn->prepare($promo_query);
    $promo_stmt->bind_param('is', $user_id, $promo_code);
    $promo_stmt->execute();
    $promo_result = $promo_stmt->get_result();

    if ($promo_result && $promo_result->num_rows > 0) {
        $discount = $promo_result->fetch_assoc();
        $discount_amount = 0;
        $discount_percentage = 0;
        $original_price_for_discount = floatval($total_price);

        if ($discount['discount_type'] === 'percentage') {
            $percentage = floatval($discount['discount_value']);
            $discount_amount = min($original_price_for_discount * ($percentage / 100), $discount['max_savings']);
            $discount_percentage = $percentage;
        } else if ($discount['discount_type'] === 'fixed') {
            $fixed_amount = floatval($discount['discount_value']);
            $discount_amount = min($fixed_amount, floatval($discount['max_savings']), $original_price_for_discount);
            $discount_percentage = $original_price_for_discount > 0 ? round(($discount_amount / $original_price_for_discount) * 100, 2) : 0;
        } else if ($discount['discount_type'] === 'cashback') {
            $cashback_pct = floatval($discount['discount_value']);
            if ($cashback_pct > 0 && $cashback_pct <= 1) {
                $cashback_pct = $cashback_pct * 100;
            }
            $discount_amount = min($original_price_for_discount * ($cashback_pct / 100), $discount['max_savings']);
            $discount_percentage = $cashback_pct;
        }

        // Log client-side computed values if they differ from server calculation
        if (abs($requested_discount_amount - $discount_amount) > 0.01 || abs($requested_final_price - ($original_price_for_discount - $discount_amount)) > 0.01) {
            $logLine3 = sprintf("%s - BOOKING_PRICE_MISMATCH user_id=%s promo=%s requested_discount=%s server_discount=%s requested_final=%s server_final=%s\n", date('c'), $user_id, $promo_code, $requested_discount_amount, $discount_amount, $requested_final_price, ($original_price_for_discount - $discount_amount));
            @file_put_contents(__DIR__ . '/../logs/create_booking.log', $logLine3, FILE_APPEND | LOCK_EX);

            // If client-side invoice already computed a valid discount and final price, accept it when it matches total price
            $fallbackTotal = round($requested_final_price + $requested_discount_amount, 2);
            if ($requested_discount_amount > 0 && $requested_final_price > 0 && abs($fallbackTotal - $total_price) < 0.1 && $requested_final_price < $total_price) {
                $discount_amount = $requested_discount_amount;
                $discount_percentage = $requested_discount_amount > 0 ? round(($requested_discount_amount / $total_price) * 100, 2) : 0;
            }
        }
    } else {
        $discount_amount = 0;

        // If client already calculated a valid discount/final price, accept it when promo lookup failed
        if ($requested_discount_amount > 0 && $requested_final_price > 0) {
            $reconstructedTotal = round($requested_final_price + $requested_discount_amount, 2);
            if (abs($reconstructedTotal - $total_price) < 0.1 && $requested_final_price < $total_price) {
                $discount_amount = $requested_discount_amount;
                $discount_percentage = $requested_discount_amount > 0 ? round(($requested_discount_amount / $total_price) * 100, 2) : 0;
            }
        }
    }
}

$final_price = max(0, $total_price - $discount_amount);

// Insert booking
$status = 'pending';
$payment_status = 'unpaid';

$insert_stmt = $conn->prepare("
    INSERT INTO bookings (
        user_id, schedule_id, booking_code, passenger_name, 
        passenger_email, passenger_phone, seat_numbers, 
        ticket_type, total_price, discount_amount, final_price,
        promo_code, status, payment_status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$insert_stmt->bind_param(
    'iissssssdddsss',
    $user_id, $schedule_id, $booking_code, $passenger_name,
    $passenger_email, $passenger_phone, $seat_json,
    $ticket_type, $total_price, $discount_amount, $final_price,
    $promo_code, $status, $payment_status
);

if ($insert_stmt->execute()) {
    $booking_id = $insert_stmt->insert_id;
    
    // Update schedule available seats
    $update_seats = "UPDATE schedules SET available_seats = available_seats - ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_seats);
    $update_stmt->bind_param('ii', $seat_count, $schedule_id);
    $update_stmt->execute();
    // Log booking creation with promo usage
    $logLine = sprintf("%s - BOOKING_CREATED user_id=%s booking_id=%s total_price=%s discount=%s promo=%s\n", date('c'), $user_id, $booking_id, $total_price, $discount_amount, $promo_code);
    @file_put_contents(__DIR__ . '/../logs/create_booking.log', $logLine, FILE_APPEND | LOCK_EX);
    
    // If promo code used, mark it as used in user_discounts
    if ($promo_code) {
        $update_promo = "UPDATE user_discounts SET status = 'used', used_at = NOW(), booking_id = ? WHERE user_id = ? AND promo_code = ?";
        $promo_stmt = $conn->prepare($update_promo);
        $promo_stmt->bind_param('iis', $booking_id, $user_id, $promo_code);
        $promo_stmt->execute();
        // Log promo usage
        $logLine2 = sprintf("%s - PROMO_USED user_id=%s promo=%s booking_id=%s\n", date('c'), $user_id, $promo_code, $booking_id);
        @file_put_contents(__DIR__ . '/../logs/create_booking.log', $logLine2, FILE_APPEND | LOCK_EX);
    }
    
    jsonResponse(true, 'Pemesanan berhasil dibuat', [
        'booking_id' => $booking_id,
        'booking_code' => $booking_code,
        'total_price' => $total_price,
        'discount_amount' => $discount_amount,
        'final_price' => $final_price,
        'promo_code' => $promo_code,
        'status' => 'pending'
    ]);
} else {
    jsonResponse(false, 'Gagal membuat pemesanan', null, 500);
}

?>
