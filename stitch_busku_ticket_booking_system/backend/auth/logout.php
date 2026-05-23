<?php
/**
 * Logout Page
 * Handle user logout
 */

// Start session
session_start();

// Include configuration
require_once __DIR__ . '/../config/database.php';

// Delete session from database
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $conn->query("DELETE FROM sessions WHERE user_id = $user_id");
}

// Destroy session
session_destroy();

// Clear session cookie
if (isset($_COOKIE['session_token'])) {
    setcookie('session_token', '', time() - 3600, '/');
}

// Redirect to login page by default
$defaultRedirect = APP_URL . '/landing_login_busku/code.html';
header('Location: ' . (isset($_GET['redirect']) ? htmlspecialchars($_GET['redirect']) : $defaultRedirect));
exit();

?>
