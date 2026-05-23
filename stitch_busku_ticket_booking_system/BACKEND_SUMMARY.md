# 🚀 Backend Setup Lengkap - Ringkasan Komprehensif

Sistem backend BusKu telah siap! Ikuti panduan di bawah untuk setup dan testing.

---

## 📋 Apa Saja yang Sudah Dibuat?

### ✅ Backend Infrastructure
- **Database Schema** - 12 tabel lengkap dengan relasi
- **Authentication System** - Login, Register, Logout dengan session
- **API Endpoints** - Search routes, create booking, get bookings
- **Admin Dashboard** - Dashboard statistik & management panel
- **Driver Dashboard** - Dashboard untuk pengemudi
- **Helper Functions** - Utility functions untuk development
- **Security Features** - Password hashing, prepared statements, XSS protection

### ✅ File Structure
```
backend/
├── config/
│   ├── database.php       ✓ Koneksi MySQL
│   ├── helpers.php        ✓ Fungsi utility
│   └── session.php        ✓ Session middleware
├── auth/
│   ├── login.php          ✓ Login page
│   ├── register.php       ✓ Register page
│   └── logout.php         ✓ Logout handler
├── api/
│   ├── get_routes.php     ✓ Search & get schedules
│   ├── create_booking.php ✓ Create booking
│   └── get_user_bookings.php ✓ Get user orders
├── admin/
│   └── dashboard.php      ✓ Admin dashboard
├── driver/
│   └── dashboard.php      ✓ Driver dashboard
├── database_schema.sql    ✓ SQL schema
├── sample_data.sql        ✓ Test data
├── .htaccess              ✓ Security rules
├── README.md              ✓ Backend docs
├── SETUP.md               ✓ Setup guide
└── INTEGRATION_GUIDE.md   ✓ Frontend integration
```

---

## 🔥 Quick Start - 5 Langkah

### Langkah 1: Buka XAMPP & Jalankan Services
```
1. Buka XAMPP Control Panel
2. Klik "Start" untuk Apache
3. Klik "Start" untuk MySQL
4. Tunggu hingga dua service running (hijau)
```

### Langkah 2: Buat Database
```
1. Buka http://localhost/phpmyadmin
2. Di sisi kiri, klik "New"
3. Database name: busku_db
4. Collation: utf8mb4_unicode_ci
5. Klik "Create"
```

### Langkah 3: Import Schema
```
1. Pilih database "busku_db"
2. Klik tab "SQL"
3. Copy seluruh isi file: backend/database_schema.sql
4. Paste ke text area SQL
5. Klik "Go"
6. Tunggu proses selesai ✓
```

### Langkah 4: Insert Sample Data (Opsional tapi disarankan)
```
1. Di phpMyAdmin, tab "SQL"
2. Copy seluruh isi file: backend/sample_data.sql
3. Paste ke text area SQL
4. Klik "Go"
5. Data sudah ready untuk testing ✓
```

### Langkah 5: Akses Aplikasi
```
Homepage:    http://localhost/stitch_busku_ticket_booking_system/beranda_busku/code.html
Login:       http://localhost/stitch_busku_ticket_booking_system/backend/auth/login.php
Register:    http://localhost/stitch_busku_ticket_booking_system/backend/auth/register.php
```

---

## 👤 Default Test Accounts

Setelah insert sample_data.sql:

### Admin Account
```
Email:    admin@busku.com
Password: admin123
Role:     Administrator
```

### Driver Account
```
Email:    driver1@busku.com
Password: admin123 (sama seperti di register)
Role:     Driver
```

### Regular Users
```
1. john@email.com / admin123
2. jane@email.com / admin123
3. budi@email.com / admin123
```

> **Password untuk semua test account:** `admin123`

---

## 🧪 Testing Checklist

### ✓ Test Login/Register
```
1. Kunjungi http://localhost/.../backend/auth/register.php
2. Daftar akun baru (contoh: test@email.com)
3. Login dengan akun yang baru dibuat
4. Cek apakah redirect ke homepage
5. Lihat session di database (tabel sessions)
```

### ✓ Test Search Routes
```
1. Buka Postman atau browser console
2. GET request: 
   http://localhost/.../backend/api/get_routes.php?origin=Jakarta&destination=Yogyakarta&departure_date=2026-05-15
3. Cek response JSON
```

### ✓ Test Create Booking
```
1. Login terlebih dahulu
2. POST request ke: http://localhost/.../backend/api/create_booking.php
3. Body (JSON):
   {
     "schedule_id": 1,
     "passenger_name": "Test User",
     "passenger_email": "test@email.com",
     "passenger_phone": "081234567890",
     "seat_numbers": ["A1"],
     "ticket_type": "economy"
   }
4. Cek response dan booking code
```

### ✓ Test Get User Bookings
```
1. Login terlebih dahulu
2. GET request: http://localhost/.../backend/api/get_user_bookings.php
3. Response akan menampilkan semua booking user
```

### ✓ Test Admin Dashboard
```
1. Login dengan admin@busku.com
2. Kunjungi: http://localhost/.../backend/admin/dashboard.php
3. Cek statistik & akses menu admin
```

### ✓ Test Driver Dashboard
```
1. Login dengan driver1@busku.com
2. Kunjungi: http://localhost/.../backend/driver/dashboard.php
3. Cek informasi driver & menu
```

