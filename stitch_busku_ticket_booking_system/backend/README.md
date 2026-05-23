# BusKu Backend System
Sistem backend untuk aplikasi pemesanan tiket bus menggunakan PHP, MySQL, dan session authentication.

## 🚀 Quick Start

### 1. Setup Database
```bash
# Buka phpMyAdmin
http://localhost/phpmyadmin

# Import database schema dari:
# backend/database_schema.sql
```

### 2. Jalankan XAMPP
```
- Apache: Start
- MySQL: Start
```

### 3. Akses Aplikasi
```
Homepage: http://localhost/stitch_busku_ticket_booking_system/beranda_busku/code.html
Login: http://localhost/stitch_busku_ticket_booking_system/backend/auth/login.php
```

---

## 📂 Struktur Folder

```
backend/
├── config/
│   ├── database.php       # Konfigurasi koneksi MySQL
│   ├── helpers.php        # Fungsi utility
│   └── session.php        # Session middleware
├── auth/
│   ├── login.php          # Halaman login
│   ├── register.php       # Halaman registrasi
│   └── logout.php         # Logout logic
├── api/
│   ├── get_routes.php     # Search rute & jadwal
│   ├── create_booking.php # Buat pemesanan
│   └── get_user_bookings.php # Lihat pesanan user
├── admin/
│   ├── dashboard.php      # Admin dashboard
│   ├── users.php          # Kelola users
│   ├── operators.php      # Kelola operator bus
│   ├── bookings.php       # Kelola bookings
│   └── routes.php         # Kelola rute
├── driver/
│   ├── dashboard.php      # Driver dashboard
│   ├── schedules.php      # Lihat jadwal
│   ├── passengers.php     # Lihat penumpang
│   └── earnings.php       # Lihat penghasilan
├── database_schema.sql    # SQL schema
├── SETUP.md              # Setup instructions
└── INTEGRATION_GUIDE.md  # Frontend integration
```

---

## 🔑 Default Credentials

### Admin
- Email: `admin@busku.com`
- Password: `admin123`

### Driver
- Email: `driver1@busku.com`
- Password: `driver123`

> **Catatan:** Akun ini harus dibuat melalui SQL sesuai SETUP.md

---

## 📊 Database Tables

| Table | Purpose |
|-------|---------|
| `users` | Semua pengguna (user, admin, driver) |
| `bus_operators` | Perusahaan bus |
| `routes` | Rute perjalanan |
| `buses` | Data bus |
| `schedules` | Jadwal keberangkatan |
| `bookings` | Pemesanan tiket |
| `drivers` | Data pengemudi |
| `admins` | Data admin |
| `sessions` | Session management |
| `payments` | Data pembayaran |

---

## 🔐 Authentication Flow

```
1. User login di /backend/auth/login.php
2. Password di-verify dengan bcrypt
3. Session dibuat & disimpan di database
4. Session token di-set di cookie
5. Redirect ke halaman tujuan atau homepage
6. Setiap request, session di-validate
7. Logout menghapus session & cookie
```

---

## 🔗 API Endpoints

### Public
- `GET` `/api/get_routes.php` - Search rute

### Protected (Memerlukan Login)
- `POST` `/api/create_booking.php` - Buat pemesanan
- `GET` `/api/get_user_bookings.php` - Lihat pesanan

### Admin Only
- `GET` `/admin/dashboard.php` - Admin dashboard
- `GET` `/admin/users.php` - Manage users
- `GET` `/admin/bookings.php` - Manage bookings

### Driver Only
- `GET` `/driver/dashboard.php` - Driver dashboard
- `GET` `/driver/schedules.php` - My schedules

---

## 🛠️ Configuration

Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // XAMPP default: kosong
define('DB_NAME', 'busku_db');
define('SESSION_TIMEOUT', 86400); // 24 hours
```

---

## 📝 Helper Functions

```php
// Auth
isLoggedIn()          // Check if user logged in
getCurrentUser($conn) // Get current user info
hasRole($role)        // Check user role
requireLogin()        // Redirect if not logged in

// Validation
validateEmail($email)
validatePhone($phone)
hashPassword($password)
verifyPassword($password, $hash)

// Utility
generateToken()
generateBookingCode()
formatRupiah($amount)
sanitize($input)
jsonResponse($success, $message, $data, $code)
```

---

## 🐛 Troubleshooting

### Database Connection Error
```
Solution:
1. Pastikan MySQL service running
2. Cek username/password di config/database.php
3. Cek port MySQL (default: 3306)
```

### Login Page Blank
```
Solution:
1. Cek syntax PHP (no parse errors)
2. Refresh browser
3. Cek browser console (F12)
```

### Session Tidak Bekerja
```
Solution:
1. Pastikan cookie enabled di browser
2. Cek tabel sessions di database
3. Check session timeout di config
```

### Booking API Error
```
Solution:
1. Pastikan user sudah login
2. Cek format request body
3. Cek schedule_id valid di database
```

---

## 🔒 Security Features

✅ Password hashing dengan bcrypt
✅ Session token validation
✅ SQL injection prevention (prepared statements)
✅ XSS protection (htmlspecialchars)
✅ CSRF token ready (untuk implementasi berikutnya)
✅ Role-based access control
✅ Secure HTTP-only cookies

---

## 📈 Fitur yang Akan Datang

- [ ] Payment gateway integration
- [ ] Email notifications
- [ ] SMS booking confirmation
- [ ] Review & rating system
- [ ] Advanced analytics
- [ ] Multi-language support
- [ ] Mobile app API

---

## 📞 Support

Untuk bantuan lebih lanjut, lihat:
- `SETUP.md` - Panduan setup awal
- `INTEGRATION_GUIDE.md` - Integrasi frontend

---

**Version:** 1.0
**Status:** MVP Complete
**Created:** 2026-05-14
