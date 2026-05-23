<?php
/**
 * API: Auth Login
 * Handle login requests from landing page form.
 */
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

if (isLoggedIn()) {
    jsonResponse(true, 'Sudah login', ['redirect' => APP_URL . '/beranda_busku/code.html']);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Metode tidak diizinkan', null, 405);
}

$email = postParam('email');
$password = postParam('password');

if (empty($email) || empty($password)) {
    jsonResponse(false, 'Email dan password tidak boleh kosong');
}

if (!validateEmail($email)) {
    jsonResponse(false, 'Format email tidak valid');
}

$stmt = $conn->prepare("SELECT id, email, password, full_name, role, status FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    jsonResponse(false, 'Email atau password salah');
}

$user = $result->fetch_assoc();
if ($user['status'] !== 'active') {
    jsonResponse(false, 'Akun Anda tidak aktif. Hubungi administrator.');
}

if (!verifyPassword($password, $user['password'])) {
    jsonResponse(false, 'Email atau password salah');
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['email'] = $user['email'];
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['role'] = $user['role'];

$session_token = generateToken();
$ip_address = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$expires_at = date('Y-m-d H:i:s', time() + SESSION_TIMEOUT);

$insert_stmt = $conn->prepare("INSERT INTO sessions (user_id, session_token, ip_address, user_agent, expires_at) VALUES (?, ?, ?, ?, ?)");
$insert_stmt->bind_param('issss', $user['id'], $session_token, $ip_address, $user_agent, $expires_at);
$insert_stmt->execute();

setcookie('session_token', $session_token, time() + SESSION_TIMEOUT, '/', '', COOKIE_SECURE, COOKIE_HTTPONLY);

jsonResponse(true, 'Login berhasil', ['redirect' => APP_URL . '/beranda_busku/code.html']);
