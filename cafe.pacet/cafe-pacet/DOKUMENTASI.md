# Cafe POS & Ordering System - Dokumentasi Lengkap

## 📋 Daftar Isi
1. [Struktur Database](#struktur-database)
2. [Models & Relasi](#models--relasi)
3. [Controllers](#controllers)
4. [Routes](#routes)
5. [Views](#views)
6. [Cara Setup](#cara-setup)
7. [Fitur Utama](#fitur-utama)
8. [Testing](#testing)

---

## 🗄️ Struktur Database

### Tabel Users
```sql
CREATE TABLE users (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    is_admin BOOLEAN DEFAULT false,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
)
```
**Keterangan:** Menyimpan data pengguna dengan flag admin

---

### Tabel Categories
```sql
CREATE TABLE categories (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255) UNIQUE,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
)
```
**Keterangan:** Menyimpan kategori produk seperti Kopi, Teh, Makanan, dll

---

### Tabel Products
```sql
CREATE TABLE products (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255),
    category_id BIGINT FOREIGN KEY (references categories),
    price DECIMAL(10,2),
    stock INTEGER,
    image VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
)
```
**Keterangan:** Menu kafe dengan harga dan stok

---

### Tabel Carts
```sql
CREATE TABLE carts (
    id BIGINT PRIMARY KEY,
    user_id BIGINT FOREIGN KEY,
    product_id BIGINT FOREIGN KEY,
    quantity INTEGER,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    UNIQUE(user_id, product_id)
)
```
**Keterangan:** Keranjang belanja user (quantity produk di keranjang)

---

### Tabel Orders
```sql
CREATE TABLE orders (
    id BIGINT PRIMARY KEY,
    user_id BIGINT FOREIGN KEY,
    total_price DECIMAL(10,2),
    status ENUM('pending', 'completed', 'cancelled'),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
)
```
**Keterangan:** Riwayat transaksi/pesanan

---

### Tabel Order Items
```sql
CREATE TABLE order_items (
    id BIGINT PRIMARY KEY,
    order_id BIGINT FOREIGN KEY,
    product_id BIGINT FOREIGN KEY,
    quantity INTEGER,
    price DECIMAL(10,2),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
)
```
**Keterangan:** Detail produk dalam setiap order

---

## 📦 Models & Relasi

### Model User
- **Relasi:** 
  - `hasMany(Order)` - Satu user bisa memiliki banyak order
  - `hasMany(Cart)` - Satu user bisa memiliki banyak item di keranjang
- **Atribut:** name, email, password, is_admin

### Model Category
- **Relasi:** `hasMany(Product)` - Satu kategori punya banyak produk
- **Atribut:** name, description

### Model Product
- **Relasi:**
  - `belongsTo(Category)` - Produk milik satu kategori
  - `hasMany(OrderItem)` - Produk bisa ada di banyak order
  - `hasMany(Cart)` - Produk bisa ada di banyak keranjang user
- **Atribut:** name, category_id, price, stock, image, description

### Model Order
- **Relasi:**
  - `belongsTo(User)` - Order milik satu user
  - `hasMany(OrderItem)` - Order memiliki banyak order items
- **Atribut:** user_id, total_price, status

### Model OrderItem
- **Relasi:**
  - `belongsTo(Order)` - OrderItem milik satu order
  - `belongsTo(Product)` - OrderItem mengacu ke satu produk
- **Atribut:** order_id, product_id, quantity, price

### Model Cart
- **Relasi:**
  - `belongsTo(User)` - Cart milik satu user
  - `belongsTo(Product)` - Cart mengacu ke satu produk
- **Atribut:** user_id, product_id, quantity

---

## 🎮 Controllers

### AdminController
**Method:** `dashboard()`
- Menampilkan statistik admin (total produk, kategori, order, revenue)
- Menampilkan recent orders

### ProductController
**Methods:**
- `index()` - Tampilkan daftar produk (admin)
- `create()` - Form tambah produk
- `store()` - Simpan produk baru
- `edit()` - Form edit produk
- `update()` - Update produk
- `destroy()` - Hapus produk

### CategoryController
**Methods:**
- `index()` - Daftar kategori
- `create()` - Form tambah kategori
- `store()` - Simpan kategori
- `edit()` - Form edit kategori
- `update()` - Update kategori
- `destroy()` - Hapus kategori

### CartController
**Methods:**
- `index()` - Tampilkan keranjang
- `add()` - Tambah produk ke keranjang
- `update()` - Update jumlah item di keranjang
- `remove()` - Hapus item dari keranjang

### OrderController
**Methods:**
- `index()` - Daftar semua order (admin)
- `checkout()` - Proses checkout & buat order
- `receipt()` - Tampilkan bukti transaksi
- `history()` - Riwayat order user
- `updateStatus()` - Update status order (admin)

### HomeController
**Methods:**
- `index()` - Tampilkan toko dengan daftar produk
- `filterByCategory()` - Filter produk berdasarkan kategori

---

## 🛣️ Routes

### Public Routes
- `GET /` - Halaman toko
- `GET /category/{category}` - Filter kategori

### Auth Routes
- `GET/POST /login` - Login
- `GET/POST /register` - Register
- `POST /logout` - Logout

### User Routes (Protected by middleware 'user')
- `GET /cart` - Lihat keranjang
- `POST /cart/add/{product}` - Tambah ke keranjang
- `PUT /cart/{cart}` - Update keranjang
- `DELETE /cart/{cart}` - Hapus dari keranjang
- `POST /checkout` - Proses checkout
- `GET /orders/receipt/{order}` - Bukti transaksi
- `GET /orders/history` - Riwayat pesanan

### Admin Routes (Protected by middleware 'admin')
- `GET /admin/dashboard` - Dashboard admin
- `GET/POST /admin/products` - CRUD produk
- `GET/POST /admin/categories` - CRUD kategori
- `GET /admin/orders` - Daftar order
- `PUT /admin/orders/{order}/status` - Update status

---

## 👁️ Views

### Admin Views
- `admin/dashboard.blade.php` - Dashboard dengan statistik
- `admin/products/index.blade.php` - Daftar produk
- `admin/products/create.blade.php` - Form tambah produk
- `admin/products/edit.blade.php` - Form edit produk
- `admin/categories/index.blade.php` - Daftar kategori
- `admin/categories/create.blade.php` - Form tambah kategori
- `admin/categories/edit.blade.php` - Form edit kategori
- `admin/orders/index.blade.php` - Daftar order & update status

### User/Shop Views
- `shop/index.blade.php` - Halaman toko & produk
- `shop/cart/index.blade.php` - Halaman keranjang
- `shop/orders/receipt.blade.php` - Bukti transaksi
- `shop/orders/history.blade.php` - Riwayat pesanan

### Layout
- `layouts/app.blade.php` - Layout utama (navbar, alert, footer)

---

## 🚀 Cara Setup

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Configuration
Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cafe_pos
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migration & Seeding
```bash
php artisan migrate
php artisan db:seed
```

### 5. Storage Link (untuk upload gambar)
```bash
php artisan storage:link
```

### 6. Run Application
```bash
php artisan serve
```

Akses: `http://localhost:8000`

### Login Credentials
**Admin:**
- Email: `admin@cafe.com`
- Password: `admin123`

**Regular User:**
- Email: Lihat di database (dibuat dengan factory)
- Password: `password`

---

## ⭐ Fitur Utama

### 1. Login & Register
- Registrasi user baru dengan role user biasa
- Login dengan email & password
- Admin hanya bisa dibuat manual di database

### 2. Dashboard Admin
- Statistik total produk, kategori, order, revenue
- Recent orders terbaru
- Menu cepat untuk akses fitur

### 3. Manajemen Produk (CRUD)
- Tambah produk dengan nama, kategori, harga, stok, foto
- Edit produk existing
- Hapus produk
- Upload gambar produk

### 4. Manajemen Kategori
- CRUD kategori produk
- Validasi: tidak bisa menghapus kategori yang ada produk

### 5. Halaman Toko User
- Tampilkan semua produk dengan filter kategori
- Pagination produk
- Tombol "Ke Keranjang" dengan input quantity

### 6. Keranjang Belanja
- Tambah produk ke keranjang
- Update jumlah item
- Hapus item dari keranjang
- Hitung total otomatis

### 7. Checkout & Transaksi
- Proses checkout dari keranjang
- Buat order dengan detail items
- Kurangi stok produk otomatis
- Generate bukti transaksi dengan nomor order

### 8. Riwayat Order User
- User bisa lihat semua pesanan mereka
- Lihat status order (pending/completed/cancelled)
- Detail items dalam order

### 9. Kelola Order Admin
- Admin lihat semua order dari semua user
- Update status order
- Lihat detail order

---

## ✅ Testing

### Test Alur Admin
```
1. Login sebagai admin@cafe.com / admin123
2. Dashboard → Lihat statistik
3. Produk → Tambah kategori baru
4. Produk → Tambah produk dengan foto
5. Produk → Edit produk
6. Produk → Hapus produk
7. Order → Lihat daftar order
```

### Test Alur User
```
1. Register akun baru
2. Login dengan akun baru
3. Pilih kategori di halaman toko
4. Tambah produk ke keranjang (1-2 produk)
5. Lihat keranjang → Update quantity
6. Checkout
7. Lihat bukti transaksi
8. Pesanan Saya → Lihat riwayat order
```

### Test Data Seeder
Sudah ada 5 user + 1 admin dengan 20+ produk dari 5 kategori yang dibuat otomatis saat seeding.

---

## 📁 Struktur Folder Akhir

```
cafe-pos/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   ├── ProductController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── CartController.php
│   │   │   ├── OrderController.php
│   │   │   └── HomeController.php
│   │   └── Middleware/
│   │       ├── IsAdmin.php
│   │       └── IsUser.php
│   └── Models/
│       ├── User.php (+ relasi)
│       ├── Product.php
│       ├── Category.php
│       ├── Cart.php
│       ├── Order.php
│       └── OrderItem.php
├── database/
│   ├── migrations/
│   │   ├── *_create_users_table.php (+ is_admin)
│   │   ├── *_create_categories_table.php
│   │   ├── *_create_products_table.php
│   │   ├── *_create_carts_table.php
│   │   ├── *_create_orders_table.php
│   │   └── *_create_order_items_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── products/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   └── edit.blade.php
│   │   ├── categories/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   └── edit.blade.php
│   │   └── orders/
│   │       └── index.blade.php
│   └── shop/
│       ├── index.blade.php
│       ├── cart/
│       │   └── index.blade.php
│       └── orders/
│           ├── receipt.blade.php
│           └── history.blade.php
├── routes/
│   └── web.php (all routes)
├── bootstrap/
│   └── app.php (middleware aliases)
└── storage/
    ├── app/
    │   └── public/ (gambar produk)
    └── ...
```

---

## 🎯 Fitur Bonus Implemented
✅ Middleware auth check (user vs admin)
✅ Bootstrap 5 responsive design
✅ Flash messages (success/error)
✅ Form validation
✅ Image upload & storage
✅ Pagination
✅ Relasi database yang proper
✅ Seeder dengan data dummy lengkap
✅ Modal status update

---

**Dibuat dengan ❤️ - Cafe POS System v1.0**
