<?php
/**
 * API: Get User Discounts
 * Retrieve all active discounts for the logged-in user
 */

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Check if user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    jsonResponse(false, 'User harus login', null, 401);
}

$query = "
    SELECT 
        id,
        promo_code,
        discount_type,
        discount_value,
        max_savings,
        status,
        claimed_at
    FROM user_discounts
    WHERE user_id = ? AND status = 'active'
    ORDER BY claimed_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

$discounts = [];
while ($row = $result->fetch_assoc()) {
    $discounts[] = $row;
}

jsonResponse(true, 'User discounts retrieved', [
    'count' => count($discounts),
    'discounts' => $discounts
]);

?>
