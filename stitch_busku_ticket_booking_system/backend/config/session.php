<?php
/**
 * Session Middleware
 * Check dan validate session user
 */

session_start();

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';

// Check if session is valid
function validateSession() {
    global $conn;
    
    if (!isLoggedIn()) {
        return false;
    }
    
    // Check if session token exists in cookie
    if (!isset($_COOKIE['session_token'])) {
        session_destroy();
        return false;
    }
    
    // Verify session token in database
    $token = $_COOKIE['session_token'];
    $stmt = $conn->prepare("
        SELECT id, expires_at FROM sessions 
        WHERE user_id = ? AND session_token = ? AND expires_at > NOW() 
        LIMIT 1
    ");
    
    $user_id = $_SESSION['user_id'];
    $stmt->bind_param('is', $user_id, $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        session_destroy();
        return false;
    }
    
    // Update last activity
    $update_stmt = $conn->prepare("
        UPDATE sessions SET updated_at = NOW() 
        WHERE user_id = ? AND session_token = ?
    ");
    $update_stmt->bind_param('is', $user_id, $token);
    $update_stmt->execute();
    
    return true;
}

// Verify session validity on every request
if (isLoggedIn() && !validateSession()) {
    $_SESSION = [];
    header('Location: ' . APP_URL . '/backend/auth/login.php?session_expired=1');
    exit();
}

?>
