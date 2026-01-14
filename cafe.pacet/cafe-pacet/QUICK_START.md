# 🚀 QUICK START GUIDE

## ⚡ Setup dalam 5 Menit

### 1. Clone & Install (1 menit)
```bash
# Masuk folder project
cd cafe-pos

# Install PHP dependencies
composer install

# Install JS dependencies (optional)
npm install
```

### 2. Environment Setup (1 menit)
```bash
# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate
```

### 3. Database Config (30 detik)
Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cafe_pos
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Database & Seeder (1.5 menit)
```bash
# Run migrations
php artisan migrate

# Seed dummy data
php artisan db:seed

# Setup storage link untuk gambar
php artisan storage:link
```

### 5. Run Application (30 detik)
```bash
php artisan serve
```

**Akses:** `http://localhost:8000`

---

## 🔑 Login Credentials

### Admin
```
Email:    admin@cafe.com
Password: admin123
```

### Test User (dibuat otomatis)
```
Email:    user@example.com (cek di database)
Password: password
```

---

## 🎯 Quick Test Routes

| Role | URL | Aksi |
|------|-----|------|
| Admin | `http://localhost:8000/admin/dashboard` | Dashboard admin |
| Admin | `http://localhost:8000/admin/products` | Kelola produk |
| Admin | `http://localhost:8000/admin/categories` | Kelola kategori |
| Admin | `http://localhost:8000/admin/orders` | Kelola order |
| User | `http://localhost:8000/` | Toko |
| User | `http://localhost:8000/cart` | Keranjang |
| User | `http://localhost:8000/orders/history` | Riwayat pesanan |

---

## 📁 File Structure Reference

```
app/
├── Models/
│   ├── User.php          ← User + is_admin
│   ├── Category.php      ← Kategori produk
│   ├── Product.php       ← Menu kafe
│   ├── Cart.php          ← Keranjang temporary
│   ├── Order.php         ← Transaksi
│   └── OrderItem.php     ← Detail item order

├── Http/Controllers/
│   ├── AdminController.php      ← Dashboard
│   ├── ProductController.php    ← CRUD produk
│   ├── CategoryController.php   ← CRUD kategori
│   ├── CartController.php       ← Keranjang
│   ├── OrderController.php      ← Transaksi & checkout
│   └── HomeController.php       ← Toko user

└── Http/Middleware/
    ├── IsAdmin.php        ← Check admin role
    └── IsUser.php         ← Check user role

database/
├── migrations/
│   ├── *_create_users_table.php       (+ is_admin)
│   ├── *_create_categories_table.php
│   ├── *_create_products_table.php
│   ├── *_create_carts_table.php
│   ├── *_create_orders_table.php
│   └── *_create_order_items_table.php

└── seeders/
    └── DatabaseSeeder.php ← 1 admin + 5 users + 20+ produk

resources/views/
├── layouts/
│   └── app.blade.php           ← Master layout

├── admin/
│   ├── dashboard.blade.php
│   ├── products/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── categories/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   └── orders/
│       └── index.blade.php

└── shop/
    ├── index.blade.php         ← Toko
    ├── cart/
    │   └── index.blade.php
    └── orders/
        ├── receipt.blade.php   ← Bukti transaksi
        └── history.blade.php   ← Riwayat pesanan

routes/
└── web.php                     ← Semua routes

bootstrap/
└── app.php                     ← Middleware aliases
```

---

## 🔧 Common Commands

```bash
# Development
php artisan serve                      # Run app

# Database
php artisan migrate                    # Run migrations
php artisan migrate:fresh --seed       # Reset + seed
php artisan migrate:rollback           # Undo migration
php artisan db:seed                    # Run seeders

# Cache
php artisan cache:clear                # Clear cache
php artisan route:clear                # Clear route cache
php artisan view:clear                 # Clear view cache
php artisan config:clear               # Clear config cache

# Debug
php artisan tinker                     # Interactive shell
php artisan route:list                 # List all routes
php artisan make:migration xxx         # Create migration
php artisan make:model xxx             # Create model
php artisan make:controller xxx        # Create controller

# Storage
php artisan storage:link               # Link storage
```

---

## 🧪 Quick Test Checklist

### Admin
1. Login dengan admin@cafe.com / admin123
2. Klik "Dashboard" → lihat stats
3. Klik "Produk" → "Tambah Produk"
4. Isi form & upload gambar → Simpan
5. Edit produk → Ubah harga → Simpan
6. Hapus produk
7. Klik "Order" → lihat daftar order
8. Ubah status order dropdown

### User
1. Logout (jika sudah admin)
2. Register akun baru
3. Login dengan akun baru
4. Browse produk → Pilih kategori
5. Klik "Ke Keranjang" pada 2-3 produk
6. Klik "🛒 Keranjang" di navbar
7. Ubah qty → Checkout
8. Lihat bukti transaksi
9. Klik "Pesanan Saya" → lihat riwayat

---

## 🐛 Quick Troubleshooting

### Gambar tidak bisa diupload
```bash
php artisan storage:link
```

### Route tidak ketemu / 404
```bash
php artisan route:clear
php artisan cache:clear
```

### Database error
```bash
php artisan migrate:fresh --seed
```

### Middleware tidak jalan
- Cek `bootstrap/app.php` - alias terdaftar?
- Cek `routes/web.php` - middleware ada di group?

### Relasi tidak jalan
```php
// Pastikan relation defined di model
// Gunakan with() untuk eager load
Product::with('category')->get()
```

---

## 📚 Full Documentation

- `DOKUMENTASI.md` - Dokumentasi lengkap
- `DATABASE_SCHEMA.md` - ER Diagram & schema
- `FILE_SUMMARY.md` - Summary setiap file
- `CODE_SNIPPETS.md` - Code reference
- `CHECKLIST.md` - Testing & debugging

---

## 🚀 Next Steps

### Untuk Development
1. Baca `FILE_SUMMARY.md` - pahami struktur
2. Baca `CODE_SNIPPETS.md` - referensi coding
3. Baca `DATABASE_SCHEMA.md` - pahami relasi DB

### Untuk Customization
1. Edit `app/Models/*` - tambah field/relasi
2. Edit `app/Http/Controllers/*` - tambah logic
3. Edit `resources/views/*` - ubah UI
4. Edit `database/migrations/*` - ubah schema
5. Edit `database/seeders/*` - ubah dummy data

### Untuk Production
1. Ikuti `CHECKLIST.md` pre-production
2. Setup environment variables
3. Setup SSL certificate
4. Setup backups
5. Setup monitoring

---

## 💡 Tips & Tricks

### Update multiple at once
```php
Product::where('stock', 0)->update(['status' => 'discontinued']);
```

### Clear specific cache
```bash
php artisan cache:clear --tags=products
```

### Debug query
```php
DB::enableQueryLog();
// queries here
dd(DB::getQueryLog());
```

### Test email without sending
```env
MAIL_DRIVER=log
```

### Use faker untuk mock data
```php
User::factory(100)->create();
```

---

## 🎓 Learning Resources

- Laravel docs: https://laravel.com/docs
- Blade templates: https://laravel.com/docs/blade
- Eloquent ORM: https://laravel.com/docs/eloquent
- Migrations: https://laravel.com/docs/migrations
- Authentication: https://laravel.com/docs/authentication

---

## ✅ You're Ready!

Sekarang aplikasi sudah siap untuk:
- ✅ Development
- ✅ Testing
- ✅ Customization
- ✅ Deployment

**Happy Coding! 🚀**
