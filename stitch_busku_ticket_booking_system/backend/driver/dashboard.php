<?php
/**
 * Driver Dashboard
 */

// Start session
session_start();

// Include configuration
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Require driver
requireDriver();

// Get current user
$user = getCurrentUser($conn);

// Get driver info
$driver_query = "
    SELECT d.*, bo.name as operator_name
    FROM drivers d
    JOIN bus_operators bo ON d.operator_id = bo.id
    WHERE d.user_id = ? LIMIT 1
";

$driver_stmt = $conn->prepare($driver_query);
$driver_stmt->bind_param('i', $_SESSION['user_id']);
$driver_stmt->execute();
$driver = $driver_stmt->get_result()->fetch_assoc();

?>
<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Driver Dashboard - BusKu</title>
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
            <h1 class="font-headline-sm text-headline-sm font-bold text-secondary">BusKu Driver</h1>
            <p class="font-body-sm text-on-surface-variant opacity-70">Panel Pengemudi</p>
        </div>

        <nav class="flex-1 space-y-1">
            <a href="dashboard.php" class="bg-primary-container text-on-primary-container font-bold rounded-lg flex items-center gap-3 px-4 py-3">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-md uppercase tracking-wider">Dashboard</span>
            </a>
            <a href="schedules.php" class="text-on-surface-variant flex items-center gap-3 px-4 py-3 hover:bg-surface-container-high transition-all">
                <span class="material-symbols-outlined">schedule</span>
                <span class="font-label-md uppercase tracking-wider">My Schedules</span>
            </a>
            <a href="passengers.php" class="text-on-surface-variant flex items-center gap-3 px-4 py-3 hover:bg-surface-container-high transition-all">
                <span class="material-symbols-outlined">group</span>
                <span class="font-label-md uppercase tracking-wider">Passengers</span>
            </a>
            <a href="earnings.php" class="text-on-surface-variant flex items-center gap-3 px-4 py-3 hover:bg-surface-container-high transition-all">
                <span class="material-symbols-outlined">payments</span>
                <span class="font-label-md uppercase tracking-wider">Earnings</span>
            </a>
        </nav>

        <div class="mt-auto border-t border-outline-variant pt-md px-4 space-y-2">
            <a href="profile.php" class="text-on-surface-variant flex items-center gap-3 py-2 hover:text-primary">
                <span class="material-symbols-outlined">person</span>
                <span class="font-label-md uppercase tracking-wider">Profile</span>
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
            <h2 class="font-headline-md text-headline-md font-bold">Dashboard Pengemudi</h2>
            <div class="flex items-center gap-md">
                <span class="text-on-surface-variant"><?php echo htmlspecialchars($user['full_name']); ?></span>
                <div class="h-8 w-8 rounded-full bg-secondary-fixed flex items-center justify-center text-secondary font-bold">
                    <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <section class="p-lg max-w-container-max mx-auto space-y-gutter">
            <!-- Driver Info Card -->
            <div class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
                    <div>
                        <p class="text-on-surface-variant text-sm mb-xs">Nama Pengemudi</p>
                        <p class="font-headline-sm"><?php echo htmlspecialchars($user['full_name']); ?></p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant text-sm mb-xs">Nomor SIM</p>
                        <p class="font-headline-sm"><?php echo htmlspecialchars($driver['license_number'] ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant text-sm mb-xs">Perusahaan</p>
                        <p class="font-headline-sm"><?php echo htmlspecialchars($driver['operator_name'] ?? '-'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm">
                    <div class="flex justify-between items-start mb-sm">
                        <span class="material-symbols-outlined text-primary bg-primary-fixed p-2 rounded-lg">schedule</span>
                        <span class="text-on-surface-variant font-label-md">Bulan Ini</span>
                    </div>
                    <h3 class="font-body-sm text-on-surface-variant uppercase tracking-wider mb-xs">Jadwal Perjalanan</h3>
                    <p class="font-headline-md text-headline-md text-on-surface">0</p>
                </div>

                <div class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm">
                    <div class="flex justify-between items-start mb-sm">
                        <span class="material-symbols-outlined text-secondary bg-secondary-fixed p-2 rounded-lg">group</span>
                        <span class="text-on-surface-variant font-label-md">Total</span>
                    </div>
                    <h3 class="font-body-sm text-on-surface-variant uppercase tracking-wider mb-xs">Penumpang</h3>
                    <p class="font-headline-md text-headline-md text-on-surface">0</p>
                </div>

                <div class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm">
                    <div class="flex justify-between items-start mb-sm">
                        <span class="material-symbols-outlined text-green-600 bg-green-100 p-2 rounded-lg">payments</span>
                        <span class="text-on-surface-variant font-label-md">Bulan Ini</span>
                    </div>
                    <h3 class="font-body-sm text-on-surface-variant uppercase tracking-wider mb-xs">Penghasilan</h3>
                    <p class="font-headline-md text-headline-md text-on-surface">Rp 0</p>
                </div>
            </div>

            <!-- Welcome Message -->
            <div class="p-lg rounded-xl bg-surface-container-lowest border border-outline-variant">
                <h3 class="font-headline-sm mb-md">Selamat datang, <?php echo htmlspecialchars($user['full_name']); ?>! 👋</h3>
                <p class="text-on-surface-variant">Gunakan menu di sisi kiri untuk melihat jadwal, mengelola penumpang, dan melihat penghasilan Anda.</p>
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
