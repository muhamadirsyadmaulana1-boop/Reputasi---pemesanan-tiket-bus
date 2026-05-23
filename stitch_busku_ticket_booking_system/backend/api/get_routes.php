<?php
/**
 * API: Get Routes
 * Endpoint untuk mencari rute
 */

// Start session
session_start();

// Include configuration
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

// Set header JSON
header('Content-Type: application/json');

// Get parameters
$origin = getParam('origin');
$destination = getParam('destination');
$departure_date = getParam('departure_date');

if (empty($origin) || empty($destination) || empty($departure_date)) {
    jsonResponse(false, 'Parameter tidak lengkap', null, 400);
}

function generateFakeRoutes($origin, $destination, $departure_date) {
    $availableRoutes = [
        ['origin' => 'Jakarta', 'destination' => 'Surabaya', 'estimatedPrice' => 250000, 'estimatedDuration' => '6-8 jam'],
        ['origin' => 'Jakarta', 'destination' => 'Bandung', 'estimatedPrice' => 85000, 'estimatedDuration' => '3-4 jam'],
        ['origin' => 'Bandung', 'destination' => 'Yogyakarta', 'estimatedPrice' => 150000, 'estimatedDuration' => '5-6 jam'],
        ['origin' => 'Yogyakarta', 'destination' => 'Bali', 'estimatedPrice' => 200000, 'estimatedDuration' => '8-10 jam'],
        ['origin' => 'Surabaya', 'destination' => 'Semarang', 'estimatedPrice' => 120000, 'estimatedDuration' => '4-5 jam'],
        ['origin' => 'Jakarta', 'destination' => 'Solo', 'estimatedPrice' => 180000, 'estimatedDuration' => '7-8 jam'],
        ['origin' => 'Surabaya', 'destination' => 'Jakarta', 'estimatedPrice' => 299000, 'estimatedDuration' => '8-10 jam'],
        ['origin' => 'Bandung', 'destination' => 'Jakarta', 'estimatedPrice' => 95000, 'estimatedDuration' => '3-4 jam']
    ];

    $matched = [];
    foreach ($availableRoutes as $route) {
        if (strcasecmp($route['origin'], $origin) === 0 && strcasecmp($route['destination'], $destination) === 0) {
            $matched[] = $route;
        }
    }

    if (empty($matched)) {
        return [
            [
                'id' => uniqid('fake_route_'),
                'name' => 'BusKu Express',
                'operator' => 'BusKu',
                'from' => $origin,
                'to' => $destination,
                'route_type' => 3,
                'description' => 'Rute bus cepat BusKu dari ' . $origin . ' ke ' . $destination,
                'price' => rand(120000, 280000),
                'departureTime' => date('H:i', strtotime('+'. rand(1, 6) .' hours')),
                'arrivalTime' => date('H:i', strtotime('+'. rand(7, 12) .' hours')),
                'duration' => rand(6, 10) . ' jam',
                'availableSeats' => rand(10, 40),
                'bus_type' => 'Ekonomi',
                'amenities' => ['AC', 'WiFi', 'Reclining Seat'],
                'schedules' => [
                    [
                        'departure_time' => date('H:i', strtotime('+'. rand(1, 6) .' hours')),
                        'arrival_time' => date('H:i', strtotime('+'. rand(7, 12) .' hours')),
                        'price_economy' => rand(120000, 280000),
                        'available_seats' => rand(10, 40)
                    ]
                ]
            ]
        ];
    }

    $routes = [];
    foreach ($matched as $index => $match) {
        $departureOffset = 2 + $index * 2;
        $durationParts = explode('-', $match['estimatedDuration']);
        $startDuration = (int)trim($durationParts[0]);
        $arrivalHour = date('H', strtotime('+' . ($departureOffset + $startDuration) . ' hours'));
        $routes[] = [
            'id' => uniqid('fake_route_'),
            'name' => 'BusKu ' . ucfirst(strtolower($destination)),
            'operator' => 'BusKu',
            'from' => $origin,
            'to' => $destination,
            'route_type' => 3,
            'description' => 'Perjalanan ' . $origin . ' ke ' . $destination . ' dengan BusKu.',
            'price' => $match['estimatedPrice'],
            'departureTime' => date('H:i', strtotime('+' . $departureOffset . ' hours')),
            'arrivalTime' => date('H:i', strtotime('+' . ($departureOffset + $startDuration) . ' hours')),
            'duration' => $match['estimatedDuration'],
            'availableSeats' => rand(5, 30),
            'bus_type' => $index === 0 ? 'Ekonomi' : 'Executive',
            'amenities' => ['AC', 'WiFi', 'Reclining Seat'],
            'schedules' => [
                [
                    'departure_time' => date('H:i', strtotime('+' . $departureOffset . ' hours')),
                    'arrival_time' => date('H:i', strtotime('+' . ($departureOffset + $startDuration) . ' hours')),
                    'price_economy' => $match['estimatedPrice'],
                    'available_seats' => rand(5, 30)
                ]
            ]
        ];
    }

    return $routes;
}

$routes = generateFakeRoutes($origin, $destination, $departure_date);
jsonResponse(true, 'Rute bus tersedia', [
    'origin' => $origin,
    'destination' => $destination,
    'departure_date' => $departure_date,
    'count' => count($routes),
    'routes' => $routes
]);

?>
