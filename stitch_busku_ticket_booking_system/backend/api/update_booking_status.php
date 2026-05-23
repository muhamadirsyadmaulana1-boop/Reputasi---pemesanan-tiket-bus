<?php
/**
 * API: Update Booking Status
 * Endpoint untuk memperbarui status booking user.
 */

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

if (!isLoggedIn()) {
    jsonResponse(false, 'Anda harus login terlebih dahulu', null, 401);
}

$input = json_decode(file_get_contents('php://input'), true);
$booking_id = isset($input['booking_id']) ? intval($input['booking_id']) : null;
$action = isset($input['action']) ? trim($input['action']) : null;

if (!$booking_id || !$action) {
    jsonResponse(false, 'Parameter tidak lengkap', null, 400);
}

if (!in_array($action, ['pay', 'cancel'])) {
    jsonResponse(false, 'Aksi tidak valid', null, 400);
}

$user_id = $_SESSION['user_id'];

$query = "SELECT id, schedule_id, payment_status, status, seat_numbers FROM bookings WHERE id = ? AND user_id = ? LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param('ii', $booking_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    jsonResponse(false, 'Booking tidak ditemukan', null, 404);
}

$booking = $result->fetch_assoc();

if ($action === 'pay') {
    if ($booking['payment_status'] === 'paid') {
        jsonResponse(false, 'Booking sudah dibayar', null, 400);
    }
    if ($booking['status'] === 'cancelled') {
        jsonResponse(false, 'Booking sudah dibatalkan', null, 400);
    }

    $transaction_id = 'PAY-' . uniqid();
    $update = "UPDATE bookings SET payment_status = 'paid', status = 'confirmed', payment_method = 'manual', transaction_id = ? WHERE id = ?";
    $updateStmt = $conn->prepare($update);
    $updateStmt->bind_param('si', $transaction_id, $booking_id);
    if (!$updateStmt->execute()) {
        jsonResponse(false, 'Gagal memperbarui status pembayaran', null, 500);
    }
    $updatedPaymentStatus = 'paid';
    $updatedStatus = 'confirmed';
} else {
    if ($booking['status'] === 'cancelled') {
        jsonResponse(false, 'Booking sudah dibatalkan', null, 400);
    }

    $newPaymentStatus = $booking['payment_status'] === 'paid' ? 'refunded' : $booking['payment_status'];
    $transaction_id = 'CANCEL-' . uniqid();
    $update = "UPDATE bookings SET status = 'cancelled', payment_status = ?, payment_method = 'manual', transaction_id = ? WHERE id = ?";
    $updateStmt = $conn->prepare($update);
    $updateStmt->bind_param('ssi', $newPaymentStatus, $transaction_id, $booking_id);
    if (!$updateStmt->execute()) {
        jsonResponse(false, 'Gagal membatalkan booking', null, 500);
    }

    $seatNumbers = json_decode($booking['seat_numbers'], true);
    $seatCount = is_array($seatNumbers) ? count($seatNumbers) : 0;
    if ($seatCount > 0) {
        $updateSchedule = "UPDATE schedules SET available_seats = available_seats + ? WHERE id = ?";
        $updateScheduleStmt = $conn->prepare($updateSchedule);
        $updateScheduleStmt->bind_param('ii', $seatCount, $booking['schedule_id']);
        $updateScheduleStmt->execute();
    }

    $updatedPaymentStatus = $newPaymentStatus;
    $updatedStatus = 'cancelled';
}

$select = "SELECT id, payment_status, status FROM bookings WHERE id = ? LIMIT 1";
$selectStmt = $conn->prepare($select);
$selectStmt->bind_param('i', $booking_id);
$selectStmt->execute();
$result = $selectStmt->get_result();
$updatedBooking = $result->fetch_assoc();

jsonResponse(true, 'Status booking berhasil diperbarui', $updatedBooking);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed', null, 405);
}

if (!isLoggedIn()) {
    jsonResponse(false, 'Anda harus login terlebih dahulu', null, 401);
}

$input = json_decode(file_get_contents('php://input'), true);
$booking_id = isset($input['booking_id']) ? intval($input['booking_id']) : null;
$action = isset($input['action']) ? trim($input['action']) : null;

if (!$booking_id || !$action) {
    jsonResponse(false, 'Parameter tidak lengkap', null, 400);
}

if (!in_array($action, ['pay', 'cancel'])) {
    jsonResponse(false, 'Aksi tidak valid', null, 400);
}

$user_id = $_SESSION['user_id'];

$query = "SELECT id, schedule_id, payment_status, status, seat_numbers FROM bookings WHERE id = ? AND user_id = ? LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param('ii', $booking_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    jsonResponse(false, 'Booking tidak ditemukan', null, 404);
}

$booking = $result->fetch_assoc();

if ($action === 'pay') {
    if ($booking['payment_status'] === 'paid') {
        jsonResponse(false, 'Booking sudah dibayar', null, 400);
    }
    if ($booking['status'] === 'cancelled') {
        jsonResponse(false, 'Booking sudah dibatalkan', null, 400);
    }

    $transaction_id = 'PAY-' . uniqid();
    $update = "UPDATE bookings SET payment_status = 'paid', status = 'confirmed', payment_method = 'manual', transaction_id = ? WHERE id = ?";
    $updateStmt = $conn->prepare($update);
    $updateStmt->bind_param('si', $transaction_id, $booking_id);
    if (!$updateStmt->execute()) {
        jsonResponse(false, 'Gagal memperbarui status pembayaran', null, 500);
    }
    $updatedPaymentStatus = 'paid';
    $updatedStatus = 'confirmed';
} else {
    if ($booking['status'] === 'cancelled') {
        jsonResponse(false, 'Booking sudah dibatalkan', null, 400);
    }

    $newPaymentStatus = $booking['payment_status'] === 'paid' ? 'refunded' : $booking['payment_status'];
    $transaction_id = 'CANCEL-' . uniqid();
    $update = "UPDATE bookings SET status = 'cancelled', payment_status = ?, payment_method = 'manual', transaction_id = ? WHERE id = ?";
    $updateStmt = $conn->prepare($update);
    $updateStmt->bind_param('ssi', $newPaymentStatus, $transaction_id, $booking_id);
    if (!$updateStmt->execute()) {
        jsonResponse(false, 'Gagal membatalkan booking', null, 500);
    }

    $seatNumbers = json_decode($booking['seat_numbers'], true);
    $seatCount = is_array($seatNumbers) ? count($seatNumbers) : 0;
    if ($seatCount > 0) {
        $updateSchedule = "UPDATE schedules SET available_seats = available_seats + ? WHERE id = ?";
        $updateScheduleStmt = $conn->prepare($updateSchedule);
        $updateScheduleStmt->bind_param('ii', $seatCount, $booking['schedule_id']);
        $updateScheduleStmt->execute();
    }

    $updatedPaymentStatus = $newPaymentStatus;
    $updatedStatus = 'cancelled';
}

$select = "SELECT id, payment_status, status FROM bookings WHERE id = ? LIMIT 1";
$selectStmt = $conn->prepare($select);
$selectStmt->bind_param('i', $booking_id);
$selectStmt->execute();
$result = $selectStmt->get_result();
$updatedBooking = $result->fetch_assoc();

jsonResponse(true, 'Status booking berhasil diperbarui', $updatedBooking);
