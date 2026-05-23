<?php
/**
 * Setup Test User
 * Create a test user for development/debugging
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

echo "Setting up test user...\n";

$test_email = 'test@busku.local';
$test_password = 'password123';
$test_full_name = 'Test User';
$test_phone = '081234567890';

// Check if user already exists
$check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$check_stmt->bind_param('s', $test_email);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    echo "Test user already exists with email: $test_email\n";
    $check_stmt->close();
    exit(0);
}

// Insert test user
$hashed_password = hashPassword($test_password);
$role = 'user';
$status = 'active';

$insert_stmt = $conn->prepare(
    "INSERT INTO users (email, password, full_name, phone, role, status) 
     VALUES (?, ?, ?, ?, ?, ?)"
);
$insert_stmt->bind_param('ssssss', $test_email, $hashed_password, $test_full_name, $test_phone, $role, $status);

if ($insert_stmt->execute()) {
    $user_id = $insert_stmt->insert_id;
    echo "✅ Test user created successfully!\n";
    echo "   Email: $test_email\n";
    echo "   Password: $test_password\n";
    echo "   Full Name: $test_full_name\n";
    echo "   User ID: $user_id\n\n";
} else {
    echo "❌ Failed to create test user: " . $insert_stmt->error . "\n";
}

$insert_stmt->close();
$conn->close();
?>
