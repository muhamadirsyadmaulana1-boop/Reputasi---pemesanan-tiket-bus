<?php
/**
 * Login Page
 * Handle user login
 */

// Start session
session_start();

// Include configuration
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(APP_URL . '/beranda_busku/code.html');
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = postParam('email');
    $password = postParam('password');
    
    // Validate input
    if (empty($email) || empty($password)) {
        $error = 'Email dan password tidak boleh kosong';
    } elseif (!validateEmail($email)) {
        $error = 'Format email tidak valid';
    } else {
        // Check user in database
        $stmt = $conn->prepare("SELECT id, email, password, full_name, role, status FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Check if user is active
            if ($user['status'] !== 'active') {
                $error = 'Akun Anda tidak aktif. Hubungi administrator.';
            } elseif (verifyPassword($password, $user['password'])) {
                // Password correct - create session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                
                // Generate session token
                $session_token = generateToken();
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                $expires_at = date('Y-m-d H:i:s', time() + SESSION_TIMEOUT);
                
                // Save session to database
                $insert_stmt = $conn->prepare("
                    INSERT INTO sessions (user_id, session_token, ip_address, user_agent, expires_at) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $insert_stmt->bind_param('issss', $user['id'], $session_token, $ip_address, $user_agent, $expires_at);
                $insert_stmt->execute();
                
                // Set session cookie
                setcookie('session_token', $session_token, time() + SESSION_TIMEOUT, '/', '', COOKIE_SECURE, COOKIE_HTTPONLY);
                
                // Redirect based on role
                if ($user['role'] === 'admin') {
                    redirect(APP_URL . '/admin_panel_busku/code.html');
                } elseif ($user['role'] === 'driver') {
                    redirect(APP_URL . '/backend/driver/dashboard.php');
                } else {
                    // Redirect to previous page or home
                    $redirect_url = isset($_SESSION['redirect_after_login']) ? $_SESSION['redirect_after_login'] : APP_URL . '/beranda_busku/code.html';
                    unset($_SESSION['redirect_after_login']);
                    redirect($redirect_url);
                }
            } else {
                $error = 'Email atau password salah';
            }
        } else {
            $error = 'Email atau password salah';
        }
        
        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login - BusKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-primary/10 to-secondary/10 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-primary mb-2">BusKu</h1>
            <p class="text-on-surface-variant">Masuk ke akun Anda</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <!-- Error Message -->
            <?php if ($error): ?>
                <div class="mb-6 p-4 bg-error/10 border border-error rounded-lg">
                    <p class="text-error font-body-sm"><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php endif; ?>

            <!-- Success Message -->
            <?php if ($success): ?>
                <div class="mb-6 p-4 bg-green-100 border border-green-500 rounded-lg">
                    <p class="text-green-700 font-body-sm"><?php echo htmlspecialchars($success); ?></p>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" class="space-y-6">
                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-on-surface mb-2">Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">mail</span>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="Masukkan email Anda"
                            class="w-full pl-10 pr-4 py-3 border border-outline-variant rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30"
                            required
                        />
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-on-surface mb-2">Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">lock</span>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Masukkan password Anda"
                            class="w-full pl-10 pr-4 py-3 border border-outline-variant rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30"
                            required
                        />
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex justify-between items-center">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-primary rounded"/>
                        <span class="text-sm text-on-surface-variant">Ingat saya</span>
                    </label>
                    <a href="forgot_password.php" class="text-sm text-primary hover:text-primary/80 font-medium">Lupa password?</a>
                </div>

                <!-- Login Button -->
                <button 
                    type="submit" 
                    class="w-full bg-primary text-on-primary py-3 rounded-lg font-semibold hover:bg-primary/90 transition-all duration-200 active:scale-95"
                >
                    Masuk
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center gap-4">
                <div class="flex-1 h-px bg-outline-variant"></div>
                <span class="text-sm text-on-surface-variant">atau</span>
                <div class="flex-1 h-px bg-outline-variant"></div>
            </div>

            <!-- Guest Login Option -->
            <a 
                href="<?php echo APP_URL; ?>/beranda_busku/code.html"
                class="block w-full text-center border border-primary text-primary py-3 rounded-lg font-semibold hover:bg-primary/5 transition-all duration-200"
            >
                Lanjutkan Sebagai Tamu
            </a>

            <!-- Register Link -->
            <p class="text-center mt-6 text-on-surface-variant text-sm">
                Belum punya akun? 
                <a href="register.php" class="text-primary hover:text-primary/80 font-semibold">Daftar sekarang</a>
            </p>
        </div>

        <!-- Footer Info -->
        <div class="text-center mt-8 text-sm text-on-surface-variant">
            <p>Dengan masuk, Anda setuju dengan <a href="#" class="text-primary hover:underline">Syarat & Ketentuan</a> kami</p>
        </div>
    </div>

    <!-- Tailwind Config -->
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#003d9b',
                        'secondary': '#994700',
                        'on-primary': '#ffffff',
                        'on-surface': '#191c1e',
                        'on-surface-variant': '#434654',
                        'outline': '#737685',
                        'outline-variant': '#c3c6d6',
                        'error': '#ba1a1a',
                    },
                }
            }
        }
    </script>
</body>
</html>
