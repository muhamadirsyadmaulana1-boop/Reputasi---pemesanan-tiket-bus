# BusKu Frontend-Backend Integration Guide

## 📡 Integrasi Frontend dengan Backend

Panduan ini menjelaskan bagaimana mengintegrasikan halaman frontend HTML dengan backend PHP.

---

## 1. Landing Page (Homepage) - Tanpa Login

File: `beranda_busku/code.html`

Landing page dapat diakses tanpa harus login. Untuk menambahkan tombol yang mengarah ke login/register:

```html
<!-- Tambahkan di navbar atau header -->
<a href="<?php echo APP_URL; ?>/backend/auth/login.php" class="btn btn-primary">
    Masuk
</a>

<a href="<?php echo APP_URL; ?>/backend/auth/register.php" class="btn btn-secondary">
    Daftar
</a>
```

---

## 2. Halaman yang Memerlukan Login

Untuk halaman yang memerlukan login (seperti Cari Tiket, Pesanan Saya, Profil), tambahkan di awal file:

```php
<?php
session_start();
require_once __DIR__ . '/backend/config/database.php';
require_once __DIR__ . '/backend/config/helpers.php';

// Redirect ke login jika belum login
requireLogin();

// Atau untuk halaman specific:
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    redirect(APP_URL . '/backend/auth/login.php');
}
?>
```

---

## 3. API Endpoints Tersedia

### A. Search Routes & Get Schedules
**URL:** `/backend/api/get_routes.php`
**Method:** GET
**Parameters:**
- `origin` - Kota asal
- `destination` - Kota tujuan
- `departure_date` - Tanggal keberangkatan (YYYY-MM-DD)

**Response:**
```json
{
  "success": true,
  "message": "Routes retrieved successfully",
  "data": [
    {
      "id": 1,
      "origin_city": "Jakarta",
      "destination_city": "Yogyakarta",
      "distance": 540,
      "estimated_duration": 480,
      "schedules": [
        {
          "id": 1,
          "bus_id": 1,
          "departure_time": "08:00:00",
          "arrival_time": "16:00:00",
          "price_economy": 250000,
          "price_executive": 350000,
          "price_vip": 450000,
          "available_seats": 25,
          "bus_name": "Executive 01",
          "operator_name": "Pahala Kencana"
        }
      ]
    }
  ]
}
```

**Contoh JavaScript:**
```javascript
async function searchRoutes() {
    const origin = document.getElementById('origin').value;
    const destination = document.getElementById('destination').value;
    const departure_date = document.getElementById('departure_date').value;
    
    const response = await fetch(`/backend/api/get_routes.php?origin=${origin}&destination=${destination}&departure_date=${departure_date}`);
    const data = await response.json();
    
    if (data.success) {
        displayRoutes(data.data);
    } else {
        alert(data.message);
    }
}
```

---

### B. Create Booking (Pesan Tiket)
**URL:** `/backend/api/create_booking.php`
**Method:** POST
**Headers:** `Content-Type: application/json`
**Body:**
```json
{
  "schedule_id": 1,
  "passenger_name": "John Doe",
  "passenger_email": "john@email.com",
  "passenger_phone": "081234567890",
  "seat_numbers": ["A1", "A2"],
  "ticket_type": "economy"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Pemesanan berhasil dibuat",
  "data": {
    "booking_id": 1,
    "booking_code": "BK20260514083045A1B2",
    "total_price": 500000,
    "status": "pending"
  }
}
```

**Contoh JavaScript:**
```javascript
async function createBooking(scheduleId, passengerName, email, phone, seats, ticketType) {
    const response = await fetch('/backend/api/create_booking.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            schedule_id: scheduleId,
            passenger_name: passengerName,
            passenger_email: email,
            passenger_phone: phone,
            seat_numbers: seats,
            ticket_type: ticketType
        })
    });
    
    const data = await response.json();
    
    if (data.success) {
        alert(`Pemesanan berhasil! Kode: ${data.data.booking_code}`);
        // Redirect ke halaman pembayaran
    } else {
        alert(data.message);
    }
}
```

---

### C. Get User Bookings (Pesanan Saya)
**URL:** `/backend/api/get_user_bookings.php`
**Method:** GET
**Requires Login:** Yes

**Response:**
```json
{
  "success": true,
  "message": "Bookings retrieved successfully",
  "data": [
    {
      "id": 1,
      "booking_code": "BK20260514083045A1B2",
      "passenger_name": "John Doe",
      "passenger_email": "john@email.com",
      "seat_numbers": ["A1", "A2"],
      "ticket_type": "economy",
      "total_price": 500000,
      "status": "confirmed",
      "payment_status": "paid",
      "created_at": "2026-05-14 08:30:45",
      "origin_city": "Jakarta",
      "destination_city": "Yogyakarta",
      "departure_date": "2026-05-15",
      "departure_time": "08:00:00",
      "arrival_time": "16:00:00",
      "bus_name": "Executive 01",
      "operator_name": "Pahala Kencana"
    }
  ]
}
```

