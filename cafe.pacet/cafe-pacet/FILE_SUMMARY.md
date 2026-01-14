# 📋 File Summary - Cafe POS System

## 🎯 File-File Utama Yang Dibuat/Dimodifikasi

### 📦 MODELS (app/Models/)
---

#### **User.php**
```php
// Tambahan:
- is_admin field
- casts: is_admin => boolean
- relations: hasMany(Order), hasMany(Cart)
```
Menyimpan data pengguna (admin/regular user)

#### **Category.php**
```php
- fields: name, description
- relation: hasMany(Product)
```
Kategori produk (Kopi, Teh, Makanan, dll)

#### **Product.php**
```php
- fields: name, category_id, price, stock, image, description
- relations: 
  - belongsTo(Category)
  - hasMany(OrderItem)
  - hasMany(Cart)
```
Menu kafe dengan relasi kategori

#### **Cart.php**
```php
- fields: user_id, product_id, quantity
- relations: belongsTo(User), belongsTo(Product)
```
Keranjang belanja user (temporary)

#### **Order.php**
```php
- fields: user_id, total_price, status(enum)
- relations: belongsTo(User), hasMany(OrderItem)
```
Riwayat transaksi

#### **OrderItem.php**
```php
- fields: order_id, product_id, quantity, price
- relations: belongsTo(Order), belongsTo(Product)
```
Detail item dalam order

---

### 🎮 CONTROLLERS (app/Http/Controllers/)
---

#### **AdminController.php**
```php
dashboard() {
  - Total produk, kategori, order, users
  - Total revenue (order completed)
  - Recent 5 orders
}
```

#### **ProductController.php**
```php
CRUD lengkap:
- index() → Tampilkan produk (paginate)
- create() → Form tambah
- store() → Validasi & simpan + upload foto
- edit() → Form edit
- update() → Update + foto baru
- destroy() → Hapus produk
```

#### **CategoryController.php**
```php
CRUD lengkap:
- index() → Kategori dengan count produk
- create/store() → Tambah kategori
- edit/update() → Edit kategori
- destroy() → Hapus jika tidak ada produk
```

#### **CartController.php**
```php
- index() → Tampilkan cart items user
- add() → Tambah/update qty di cart
- update() → Update quantity
- remove() → Hapus item
```

#### **OrderController.php**
```php
- index() → Daftar order (admin)
- checkout() → Buat order dari cart
  - Loop cart items → OrderItem
  - Kurangi stock otomatis
  - Clear cart
- receipt() → Bukti transaksi
- history() → Riwayat user
- updateStatus() → Admin update status
```

#### **HomeController.php**
```php
- index() → Toko + daftar produk (paginate)
- filterByCategory() → Filter by category
```

---

### 🔐 MIDDLEWARE (app/Http/Middleware/)
---

#### **IsAdmin.php**
```php
- Check auth()->user()->is_admin == true
- Redirect / jika tidak admin
```

#### **IsUser.php**
```php
- Check auth()->user()->is_admin == false
- Redirect / jika user adalah admin
```

---

### 🗄️ MIGRATIONS (database/migrations/)
---

#### **2026_01_09_000001_create_categories_table.php**
```sql
CREATE TABLE categories (
    id, name (unique), description
)
```

#### **2026_01_09_000002_create_products_table.php**
```sql
CREATE TABLE products (
    id, name, category_id (FK->cascade),
    price (decimal), stock (int), image, description
)
```

#### **2026_01_09_000003_create_carts_table.php**
```sql
CREATE TABLE carts (
    id, user_id (FK), product_id (FK), quantity,
    unique(user_id, product_id)
)
```

#### **2026_01_09_000004_create_orders_table.php**
```sql
CREATE TABLE orders (
    id, user_id (FK), total_price (decimal),
    status (enum: pending/completed/cancelled)
)
```

#### **2026_01_09_000005_create_order_items_table.php**
```sql
CREATE TABLE order_items (
    id, order_id (FK), product_id (FK),
    quantity, price
)
```

---

### 🌾 SEEDER (database/seeders/)
---

#### **DatabaseSeeder.php**
```php
Membuat:
1. Admin: admin@cafe.com / admin123 (is_admin=true)
2. 5 Regular users (is_admin=false)
3. 5 Categories (Kopi, Teh, Makanan, Dessert, Minuman Dingin)
4. 20+ Products dengan stok & harga
```

---

### 🛣️ ROUTES (routes/web.php)
---

```php
PUBLIC:
GET  /               → HomeController@index (toko)
GET  /category/{id}  → HomeController@filterByCategory

AUTH (sudah ada):
GET/POST /login, /register, /logout

USER (middleware: auth, user):
GET    /cart                → CartController@index
POST   /cart/add/{product}  → CartController@add
PUT    /cart/{cart}         → CartController@update
DELETE /cart/{cart}         → CartController@remove
POST   /checkout            → OrderController@checkout
GET    /orders/receipt/{id} → OrderController@receipt
GET    /orders/history      → OrderController@history

ADMIN (middleware: auth, admin, prefix: /admin):
GET  /dashboard              → AdminController@dashboard
GET/POST /products           → ProductController (index, create, store)
GET/POST /products/{id}/edit → ProductController (edit, update)
DELETE   /products/{id}      → ProductController@destroy
GET/POST /categories         → CategoryController (CRUD)
GET      /orders             → OrderController@index
PUT      /orders/{id}/status → OrderController@updateStatus
```

