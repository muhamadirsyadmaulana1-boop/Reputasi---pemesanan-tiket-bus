# Invoice & Promo Integration System

## Ringkasan Fitur
Sistem pemesanan tiket sekarang menggunakan **invoice** bukan form penumpang. Semua data penumpang diambil otomatis dari profil user yang login, dan diskon diterapkan langsung pada invoice.

---

## 1. Alur Pemesanan (Flow)

### Sebelumnya (Manual Data Penumpang)
```
User click "Pesan Sekarang" → Form Input Penumpang → Input Email/Telepon → Pilih Kursi → Submit
```

### Sekarang (Invoice Otomatis)
```
User click "Pesan Sekarang" → Invoice Preview (Auto-load User Data) → [Optional] Input Kode Promo → Konfirmasi
```

---

## 2. Komponen Invoice

Modal invoice (`#bookingModal`) sekarang menampilkan:

### A. Info Penumpang (Read-Only)
- **Nama**: Diambil dari `users.full_name` (auto)
- **Email**: Diambil dari `users.email` (auto)
- **No. Telepon**: Diambil dari `users.phone` (auto)
- ✓ User tidak perlu input ulang data

### B. Detail Perjalanan
- **Rute**: Jakarta → Bandung (contoh)
- **Tanggal**: 16 Mei 2026
- **Kursi**: A1 (default - dapat diganti di modal)

### C. Kode Promo (Opsional)
- Input field untuk memasukkan kode promo
- Tombol "Terapkan" untuk validasi kode
- Pesan feedback real-time

### D. Ringkasan Harga
```
Harga Tiket:      Rp 150,000
Diskon:           -Rp 30,000  (jika ada promo)
───────────────────────────────
TOTAL PEMBAYARAN: Rp 120,000
```

---

## 3. API Endpoints

