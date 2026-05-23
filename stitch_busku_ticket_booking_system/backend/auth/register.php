<?php
/**
 * Register Page
 * Handle user registration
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

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = postParam('email');
    $password = postParam('password');
    $password_confirm = postParam('password_confirm');
    $full_name = postParam('full_name');
    $phone = postParam('phone');
    $role = postParam('role', 'user');
    
    // Validate input
    if (empty($email) || empty($password) || empty($full_name)) {
        $error = 'Semua field harus diisi';
    } elseif (!validateEmail($email)) {
        $error = 'Format email tidak valid';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter';
    } elseif ($password !== $password_confirm) {
        $error = 'Password dan konfirmasi password tidak cocok';
    } elseif (!empty($phone) && !validatePhone($phone)) {
        $error = 'Format nomor telepon tidak valid';
    } else {
        // Check if email already exists
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $check_stmt->bind_param('s', $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = 'Email sudah terdaftar. Silakan login atau gunakan email lain.';
        } else {
            // Hash password
            $hashed_password = hashPassword($password);
            
            // Insert user to database
            $insert_stmt = $conn->prepare("
                INSERT INTO users (email, password, full_name, phone, role, status) 
                VALUES (?, ?, ?, ?, ?, 'active')
            ");
            $insert_stmt->bind_param('sssss', $email, $hashed_password, $full_name, $phone, $role);
            
            if ($insert_stmt->execute()) {
                $success = 'Akun berhasil dibuat! Silakan login dengan email dan password Anda.';
                
                // Redirect to login after 2 seconds
                echo '<meta http-equiv="refresh" content="2;url=login.php">';
            } else {
                $error = 'Terjadi kesalahan saat membuat akun. Silakan coba lagi.';
            }
            
            $insert_stmt->close();
        }
        
        $check_stmt->close();
    }
}

?>
<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Daftar - BusKu</title>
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
            <p class="text-on-surface-variant">Buat akun baru</p>
        </div>

        <!-- Register Card -->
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

            <!-- Register Form -->
            <form method="POST" class="space-y-4">
                <!-- Full Name Field -->
                <div>
                    <label for="full_name" class="block text-sm font-medium text-on-surface mb-2">Nama Lengkap</label>
                    <input 
                        type="text" 
                        id="full_name" 
                        name="full_name" 
                        placeholder="Masukkan nama lengkap"
                        class="w-full px-4 py-2 border border-outline-variant rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30"
                        required
                    />
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-on-surface mb-2">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Masukkan email"
                        class="w-full px-4 py-2 border border-outline-variant rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30"
                        required
                    />
                </div>

                <!-- Phone Field -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-on-surface mb-2">Nomor Telepon (Opsional)</label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        placeholder="Contoh: 0812345678"
                        class="w-full px-4 py-2 border border-outline-variant rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30"
                    />
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-on-surface mb-2">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Minimal 8 karakter"
                        class="w-full px-4 py-2 border border-outline-variant rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30"
                        required
                    />
                </div>

                <!-- Confirm Password Field -->
                <div>
                    <label for="password_confirm" class="block text-sm font-medium text-on-surface mb-2">Konfirmasi Password</label>
                    <input 
                        type="password" 
                        id="password_confirm" 
                        name="password_confirm" 
                        placeholder="Ulangi password"
                        class="w-full px-4 py-2 border border-outline-variant rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30"
                        required
                    />
                </div>

                <!-- Role Selection (Hidden for users, they always register as user) -->
                <input type="hidden" name="role" value="user"/>

                <!-- Terms Checkbox -->
                <label class="flex items-start gap-2 cursor-pointer">
                    <input type="checkbox" name="terms" class="w-4 h-4 text-primary rounded mt-1" required/>
                    <span class="text-sm text-on-surface-variant">
                        Saya setuju dengan <a href="#" class="text-primary hover:underline">Syarat & Ketentuan</a> dan <a href="#" class="text-primary hover:underline">Kebijakan Privasi</a>
                    </span>
                </label>

                <!-- Register Button -->
                <button 
                    type="submit" 
                    class="w-full bg-primary text-on-primary py-3 rounded-lg font-semibold hover:bg-primary/90 transition-all duration-200 active:scale-95 mt-6"
                >
                    Daftar
                </button>
            </form>

            <!-- Login Link -->
            <p class="text-center mt-6 text-on-surface-variant text-sm">
                Sudah punya akun? 
                <a href="login.php" class="text-primary hover:text-primary/80 font-semibold">Masuk di sini</a>
            </p>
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
