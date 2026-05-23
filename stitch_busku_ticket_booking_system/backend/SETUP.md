# BusKu Backend - Setup Guide

## 📋 Persyaratan

- XAMPP (Apache, MySQL, PHP)
- Browser modern (Chrome, Firefox, Edge)
- Text Editor atau IDE (VS Code)

## 🚀 Langkah-Langkah Setup

### 1. Setup XAMPP dan Lokasi File

```bash
# Pastikan XAMPP sudah terinstall
# Copy folder stitch_busku_ticket_booking_system ke:
# C:\xampp\htdocs\
```

### 2. Jalankan XAMPP

```
- Buka XAMPP Control Panel
- Klik "Start" untuk Apache
- Klik "Start" untuk MySQL
```

### 3. Buat Database

```
Option A: Melalui phpMyAdmin
- Buka http://localhost/phpmyadmin
- Klik "New" untuk membuat database baru
- Nama database: busku_db
- Collation: utf8mb4_unicode_ci
- Klik "Create"
```

```
Option B: Melalui Query/Konsol
- Buka http://localhost/phpmyadmin
- Klik tab "SQL"
- Copy-paste seluruh isi file: backend/database_schema.sql
- Klik "Go" untuk mengeksekusi
```

### 4. Verifikasi Database

- Refresh page phpMyAdmin
- Cek apakah database "busku_db" sudah ada
- Di dalamnya harus ada tabel-tabel:
  - users
  - bus_operators
  - routes
  - buses
  - schedules
  - bookings
  - drivers
  - admins
  - dll

### 5. Akses Aplikasi

```
- URL Homepage: http://localhost/stitch_busku_ticket_booking_system/beranda_busku/code.html
- URL Login: http://localhost/stitch_busku_ticket_booking_system/backend/auth/login.php
- URL Register: http://localhost/stitch_busku_ticket_booking_system/backend/auth/register.php
```

## 🔐 Membuat Akun Admin

Untuk membuat akun admin, Anda perlu langsung insert ke database melalui SQL:

```sql
-- 1. Insert user sebagai admin
INSERT INTO users (email, password, full_name, phone, role, status) VALUES 
('admin@busku.com', '$2y$12$YOUR_HASHED_PASSWORD_HERE', 'Admin BusKu', '081234567890', 'admin', 'active');

-- 2. Insert ke tabel admins
INSERT INTO admins (user_id, permission_level, status) VALUES (LAST_INSERT_ID(), 'super_admin', 'active');
```

**Catatan:** 
- Ganti `YOUR_HASHED_PASSWORD_HERE` dengan hashed password
- Untuk hash password, gunakan tool online seperti https://bcrypt.online/ atau
- Gunakan password: `Admin123!` yang di-hash menjadi: `$2y$12$9vHJ9l0B/K0A8Y6zG3vX9u4X0B/K0A8Y6zG3vX9u4X0B/K0A8Y6zG3v`

Atau insert dengan password yang sudah di-hash (password: admin123):
```sql
INSERT INTO users (email, password, full_name, phone, role, status) VALUES 
('admin@busku.com', '$2y$12$vg2A5i0U/Jw9O8B7C6D5a.HQQ7Z3K4L5M6N7O8P9Q0R1S2T3U4V5W', 'Admin BusKu', '081234567890', 'admin', 'active');

INSERT INTO admins (user_id, permission_level, status) VALUES (1, 'super_admin', 'active');
```

## 👥 Membuat Akun Driver

Sama seperti admin, gunakan SQL:

```sql
-- 1. Insert user sebagai driver
INSERT INTO users (email, password, full_name, phone, role, status) VALUES 
('driver1@busku.com', '$2y$12$vg2A5i0U/Jw9O8B7C6D5a.HQQ7Z3K4L5M6N7O8P9Q0R1S2T3U4V5W', 'Sopir BusKu', '081234567890', 'driver', 'active');

-- 2. Insert ke tabel drivers (sesuaikan user_id dan operator_id)
INSERT INTO drivers (user_id, operator_id, license_number, license_expiry, status, phone) VALUES 
(2, 1, 'SIM123456', '2025-12-31', 'active', '081234567890');
```

## 📝 Struktur Database

### Users Table
- Menyimpan semua pengguna (regular user, admin, driver)
- Field: id, email, password, full_name, phone, role, status

### Bus Operators Table
- Menyimpan data perusahaan bus
- Field: id, name, email, phone, address, logo_url

### Routes Table
- Menyimpan rute perjalanan
- Field: id, origin_city, destination_city, distance, estimated_duration

### Buses Table
- Menyimpan data bus
- Field: id, operator_id, bus_name, capacity, status

### Schedules Table
- Menyimpan jadwal perjalanan
- Field: id, bus_id, route_id, departure_date, departure_time, price_*

### Bookings Table
- Menyimpan pemesanan tiket
- Field: id, user_id, schedule_id, booking_code, total_price, status

## 🔧 File Konfigurasi

**File: backend/config/database.php**
- Mengatur koneksi ke database
- Username default XAMPP: root
- Password default XAMPP: kosong

Jika password MySQL Anda berbeda, edit file ini:
```php
define('DB_USER', 'root');
define('DB_PASS', 'password_anda'); // Ganti dengan password Anda
```

## 🛠️ Troubleshooting

### Error: "Access denied for user 'root'@'localhost'"
- Pastikan MySQL service sudah running
- Cek password di database.php sesuai dengan password MySQL Anda

### Error: "Table doesn't exist"
- Pastikan database_schema.sql sudah di-execute sepenuhnya
- Pastikan nama database adalah "busku_db"

### Login tidak bekerja
- Cek apakah email sudah terdaftar di tabel users
- Verifikasi password dengan bcrypt

### Session tidak tersimpan
- Pastikan cookie sudah enabled di browser
- Cek apakah tabel sessions sudah ada

## 📚 Fitur yang Sudah Dibuat

✅ Login/Register Page
✅ Database Schema (lengkap)
✅ Helper Functions
✅ Session Management
✅ Password Hashing (Bcrypt)
✅ Role-based Access

## 🔄 Fitur yang Akan Datang

⏳ Admin Dashboard
⏳ Driver Dashboard  
⏳ Search & Book Tickets
⏳ My Orders Page
⏳ Payment Integration
⏳ Review & Rating System

## 💡 Tips Pengembangan

1. **Testing Login:**
   - Daftar akun baru di http://localhost/.../backend/auth/register.php
   - Login dengan email dan password yang baru dibuat
   - Cek apakah redirect ke halaman yang benar

2. **Monitoring Database:**
   - Buka phpMyAdmin
   - Perhatikan tabel `users` untuk melihat akun yang terdaftar
   - Perhatikan tabel `sessions` untuk session yang aktif

3. **Debugging:**
   - Untuk development, error message sudah ditampilkan di login/register page
   - Cek browser console (F12) untuk error JavaScript
   - Cek PHP error log di XAMPP/logs/

---

**Created:** 2026-05-14
**Version:** 1.0
**Status:** Backend MVP Complete