### GET `/backend/api/get_user_data.php`
Mengambil data pengguna yang login.

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "full_name": "John Doe",
    "email": "john@example.com",
    "phone": "081234567890"
  }
}
```

### POST `/backend/api/create_booking.php`
Membuat pemesanan dengan data promo.

**Request Body:**
```json
{
  "schedule_id": 1,
  "origin": "Jakarta",
  "destination": "Bandung",
  "departure_date": "2026-05-16",
  "seat_numbers": ["A1"],
  "promo_code": "STARTERPK30",
  "discount_amount": 30000
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "booking_id": 123,
    "booking_code": "BK123456",
    "total_price": 150000,
    "discount_amount": 30000,
    "final_price": 120000,
    "promo_code": "STARTERPK30"
  }
}
```

### GET `/backend/api/apply_discount.php`
Validasi dan hitung diskon promo.

**Query Parameters:**
```
?promo_code=STARTERPK30&original_price=150000
```

**Response:**
```json
{
  "success": true,
  "data": {
    "promo_code": "STARTERPK30",
    "original_price": 150000,
    "discount_amount": 30000,
    "final_price": 120000
  }
}
```

---

## 4. JavaScript Functions

### `loadUserDataForInvoice()`
Fetch data pengguna dari `get_user_data.php` dan tampilkan di invoice.

```javascript
async function loadUserDataForInvoice() {
  const response = await fetch('/stitch_busku_ticket_booking_system/backend/api/get_user_data.php');
  const result = await response.json();
  if (result.success) {
    document.getElementById('invoicePassengerName').textContent = result.data.full_name;
    // ... update email & phone
  }
}
```

### `applyPromoCodeInvoice()`
Validasi kode promo dan update harga invoice.

```javascript
async function applyPromoCodeInvoice() {
  const promoCode = document.getElementById('invoicePromoCode').value.trim();
  const totalPrice = selectedRouteForBooking.price;
  
  // Call apply_discount API
  const discountResponse = await fetch(
    `/backend/api/apply_discount.php?promo_code=${promoCode}&original_price=${totalPrice}`
  );
  const discountResult = await discountResponse.json();
  
  if (discountResult.success) {
    currentPromoDiscount = discountResult.data.discount_amount;
    updateInvoicePrices(totalPrice); // Update tampilan
  }
}
```

### `confirmInvoiceBooking()`
Submit pemesanan dengan data promo ke `create_booking.php`.

```javascript
async function confirmInvoiceBooking() {
  const payload = {
    schedule_id: selectedRouteForBooking.id,
    // ... route & seat data
    promo_code: document.getElementById('invoicePromoCode').value.trim() || null,
    discount_amount: currentPromoDiscount
  };
  
  // POST ke create_booking.php
  const response = await fetch('/backend/api/create_booking.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  });
}
```

---

## 5. Database Schema Changes

### Kolom Baru di `bookings` Table

```sql
ALTER TABLE bookings ADD COLUMN 
  promo_code VARCHAR(50) NULL AFTER payment_method,
ADD COLUMN 
  discount_amount DECIMAL(10, 2) DEFAULT 0 AFTER promo_code,
ADD COLUMN 
  final_price DECIMAL(10, 2) AFTER discount_amount;
```

**Kolom:**
- `promo_code`: Kode promo yang digunakan (nullable)
- `discount_amount`: Jumlah diskon dalam Rupiah
- `final_price`: Harga akhir setelah diskon = `total_price - discount_amount`

### Relasi dengan `user_discounts`
Ketika promo digunakan, status di `user_discounts` diubah menjadi "used":

```sql
UPDATE user_discounts 
SET status = 'used', used_at = NOW(), booking_id = ?
WHERE user_id = ? AND promo_code = ?;
```

---

## 6. Promo Codes Tersedia

| Kode | Tipe | Nilai | Max Savings | Sumber |
|------|------|-------|-------------|--------|
| STARTERPK30 | % | 30% | - | Starter Pack (Beranda) |
| REFERRAL50K | Fixed | Rp 50,000 | Rp 50,000 | Referral Program (Beranda) |

---

## 7. Frontend Changes

### Modal Invoice HTML
File: `cari_tiket_busku/code.html`

**Struktur Modal:**
```html
<div id="bookingModal" class="...">
  <div class="...">
    <!-- Header -->
    <h3>Konfirmasi Pemesanan</h3>
    
    <!-- Info Penumpang (Read-only) -->
    <div id="invoicePassengerName">-</div>
    <div id="invoicePassengerEmail">-</div>
    <div id="invoicePassengerPhone">-</div>
    
    <!-- Detail Perjalanan -->
    <div id="invoiceRouteInfo">-</div>
    <div id="invoiceRouteDate">-</div>
    <div id="invoiceSeatInfo">-</div>
    
    <!-- Promo Code Input -->
    <input id="invoicePromoCode" />
    <button onclick="applyPromoCodeInvoice()">Terapkan</button>
    
    <!-- Price Summary -->
    <div id="invoiceTotalPrice">Rp 0</div>
    <div id="invoiceDiscount">Rp 0</div>
    <div id="invoiceFinalPrice">Rp 0</div>
    
    <!-- Action Buttons -->
    <button onclick="closeBookingModal()">Batal</button>
    <button onclick="confirmInvoiceBooking()">Konfirmasi Pemesanan</button>
  </div>
</div>
```

---

## 8. Testing Checklist

- [ ] Login user, klik "Pesan Sekarang"
- [ ] Invoice terbuka dengan data pengguna auto-fill
- [ ] Input kode promo (e.g., STARTERPK30)
- [ ] Klik "Terapkan" → Diskon muncul di invoice
- [ ] Klik "Konfirmasi Pemesanan" → Booking berhasil
- [ ] Check "Pesanan Saya" → Booking tampil dengan diskon
- [ ] Database: Cek kolom `promo_code`, `discount_amount`, `final_price` terisi

---

## 9. Error Handling

### Promo Code Invalid
```
Feedback: "Kode promo tidak valid atau sudah kadaluarsa"
Action: Reset discount ke 0, harga kembali normal
```

### User Not Logged In
```
Redirect: /landing_login_busku/code.html
Message: "Anda harus login terlebih dahulu"
```

### User Data Not Found
```
Feedback: "Gagal memuat data pengguna"
Action: Tampilkan error, user dapat retry
```

---

## 10. Files Modified

1. **Frontend:**
   - `cari_tiket_busku/code.html` - Modal invoice & JavaScript functions

2. **Backend:**
   - `backend/api/create_booking.php` - Accept promo_code & discount_amount
   - `backend/api/get_user_data.php` - NEW - Return user data

3. **Database:**
   - `backend/migrations/002_add_promo_to_bookings.sql` - Migration script

---

## 11. Deployment Status ✅

- [x] Database columns added to `bookings` table
- [x] `get_user_data.php` API created
- [x] `create_booking.php` updated to handle promo
- [x] `cari_tiket_busku` modal redesigned
- [x] Files synced to `/xampp/htdocs`
- [x] Ready for testing

---

## Next Steps (Future)

1. Add seat selection UI (currently defaults to A1)
2. Implement payment gateway integration
3. Send confirmation email with invoice
4. Add promo code history in "Pesanan Saya" page
5. Admin panel to create & manage promo codes
