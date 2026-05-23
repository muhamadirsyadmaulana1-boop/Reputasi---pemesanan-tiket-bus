<?php
/**
 * API: Apply Discount to Booking
 * Calculate final price with user's discount
 */

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$user_id = $_SESSION['user_id'] ?? null;
$promo_code = getParam('promo_code');
$original_price = getParam('original_price');

if (!$promo_code || !$original_price) {
    jsonResponse(false, 'Parameter tidak lengkap', null, 400);
}

// If no user, just return original price
if (!$user_id) {
    jsonResponse(true, 'Tanpa diskon', [
        'original_price' => floatval($original_price),
        'discount_amount' => 0,
        'final_price' => floatval($original_price),
        'discount_percentage' => 0
    ]);
}

// Get user's discount
$query = "
    SELECT 
        id,
        discount_type,
        discount_value,
        max_savings
    FROM user_discounts
    WHERE user_id = ? AND promo_code = ? AND status = 'active'
    LIMIT 1
";

$stmt = $conn->prepare($query);
$stmt->bind_param('is', $user_id, $promo_code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Discount tidak ditemukan, return original price
    jsonResponse(true, 'Diskon tidak ditemukan atau sudah kadaluarsa', [
        'original_price' => floatval($original_price),
        'discount_amount' => 0,
        'final_price' => floatval($original_price),
        'discount_percentage' => 0
    ]);
}

$discount = $result->fetch_assoc();
$original_price = floatval($original_price);
$discount_amount = 0;

$discount_percentage = 0;

if ($discount['discount_type'] === 'percentage') {
    $percentage = floatval($discount['discount_value']);
    $discount_amount = min($original_price * ($percentage / 100), $discount['max_savings']);
    $discount_percentage = $percentage;
} else if ($discount['discount_type'] === 'fixed') {
    $fixed_amount = floatval($discount['discount_value']);
    $discount_amount = min($fixed_amount, floatval($discount['max_savings']), $original_price);
    $discount_percentage = $original_price > 0 ? round(($discount_amount / $original_price) * 100, 2) : 0;
} else if ($discount['discount_type'] === 'cashback') {
    $cashback_pct = floatval($discount['discount_value']);
    if ($cashback_pct > 0 && $cashback_pct <= 1) {
        $cashback_pct = $cashback_pct * 100;
    }
    $discount_amount = min($original_price * ($cashback_pct / 100), $discount['max_savings']);
    $discount_percentage = $cashback_pct;
}

$final_price = max(0, $original_price - $discount_amount);

jsonResponse(true, 'Diskon berhasil diterapkan', [
    'promo_code' => $promo_code,
    'original_price' => $original_price,
    'discount_amount' => $discount_amount,
    'discount_percentage' => $discount_percentage,
    'final_price' => $final_price,
    'savings' => $discount_amount
]);

?>
