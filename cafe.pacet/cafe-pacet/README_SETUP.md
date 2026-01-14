# ☕ Cafe POS & Ordering System

Sistem POS dan ordering untuk kafe yang lengkap dengan fitur admin dan user.

## ✨ Fitur Utama

✅ **Admin**
- Dashboard dengan statistik real-time
- CRUD Produk (nama, kategori, harga, stok, foto)
- CRUD Kategori
- Kelola Order & Update Status

✅ **User**
- Browse produk dengan filter kategori
- Keranjang belanja
- Checkout otomatis
- Bukti transaksi
- Riwayat pesanan

✅ **Database**
- MySQL dengan 6 tabel relasi
- Cascade delete
- Unique constraints
- Enum status

---

## 🚀 Quick Setup

### 1. Clone & Install
```bash
cd cafe-pos
composer install
npm install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database (Update .env)
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cafe_pos
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Run Migrations & Seeder
```bash
php artisan migrate --seed
php artisan storage:link
```

### 5. Start Server
```bash
php artisan serve
```

**URL:** `http://localhost:8000`

---

## 👤 Login Credentials

### Admin
- Email: `admin@cafe.com`
- Password: `admin123`

### Test User (From Seeder)
- Email: `user` + random email dari factory
- Password: `password`

---

## 📁 File Penting

| File | Keterangan |
|------|-----------|
| `app/Models/*` | 6 Models dengan relasi |
| `app/Http/Controllers/*` | 6 Controllers |
| `app/Http/Middleware/*` | IsAdmin, IsUser middleware |
| `database/migrations/*` | 6 Migrations |
| `database/seeders/DatabaseSeeder.php` | Dummy data (5 users, 20+ produk) |
| `routes/web.php` | Semua routes |
| `resources/views/` | Blade templates |
| `bootstrap/app.php` | Middleware registration |

---

## 🎯 Test Checklist

- [ ] Admin login → Dashboard
- [ ] Tambah kategori → Tambah produk → Upload foto
- [ ] Edit & hapus produk
- [ ] Register user baru
- [ ] User browse produk & filter
- [ ] Tambah ke keranjang → Checkout
- [ ] Lihat bukti transaksi
- [ ] Admin lihat order & update status

---

## 📊 Database Schema

```
Users
├── id, name, email, password, is_admin

Categories
├── id, name, description

Products
├── id, name, category_id (FK), price, stock, image, description

Carts
├── id, user_id (FK), product_id (FK), quantity
└── unique(user_id, product_id)

Orders
├── id, user_id (FK), total_price, status (enum)

OrderItems
├── id, order_id (FK), product_id (FK), quantity, price
```

---

## 🛠️ Tech Stack

- **Backend:** Laravel 11
- **Database:** MySQL
- **Frontend:** Blade Template + Bootstrap 5
- **Upload:** Laravel Storage
- **Auth:** Laravel Built-in

---

**Dokumentasi Lengkap:** Baca file `DOKUMENTASI.md`
