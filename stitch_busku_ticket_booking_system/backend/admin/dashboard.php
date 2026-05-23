<?php
/**
 * Admin Dashboard
 */

// Start session
session_start();

// Include configuration
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Require admin
requireAdmin();

// Get current user
$user = getCurrentUser($conn);

// Get statistics
$stats_query = "
    SELECT
        (SELECT COUNT(*) FROM users WHERE role = 'user') as total_users,
        (SELECT COUNT(*) FROM bookings WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)) as monthly_bookings,
        (SELECT SUM(total_price) FROM bookings WHERE payment_status = 'paid' AND created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)) as monthly_revenue,
        (SELECT COUNT(*) FROM buses WHERE status = 'active') as active_buses
";

$stats = $conn->query($stats_query)->fetch_assoc();

?>
<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Dashboard - BusKu</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="bg-background text-on-surface">
    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 h-full w-64 border-r border-outline-variant bg-surface-container-low flex flex-col py-md px-sm overflow-y-auto z-50">
        <div class="mb-xl px-4">
            <h1 class="font-headline-sm text-headline-sm font-bold text-secondary">BusKu Admin</h1>
            <p class="font-body-sm text-on-surface-variant opacity-70">Dashboard</p>
        </div>

        <nav class="flex-1 space-y-1">
            <a href="dashboard.php" class="bg-primary-container text-on-primary-container font-bold rounded-lg flex items-center gap-3 px-4 py-3">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-md uppercase tracking-wider">Dashboard</span>
            </a>
            <a href="users.php" class="text-on-surface-variant flex items-center gap-3 px-4 py-3 hover:bg-surface-container-high transition-all">
                <span class="material-symbols-outlined">group</span>
                <span class="font-label-md uppercase tracking-wider">Users</span>
            </a>
            <a href="operators.php" class="text-on-surface-variant flex items-center gap-3 px-4 py-3 hover:bg-surface-container-high transition-all">
                <span class="material-symbols-outlined">directions_bus</span>
                <span class="font-label-md uppercase tracking-wider">Operators</span>
            </a>
            <a href="bookings.php" class="text-on-surface-variant flex items-center gap-3 px-4 py-3 hover:bg-surface-container-high transition-all">
                <span class="material-symbols-outlined">confirmation_number</span>
                <span class="font-label-md uppercase tracking-wider">Bookings</span>
            </a>
            <a href="routes.php" class="text-on-surface-variant flex items-center gap-3 px-4 py-3 hover:bg-surface-container-high transition-all">
                <span class="material-symbols-outlined">map</span>
                <span class="font-label-md uppercase tracking-wider">Routes</span>
            </a>
        </nav>

        <div class="mt-auto border-t border-outline-variant pt-md px-4 space-y-2">
            <a href="settings.php" class="text-on-surface-variant flex items-center gap-3 py-2 hover:text-primary">
                <span class="material-symbols-outlined">settings</span>
                <span class="font-label-md uppercase tracking-wider">Settings</span>
            </a>
            <a href="../auth/logout.php" class="text-on-surface-variant flex items-center gap-3 py-2 hover:text-error">
                <span class="material-symbols-outlined">logout</span>
                <span class="font-label-md uppercase tracking-wider">Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="ml-64 min-h-screen">
        <!-- Top Bar -->
        <header class="sticky top-0 z-40 w-full bg-surface/80 backdrop-blur-md border-b border-outline-variant px-lg h-16 flex justify-between items-center shadow-sm">
            <h2 class="font-headline-md text-headline-md font-bold">Dashboard</h2>
            <div class="flex items-center gap-md">
                <span class="text-on-surface-variant"><?php echo htmlspecialchars($user['full_name']); ?></span>
                <div class="h-8 w-8 rounded-full bg-secondary-fixed flex items-center justify-center text-secondary font-bold">
                    <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <section class="p-lg max-w-container-max mx-auto space-y-gutter">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
                <div class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm">
                    <div class="flex justify-between items-start mb-sm">
                        <span class="material-symbols-outlined text-primary bg-primary-fixed p-2 rounded-lg">group</span>
                        <span class="text-green-600 font-label-md">↑ 12%</span>
                    </div>
                    <h3 class="font-body-sm text-on-surface-variant uppercase tracking-wider mb-xs">Total Users</h3>
                    <p class="font-headline-md text-headline-md text-on-surface"><?php echo number_format($stats['total_users'] ?? 0); ?></p>
                </div>

                <div class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm">
                    <div class="flex justify-between items-start mb-sm">
                        <span class="material-symbols-outlined text-secondary bg-secondary-fixed p-2 rounded-lg">confirmation_number</span>
                        <span class="text-green-600 font-label-md">↑ 8%</span>
                    </div>
                    <h3 class="font-body-sm text-on-surface-variant uppercase tracking-wider mb-xs">Monthly Bookings</h3>
                    <p class="font-headline-md text-headline-md text-on-surface"><?php echo number_format($stats['monthly_bookings'] ?? 0); ?></p>
                </div>

                <div class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm">
                    <div class="flex justify-between items-start mb-sm">
                        <span class="material-symbols-outlined text-green-600 bg-green-100 p-2 rounded-lg">payments</span>
                        <span class="text-green-600 font-label-md">↑ 15%</span>
                    </div>
                    <h3 class="font-body-sm text-on-surface-variant uppercase tracking-wider mb-xs">Monthly Revenue</h3>
                    <p class="font-headline-md text-headline-md text-on-surface">Rp <?php echo number_format($stats['monthly_revenue'] ?? 0, 0, ',', '.'); ?></p>
                </div>

                <div class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm">
                    <div class="flex justify-between items-start mb-sm">
                        <span class="material-symbols-outlined text-tertiary bg-tertiary-fixed p-2 rounded-lg">directions_bus</span>
                        <span class="text-green-600 font-label-md">↑ 3%</span>
                    </div>
                    <h3 class="font-body-sm text-on-surface-variant uppercase tracking-wider mb-xs">Active Buses</h3>
                    <p class="font-headline-md text-headline-md text-on-surface"><?php echo number_format($stats['active_buses'] ?? 0); ?></p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <a href="users.php" class="p-lg rounded-xl bg-primary-container text-on-primary-container flex items-center justify-between shadow-md hover:shadow-lg transition-shadow">
                    <div>
                        <h4 class="font-headline-sm mb-xs">Manage Users</h4>
                        <p class="font-body-sm opacity-80">View and manage user accounts</p>
                    </div>
                    <span class="material-symbols-outlined text-[40px] opacity-20">group</span>
                </a>

                <a href="operators.php" class="p-lg rounded-xl bg-secondary text-on-secondary flex items-center justify-between shadow-md hover:shadow-lg transition-shadow">
                    <div>
                        <h4 class="font-headline-sm mb-xs">Manage Operators</h4>
                        <p class="font-body-sm opacity-80">Manage bus companies</p>
                    </div>
                    <span class="material-symbols-outlined text-[40px] opacity-20">directions_bus</span>
                </a>

                <a href="bookings.php" class="p-lg rounded-xl bg-tertiary text-on-tertiary flex items-center justify-between shadow-md hover:shadow-lg transition-shadow">
                    <div>
                        <h4 class="font-headline-sm mb-xs">View Bookings</h4>
                        <p class="font-body-sm opacity-80">Monitor ticket reservations</p>
                    </div>
                    <span class="material-symbols-outlined text-[40px] opacity-20">confirmation_number</span>
                </a>
            </div>

            <!-- Welcome Message -->
            <div class="p-lg rounded-xl bg-surface-container-lowest border border-outline-variant">
                <h3 class="font-headline-sm mb-md">Selamat datang, <?php echo htmlspecialchars($user['full_name']); ?>! 👋</h3>
                <p class="text-on-surface-variant">Gunakan menu di sisi kiri untuk mengelola sistem BusKu. Anda memiliki akses penuh ke semua fitur administrasi.</p>
            </div>
        </section>
    </main>

    <!-- Tailwind Config -->
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#003d9b',
                        'primary-container': '#0052cc',
                        'primary-fixed': '#dae2ff',
                        'secondary': '#994700',
                        'secondary-fixed': '#ffdbc8',
                        'tertiary': '#314368',
                        'tertiary-fixed': '#d8e2ff',
                        'on-primary': '#ffffff',
                        'on-secondary': '#ffffff',
                        'on-tertiary': '#ffffff',
                        'on-primary-container': '#c4d2ff',
                        'on-surface': '#191c1e',
                        'on-surface-variant': '#434654',
                        'background': '#f8f9fb',
                        'surface': '#f8f9fb',
                        'surface-container-low': '#f3f4f6',
                        'surface-container-lowest': '#ffffff',
                        'outline': '#737685',
                        'outline-variant': '#c3c6d6',
                        'error': '#ba1a1a',
                    },
                    spacing: {
                        'sm': '12px',
                        'md': '16px',
                        'lg': '24px',
                        'xl': '40px',
                        'gutter': '24px',
                    }
                }
            }
        }
    </script>
</body>
</html>