---

## 🔐 Fitur Keamanan

- ✅ Password di-hash dengan bcrypt (cost 12)
- ✅ Session token validation di database
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS protection (htmlspecialchars)
- ✅ HTTP-only cookies (CSRF ready)
- ✅ Role-based access control (RBAC)
- ✅ Session timeout (24 jam)
- ✅ Directory listing disabled (.htaccess)

---

## 📚 Dokumentasi Tersedia

| File | Deskripsi |
|------|-----------|
| `README.md` | Overview backend & struktur |
| `SETUP.md` | Panduan setup awal lengkap |
| `INTEGRATION_GUIDE.md` | Integrasi frontend & API endpoints |
| `database_schema.sql` | Struktur database lengkap |
| `sample_data.sql` | Data dummy untuk testing |

---

## 🔗 Frontend Integration

Untuk mengintegrasikan dengan frontend:

### 1. Tambahkan tombol login ke homepage
```html
<!-- Di beranda_busku/code.html navbar -->
<a href="./backend/auth/login.php" class="btn btn-primary">Masuk</a>
<a href="./backend/auth/register.php" class="btn btn-secondary">Daftar</a>
```

### 2. Proteksi halaman yang memerlukan login
```php
<?php
require_once 'backend/config/helpers.php';
requireLogin(); // Redirect ke login jika belum login
?>
```

### 3. Gunakan API untuk mencari rute & booking
```javascript
// Search routes
fetch('/backend/api/get_routes.php?origin=Jakarta&destination=Yogyakarta&departure_date=2026-05-15')
    .then(r => r.json())
    .then(data => console.log(data));

// Create booking
fetch('/backend/api/create_booking.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        schedule_id: 1,
        passenger_name: 'John',
        seat_numbers: ['A1']
    })
})
```

Lihat `INTEGRATION_GUIDE.md` untuk panduan lengkap.

---

## 🐛 Troubleshooting

### Error: "Connection failed"
```
Solusi:
1. Cek MySQL service running di XAMPP
2. Cek username/password di config/database.php
3. Cek port MySQL (default 3306)
```

### Error: "Table not found"
```
Solusi:
1. Cek apakah database_schema.sql sudah di-execute
2. Cek nama database adalah "busku_db"
3. Refresh phpMyAdmin
```

### Login error
```
Solusi:
1. Pastikan akun sudah terdaftar di tabel users
2. Cek password benar (case sensitive)
3. Cek user status = 'active'
```

### Session timeout
```
Solusi:
1. Session default 24 jam
2. Ubah di config/database.php line: SESSION_TIMEOUT
3. User harus login ulang setelah timeout
```

---

## 📊 Database Tables Overview

### users
Menyimpan semua pengguna (regular user, admin, driver)
- **Fields:** id, email, password, full_name, phone, role, status
- **Roles:** user, admin, driver

### schedules
Jadwal keberangkatan bus
- **Fields:** id, bus_id, route_id, departure_date, departure_time, price_*

### bookings
Pemesanan tiket oleh user
- **Fields:** id, user_id, schedule_id, booking_code, total_price, status

### sessions
Session management & token storage
- **Fields:** id, user_id, session_token, expires_at

Lihat `database_schema.sql` untuk 12 tabel lainnya.

---

## 🚀 Next Steps

Setelah setup lengkap:

1. ✅ Jalankan XAMPP & buat database
2. ✅ Test login/register
3. ✅ Test API endpoints
4. ✅ Integrasikan dengan frontend
5. 📝 Customize design sesuai kebutuhan
6. 💳 Integrasi payment gateway
7. 📧 Setup email notifications
8. 📱 Buat mobile app API

---

## 📞 Support & Resources

- **Dokumentasi Backend:** `backend/README.md`
- **Setup Guide:** `backend/SETUP.md`
- **API Reference:** `backend/INTEGRATION_GUIDE.md`
- **SQL Schema:** `backend/database_schema.sql`
- **Test Data:** `backend/sample_data.sql`

---

## ✨ Fitur Backend Tersedia

### Authentication
- ✓ Register dengan email & password
- ✓ Login dengan session token
- ✓ Logout dengan cleanup
- ✓ Password hashing (bcrypt)
- ✓ Session validation

### User Management
- ✓ User registration
- ✓ User profile
- ✓ Role-based access (user, admin, driver)
- ✓ Account activation/suspension

### Ticket Booking
- ✓ Search routes & schedules
- ✓ Create booking dengan seat selection
- ✓ Get user bookings
- ✓ Booking code generation
- ✓ Seat availability tracking

### Admin Features
- ✓ Dashboard dengan statistik
- ✓ User management (akan dikembangkan)
- ✓ Operator management (akan dikembangkan)
- ✓ Booking management (akan dikembangkan)
- ✓ Route management (akan dikembangkan)

### Driver Features
- ✓ Dashboard dengan info driver
- ✓ View schedule (akan dikembangkan)
- ✓ View passengers (akan dikembangkan)
- ✓ Track earnings (akan dikembangkan)

---

**🎉 Setup Lengkap & Siap Digunakan!**

Jika ada pertanyaan, baca dokumentasi di folder `backend/` atau hubungi developer.

**Created:** 14 Mei 2026
**Status:** MVP Ready for Testing
**Version:** 1.0