---

### 👁️ VIEWS (resources/views/)
---

#### **layouts/app.blade.php**
```php
- Navbar (responsive) dengan link berdasarkan role
- Alert untuk success/error
- Footer
- Bootstrap 5 CDN
- Custom CSS (coffee theme: brown colors)
```

#### **admin/dashboard.blade.php**
```html
- 4 stat cards (produk, kategori, order, users)
- 1 revenue card
- 5 recent orders table
- Quick menu buttons
```

#### **admin/products/index.blade.php**
```html
- Table dengan gambar, nama, kategori, harga, stok
- Tombol Edit & Delete
- Pagination
```

#### **admin/products/create.blade.php & edit.blade.php**
```html
Form:
- Nama, kategori (select), harga, stok, deskripsi
- File upload untuk gambar
- Edit: preview gambar lama
```

#### **admin/categories/index.blade.php**
```html
- Table: nama, jumlah produk, deskripsi
- Edit & Delete buttons
- Pagination
```

#### **admin/categories/create.blade.php & edit.blade.php**
```html
Form:
- Nama (unique), deskripsi
```

#### **admin/orders/index.blade.php**
```html
- Table: ID, pelanggan, total, status (dropdown), tanggal
- Status dropdown otomatis submit (PUT request)
- Detail link
```

#### **shop/index.blade.php**
```html
- Category filter buttons (semua + setiap kategori)
- Product grid (3 column)
- Setiap card: gambar, nama, kategori, deskripsi, harga
- Input qty + "Ke Keranjang" button
- Pagination
```

#### **shop/cart/index.blade.php**
```html
- Table: produk, harga, qty (editable), subtotal
- Hapus button untuk setiap item
- Ringkasan: subtotal, pajak, total
- Checkout & Lanjut Belanja buttons
```

#### **shop/orders/receipt.blade.php**
```html
- Success header (green)
- Order ID, tanggal, status
- Table: item, qty, harga per unit, subtotal
- Total harga
- Links: riwayat pesanan, belanja lagi
```

#### **shop/orders/history.blade.php**
```html
- Table: no pesanan, tanggal, jumlah item, total, status
- Status badge (success/warning/danger)
- Detail link per order
- Pagination
```

---

### ⚙️ BOOTSTRAP (bootstrap/app.php)
---

```php
Registrasi middleware aliases:
- 'admin' => IsAdmin::class
- 'user' => IsUser::class
```

---

## 📊 Ringkasan Struktur

| Jenis | Jumlah | File |
|------|--------|------|
| Models | 6 | User, Category, Product, Cart, Order, OrderItem |
| Controllers | 6 | Admin, Product, Category, Cart, Order, Home |
| Migrations | 6 | Categories, Products, Carts, Orders, OrderItems, Users (+is_admin) |
| Middleware | 2 | IsAdmin, IsUser |
| Views | 13 | Layout + 12 blade templates |
| Seeders | 1 | DatabaseSeeder |

---

## 🔄 Alur Aplikasi

### 🔑 Admin
```
Login (admin@cafe.com)
├── Dashboard (Lihat statistik)
├── Produk
│   ├── Tambah produk (kategori, harga, stok, foto)
│   ├── Edit produk
│   └── Hapus produk
├── Kategori
│   ├── Tambah kategori
│   ├── Edit kategori
│   └── Hapus kategori
└── Order
    ├── Lihat semua order
    └── Update status (pending/completed/cancelled)
```

### 🛒 User
```
Register/Login
├── Browse produk
│   ├── Filter kategori
│   └── Lihat detail produk
├── Keranjang
│   ├── Tambah produk (qty)
│   ├── Update quantity
│   ├── Hapus item
│   └── Checkout
├── Order
│   ├── Lihat bukti transaksi
│   └── Riwayat pesanan
```

---

## ✅ Checklist Fitur

- [x] Login & Register
- [x] Dashboard Admin dengan statistik
- [x] CRUD Kategori
- [x] CRUD Produk + Upload foto
- [x] Halaman toko user dengan filter
- [x] Keranjang belanja
- [x] Checkout & buat order
- [x] Update stok otomatis
- [x] Bukti transaksi
- [x] Riwayat pesanan user
- [x] Kelola order admin + update status
- [x] Middleware admin/user
- [x] Validasi form
- [x] Database relasi lengkap
- [x] Pagination
- [x] Blade templates responsive
- [x] Seeder dummy data

---

**Total:** 6 Models + 6 Controllers + 6 Migrations + 13 Views + 2 Middleware + 1 Seeder = **Sistem POS Lengkap! ✨**