---

## 4. User Session & Authentication

### Check if User is Logged In
```javascript
// Di halaman yang memerlukan login
fetch('/backend/api/get_user_bookings.php')
    .then(response => {
        if (response.status === 401) {
            // User tidak login, redirect ke login page
            window.location.href = '/backend/auth/login.php';
        }
        return response.json();
    })
```

### Get Current User Info
Di PHP:
```php
require_once 'backend/config/helpers.php';

$user = getCurrentUser($conn);
echo "Name: " . $user['full_name'];
echo "Email: " . $user['email'];
echo "Role: " . $user['role'];
```

---

## 5. Membuka Link Backend dari Frontend

### Tombol Login/Register
```html
<!-- Tambahkan ke navbar beranda_busku/code.html -->
<a href="./backend/auth/login.php" class="btn-primary">
    Masuk
</a>
<a href="./backend/auth/register.php" class="btn-secondary">
    Daftar
</a>
```

### Tombol Logout
```html
<a href="./backend/auth/logout.php" class="btn-outline">
    Keluar
</a>
```

### Admin & Driver Panel
```html
<!-- Untuk admin yang sudah login -->
<?php if (isAdmin()): ?>
    <a href="./backend/admin/dashboard.php">Admin Dashboard</a>
<?php endif; ?>

<!-- Untuk driver yang sudah login -->
<?php if (isDriver()): ?>
    <a href="./backend/driver/dashboard.php">Driver Dashboard</a>
<?php endif; ?>
```

---

## 6. Struktur URL

Setelah aplikasi dijalankan di XAMPP:

```
Homepage: 
http://localhost/stitch_busku_ticket_booking_system/beranda_busku/code.html

Login: 
http://localhost/stitch_busku_ticket_booking_system/backend/auth/login.php

Register: 
http://localhost/stitch_busku_ticket_booking_system/backend/auth/register.php

Logout: 
http://localhost/stitch_busku_ticket_booking_system/backend/auth/logout.php

API - Search Routes: 
http://localhost/stitch_busku_ticket_booking_system/backend/api/get_routes.php?origin=Jakarta&destination=Yogyakarta&departure_date=2026-05-15

API - Create Booking: 
http://localhost/stitch_busku_ticket_booking_system/backend/api/create_booking.php

API - My Bookings: 
http://localhost/stitch_busku_ticket_booking_system/backend/api/get_user_bookings.php

Admin Dashboard: 
http://localhost/stitch_busku_ticket_booking_system/backend/admin/dashboard.php

Driver Dashboard: 
http://localhost/stitch_busku_ticket_booking_system/backend/driver/dashboard.php
```

---

## 7. Flow Pengguna

### User Regular (Passenger)
1. **Akses Homepage** → Tidak perlu login
2. **Klik "Masuk"** → Ke halaman login
3. **Login/Register** → Masuk dengan email & password
4. **Cari Tiket** → API get_routes.php (memerlukan login)
5. **Pesan Tiket** → API create_booking.php (memerlukan login)
6. **Lihat Pesanan Saya** → API get_user_bookings.php (memerlukan login)
7. **Logout** → auth/logout.php

### Admin
1. **Login** dengan akun admin (email: admin@busku.com)
2. **Masuk ke Admin Dashboard** → backend/admin/dashboard.php
3. **Kelola Users, Routes, Buses, Bookings** → Submenu di admin panel

### Driver
1. **Login** dengan akun driver
2. **Masuk ke Driver Dashboard** → backend/driver/dashboard.php
3. **Lihat Jadwal, Penumpang, Penghasilan** → Submenu di driver panel

---

## 8. Testing API Dengan Postman

Buka Postman dan test endpoint:

```
1. GET /backend/api/get_routes.php
   Params: origin=Jakarta, destination=Yogyakarta, departure_date=2026-05-15

2. POST /backend/api/create_booking.php
   Header: Content-Type: application/json
   Body: {
     "schedule_id": 1,
     "passenger_name": "Test User",
     "passenger_email": "test@email.com",
     "passenger_phone": "081234567890",
     "seat_numbers": ["A1"],
     "ticket_type": "economy"
   }

3. GET /backend/api/get_user_bookings.php
   (Pastikan sudah login)
```

---

## 9. Tips & Troubleshooting

### Login tidak bekerja
- Pastikan database sudah setup dengan SETUP.md
- Pastikan akun sudah terdaftar di tabel `users`
- Cek password dengan bcrypt verifier

### API tidak mengembalikan data
- Pastikan URL benar
- Pastikan data di database sudah ada
- Lihat response error message di JSON response

### Session timeout
- Session default 24 jam
- Ubah di `config/database.php` line `SESSION_TIMEOUT`

### File tidak ditemukan
- Pastikan folder structure sama dengan SETUP.md
- Cek path di require statements

---

**Created:** 2026-05-14
**Last Updated:** 2026-05-14
**Version:** 1.0
