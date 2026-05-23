<?php
/**
 * API: Claim Discount
 * User dapat claim diskon/voucher yang tersedia
 */

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Check if user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    jsonResponse(false, 'User harus login untuk claim diskon', null, 401);
}

$promo_code = getParam('promo_code');
// Accept promo_code from POST as well (frontend sends POST)
if (empty($promo_code)) {
    $promo_code = postParam('promo_code');
}

if (empty($promo_code)) {
    jsonResponse(false, 'Kode promo tidak boleh kosong', null, 400);
}

$promo = null;

// Try loading promo data from a dedicated promos table if available.
$promoTableExists = $conn->query("SHOW TABLES LIKE 'promos'")->num_rows > 0;
$availablePromos = [
    'LIBURSERU' => ['name' => 'Liburan Seru', 'discount' => 0.50, 'type' => 'percentage', 'maxSavings' => 110000],
    'STARTERPK30' => ['name' => 'Starter Pack 30%', 'discount' => 0.30, 'type' => 'percentage', 'maxSavings' => 90000],
    'CASHBACK20' => ['name' => 'Cashback BusKu++', 'discount' => 0.20, 'type' => 'cashback', 'maxSavings' => 44000],
    'NEWUSER25' => ['name' => 'Perjalanan Pertama', 'discount' => 25000, 'type' => 'fixed', 'maxSavings' => 25000],
    'REFERRAL50K' => ['name' => 'Referral Spesial', 'discount' => 50000, 'type' => 'fixed', 'maxSavings' => 50000],
    'SPESIAL2026' => ['name' => 'Promo Spesial', 'discount' => 30000, 'type' => 'fixed', 'maxSavings' => 30000]
];

if ($promoTableExists) {
    $promoQuery = $conn->prepare("SELECT promo_code, name, discount_type, discount_value, max_savings, status FROM promos WHERE promo_code = ? LIMIT 1");
    $promoQuery->bind_param('s', $promo_code);
    $promoQuery->execute();
    $promoResult = $promoQuery->get_result();
    if ($promoResult && $promoResult->num_rows > 0) {
        $promo = $promoResult->fetch_assoc();
        if (isset($promo['status']) && $promo['status'] !== 'active') {
            jsonResponse(false, 'Kode promo tidak aktif', null, 404);
        }
    }
}

// If promo wasn't found in DB, try fallback list
if (!$promo) {
    if (!isset($availablePromos[$promo_code])) {
        jsonResponse(false, 'Kode promo tidak valid', null, 404);
    }
    $promo = $availablePromos[$promo_code];
}

// Normalize promo fields for consistent processing
$norm = [];
$norm['promo_code'] = $promo_code;
$norm['name'] = $promo['name'] ?? ($promo['promo_code'] ?? '');
// discount_type may be stored as 'discount_type' or 'type'
$norm['discount_type'] = $promo['discount_type'] ?? $promo['type'] ?? 'fixed';
$norm['max_savings'] = isset($promo['max_savings']) ? (int)$promo['max_savings'] : (isset($promo['maxSavings']) ? (int)$promo['maxSavings'] : 0);
$raw_discount_value = $promo['discount_value'] ?? ($promo['discount'] ?? null);

// Normalize discount_value to a human-friendly string for storage: '50%' or '25000'
if ($norm['discount_type'] === 'percentage') {
    if (is_numeric($raw_discount_value)) {
        // value could be 0.5 (fraction) or 50 (percent)
        $val = floatval($raw_discount_value);
        if ($val > 0 && $val <= 1) $val = $val * 100;
        $norm['discount_value'] = rtrim(rtrim(number_format($val, 2, '.', ''), '0'), '.') . '%';
    } else {
        $norm['discount_value'] = is_string($raw_discount_value) ? $raw_discount_value : '';
    }
} else {
    // fixed or cashback: store as numeric string preserving decimals for cashback rates
    if (is_numeric($raw_discount_value)) {
        $val = floatval($raw_discount_value);
        if ($norm['discount_type'] === 'cashback' && $val > 0 && $val <= 1) {
            $val = $val * 100;
        }
        $norm['discount_value'] = (string)$val;
    } else {
        $norm['discount_value'] = is_string($raw_discount_value) ? $raw_discount_value : '';
    }
}

// Check if user already claimed this promo and it's still active
$checkQuery = "
    SELECT id FROM user_discounts 
    WHERE user_id = ? AND promo_code = ? AND status = 'active'
    LIMIT 1
";
$checkStmt = $conn->prepare($checkQuery);
$checkStmt->bind_param('is', $user_id, $promo_code);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows > 0) {
    jsonResponse(false, 'Anda sudah claim diskon ini. Gunakan diskon yang sudah di-claim terlebih dahulu.', null, 409);
}

// Determine numeric max savings to return to client
$return_max_savings = $norm['max_savings'];

// Store discount for user (use string for discount_value column)
$insertQuery = "
    INSERT INTO user_discounts (user_id, promo_code, discount_type, discount_value, max_savings, claimed_at, status)
    VALUES (?, ?, ?, ?, ?, NOW(), 'active')
";
$insertStmt = $conn->prepare($insertQuery);
// types: i user_id, s promo_code, s discount_type, s discount_value, i max_savings
$insertStmt->bind_param('isssi', $user_id, $promo_code, $norm['discount_type'], $norm['discount_value'], $norm['max_savings']);

if ($insertStmt->execute()) {
    // Log successful claim
    $logLine = sprintf("%s - CLAIM_SUCCESS user_id=%s promo=%s max_savings=%s\n", date('c'), $user_id, $promo_code, $norm['max_savings']);
    @file_put_contents(__DIR__ . '/../logs/claim_discount.log', $logLine, FILE_APPEND | LOCK_EX);
    jsonResponse(true, 'Diskon berhasil di-claim!', [
        'promo_code' => $promo_code,
        'name' => $norm['name'],
        'discount_value' => $norm['discount_value'],
        'max_savings' => $return_max_savings,
        'type' => $norm['discount_type']
    ]);
} else {
    // Log failure
    $logLine = sprintf("%s - CLAIM_FAIL user_id=%s promo=%s error=%s\n", date('c'), $user_id, $promo_code, $conn->error);
    @file_put_contents(__DIR__ . '/../logs/claim_discount.log', $logLine, FILE_APPEND | LOCK_EX);
    jsonResponse(false, 'Gagal menyimpan diskon: ' . $conn->error, null, 500);
}

?>
