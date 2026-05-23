<?php
/**
 * API: Auth Register
 * Handle registration requests from landing page form.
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

$full_name = postParam('full_name');
$email = postParam('email');
$phone = postParam('phone');
$password = postParam('password');
$password_confirm = postParam('password_confirm');
$role = postParam('role', 'user');

if (empty($full_name) || empty($email) || empty($password)) {
    jsonResponse(false, 'Semua field harus diisi');
}

if (!validateEmail($email)) {
    jsonResponse(false, 'Format email tidak valid');
}

if (strlen($password) < 8) {
    jsonResponse(false, 'Password minimal 8 karakter');
}

if ($password !== $password_confirm) {
    jsonResponse(false, 'Password dan konfirmasi tidak cocok');
}

if (!empty($phone) && !validatePhone($phone)) {
    jsonResponse(false, 'Format nomor telepon tidak valid');
}

$check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$check_stmt->bind_param('s', $email);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    jsonResponse(false, 'Email sudah terdaftar. Silakan login atau gunakan email lain.');
}

$hashed_password = hashPassword($password);
$insert_stmt = $conn->prepare("INSERT INTO users (email, password, full_name, phone, role, status) VALUES (?, ?, ?, ?, ?, 'active')");
$insert_stmt->bind_param('sssss', $email, $hashed_password, $full_name, $phone, $role);

if (!$insert_stmt->execute()) {
    jsonResponse(false, 'Terjadi kesalahan saat membuat akun. Silakan coba lagi.');
}

$user_id = $conn->insert_id;
$_SESSION['user_id'] = $user_id;
$_SESSION['email'] = $email;
$_SESSION['full_name'] = $full_name;
$_SESSION['role'] = $role;

$session_token = generateToken();
$ip_address = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$expires_at = date('Y-m-d H:i:s', time() + SESSION_TIMEOUT);

$session_stmt = $conn->prepare("INSERT INTO sessions (user_id, session_token, ip_address, user_agent, expires_at) VALUES (?, ?, ?, ?, ?)");
$session_stmt->bind_param('issss', $user_id, $session_token, $ip_address, $user_agent, $expires_at);
$session_stmt->execute();

setcookie('session_token', $session_token, time() + SESSION_TIMEOUT, '/', '', COOKIE_SECURE, COOKIE_HTTPONLY);

jsonResponse(true, 'Akun berhasil dibuat dan Anda telah login', ['redirect' => APP_URL . '/beranda_busku/code.html']);
