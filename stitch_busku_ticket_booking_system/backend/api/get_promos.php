<?php
/**
 * API: Get Promos
 * Load promo definitions from database when available, fallback to defaults.
 */

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

function tableExists($conn, $tableName) {
    $result = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($tableName) . "'");
    return $result && $result->num_rows > 0;
}

$promos = [];

if (tableExists($conn, 'promos')) {
    $columns = [];
    $columnResult = $conn->query("SHOW COLUMNS FROM promos");
    if ($columnResult) {
        while ($column = $columnResult->fetch_assoc()) {
            $columns[] = $column['Field'];
        }
    }

    $selectFields = array_intersect([
        'promo_code',
        'name',
        'description',
        'discount_type',
        'discount_value',
        'max_savings',
        'status',
        'is_active',
        'button_label',
        'button_text',
        'expires_at'
    ], $columns);

    if (!empty($selectFields)) {
        $query = 'SELECT ' . implode(', ', $selectFields) . ' FROM promos';
        $filters = [];
        if (in_array('status', $columns)) {
            $filters[] = "status = 'active'";
        }
        if (in_array('is_active', $columns)) {
            $filters[] = "is_active = 1";
        }
        if (in_array('expires_at', $columns)) {
            $filters[] = "(expires_at IS NULL OR expires_at > NOW())";
        }
        if (!empty($filters)) {
            $query .= ' WHERE ' . implode(' AND ', $filters);
        }
        $query .= ' ORDER BY promo_code ASC';

        $result = $conn->query($query);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $promos[] = array_merge([
                    'promo_code' => $row['promo_code'] ?? '',
                    'name' => $row['name'] ?? '',
                    'description' => $row['description'] ?? '',
                    'discount_type' => $row['discount_type'] ?? 'fixed',
                    'discount_value' => $row['discount_value'] ?? '',
                    'max_savings' => isset($row['max_savings']) ? (int)$row['max_savings'] : 0,
                    'button_label' => $row['button_label'] ?? 'Gunakan Promo',
                    'button_text' => $row['button_text'] ?? 'Gunakan promo ini'
                ], $row);
            }
        }
    }
}

if (empty($promos)) {
    $promos = [
        [
            'promo_code' => 'LIBURSERU',
            'name' => 'Liburan Akhir Tahun',
            'description' => 'Diskon 50% untuk perjalanan liburan.',
            'discount_type' => 'percentage',
            'discount_value' => '50%',
            'max_savings' => 110000,
            'button_label' => 'Claim Promo',
            'button_text' => 'Gunakan LIBURSERU'
        ],
        [
            'promo_code' => 'STARTERPK30',
            'name' => 'Starter Pack User',
            'description' => 'Diskon sampai 30% untuk perjalanan pertama.',
            'discount_type' => 'percentage',
            'discount_value' => '30%',
            'max_savings' => 90000,
            'button_label' => 'Claim Promo',
            'button_text' => 'Gunakan STARTERPK30'
        ],
        [
            'promo_code' => 'CASHBACK20',
            'name' => 'Cashback BusKu++',
            'description' => 'Dapatkan cashback 20% untuk pemesanan pertama.',
            'discount_type' => 'cashback',
            'discount_value' => '20%',
            'max_savings' => 44000,
            'button_label' => 'Claim Promo',
            'button_text' => 'Gunakan CASHBACK20'
        ],
        [
            'promo_code' => 'NEWUSER25',
            'name' => 'Perjalanan Pertama',
            'description' => 'Potongan Rp 25.000 untuk pengguna baru.',
            'discount_type' => 'fixed',
            'discount_value' => '25000',
            'max_savings' => 25000,
            'button_label' => 'Claim Promo',
            'button_text' => 'Gunakan NEWUSER25'
        ],
        [
            'promo_code' => 'REFERRAL50K',
            'name' => 'Referral Spesial',
            'description' => 'Dapatkan Rp 50.000 setiap kali ajak teman.',
            'discount_type' => 'fixed',
            'discount_value' => '50000',
            'max_savings' => 50000,
            'button_label' => 'Claim Promo',
            'button_text' => 'Gunakan REFERRAL50K'
        ],
        [
            'promo_code' => 'SPESIAL2026',
            'name' => 'Promo Spesial',
            'description' => 'Diskon Rp 30.000 untuk pelanggan spesial.',
            'discount_type' => 'fixed',
            'discount_value' => '30000',
            'max_savings' => 30000,
            'button_label' => 'Claim Promo',
            'button_text' => 'Gunakan SPESIAL2026'
        ]
    ];
}

jsonResponse(true, 'Promo berhasil diambil', ['promos' => $promos]);
