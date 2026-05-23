<?php
/**
 * API: Get Available Routes/Destinations
 * Endpoint untuk mendapatkan daftar origin dan destination yang tersedia
 */

session_start();

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Debug mode - check if files loaded
if (!function_exists('jsonResponse')) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'System initialization error - jsonResponse not found',
        'data' => null
    ]);
    exit;
}

if (!function_exists('getParam')) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'System initialization error - getParam not found',
        'data' => null
    ]);
    exit;
}

$type = getParam('type'); // 'origins' or 'destinations' or 'all'

// Hardcoded available routes - bisa dikembangkan dari database
$availableRoutes = [
    [
        'origin' => 'Jakarta',
        'destination' => 'Surabaya',
        'popular' => true,
        'estimatedPrice' => 250000,
        'estimatedDuration' => '6-8 jam'
    ],
    [
        'origin' => 'Jakarta',
        'destination' => 'Bandung',
        'popular' => true,
        'estimatedPrice' => 85000,
        'estimatedDuration' => '3-4 jam'
    ],
    [
        'origin' => 'Bandung',
        'destination' => 'Yogyakarta',
        'popular' => false,
        'estimatedPrice' => 150000,
        'estimatedDuration' => '5-6 jam'
    ],
    [
        'origin' => 'Yogyakarta',
        'destination' => 'Bali',
        'popular' => true,
        'estimatedPrice' => 200000,
        'estimatedDuration' => '8-10 jam'
    ],
    [
        'origin' => 'Surabaya',
        'destination' => 'Semarang',
        'popular' => false,
        'estimatedPrice' => 120000,
        'estimatedDuration' => '4-5 jam'
    ],
    [
        'origin' => 'Jakarta',
        'destination' => 'Solo',
        'popular' => true,
        'estimatedPrice' => 180000,
        'estimatedDuration' => '7-8 jam'
    ],
    [
        'origin' => 'Surabaya',
        'destination' => 'Jakarta',
        'popular' => true,
        'estimatedPrice' => 260000,
        'estimatedDuration' => '8-10 jam'
    ],
    [
        'origin' => 'Bandung',
        'destination' => 'Jakarta',
        'popular' => false,
        'estimatedPrice' => 95000,
        'estimatedDuration' => '3-4 jam'
    ]
];

if ($type === 'origins') {
    // Get unique origins dengan array_map dan array_unique
    $originsList = [];
    foreach ($availableRoutes as $route) {
        if (!in_array($route['origin'], $originsList)) {
            $originsList[] = $route['origin'];
        }
    }
    sort($originsList);
    
    jsonResponse(true, 'Daftar origin berhasil diambil', [
        'origins' => $originsList
    ]);
}
elseif ($type === 'destinations') {
    $origin = getParam('origin');
    
    if (empty($origin)) {
        jsonResponse(false, 'Parameter origin tidak diberikan', null, 400);
    }
    
    // Get destinations for specific origin
    $destinationsList = [];
    foreach ($availableRoutes as $route) {
        if ($route['origin'] === $origin) {
            $dest = [
                'city' => $route['destination'],
                'popular' => $route['popular'],
                'estimatedPrice' => $route['estimatedPrice'],
                'estimatedDuration' => $route['estimatedDuration']
            ];
            
            // Avoid duplicates
            $exists = false;
            foreach ($destinationsList as $d) {
                if ($d['city'] === $dest['city']) {
                    $exists = true;
                    break;
                }
            }
            
            if (!$exists) {
                $destinationsList[] = $dest;
            }
        }
    }
    
    if (empty($destinationsList)) {
        jsonResponse(true, 'Tidak ada destinasi untuk origin tersebut', [
            'origin' => $origin,
            'destinations' => []
        ]);
    }
    
    jsonResponse(true, 'Daftar destinasi berhasil diambil', [
        'origin' => $origin,
        'destinations' => $destinationsList
    ]);
}
elseif ($type === 'popular') {
    // Get popular routes
    $popularRoutes = [];
    foreach ($availableRoutes as $route) {
        if ($route['popular']) {
            $popularRoutes[] = $route;
        }
    }
    
    jsonResponse(true, 'Rute populer berhasil diambil', [
        'routes' => $popularRoutes
    ]);
}
else {
    // Get all routes
    jsonResponse(true, 'Semua rute berhasil diambil', [
        'routes' => $availableRoutes,
        'total' => count($availableRoutes)
    ]);
}
