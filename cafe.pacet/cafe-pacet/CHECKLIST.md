# ✅ Development Checklist & Troubleshooting

## 🚀 Pre-Development Checklist

- [x] PHP 8.1+ terinstall
- [x] Composer terinstall
- [x] MySQL server running
- [x] Node.js terinstall (optional, untuk build assets)
- [x] Laravel 11 project created

---

## 📦 Setup Checklist

```bash
# 1. Install dependencies
[ ] composer install
[ ] npm install

# 2. Environment setup
[ ] cp .env.example .env
[ ] php artisan key:generate

# 3. Database config (.env)
[ ] DB_CONNECTION=mysql
[ ] DB_HOST=127.0.0.1
[ ] DB_PORT=3306
[ ] DB_DATABASE=cafe_pos
[ ] DB_USERNAME=root
[ ] DB_PASSWORD=

# 4. Run migrations & seeder
[ ] php artisan migrate --seed

# 5. Storage link (untuk gambar)
[ ] php artisan storage:link

# 6. Clear cache
[ ] php artisan cache:clear
[ ] php artisan config:cache
```

---

## 🧪 Testing Checklist

### Admin Features
- [ ] Login sebagai admin@cafe.com
- [ ] Dashboard tampil dengan statistik
  - [ ] Total produk > 0
  - [ ] Total kategori > 0
  - [ ] Recent orders list
  - [ ] Revenue calculation
  
- [ ] Kategori Management
  - [ ] Lihat list kategori dengan product count
  - [ ] Tambah kategori baru
  - [ ] Edit kategori
  - [ ] Hapus kategori (jika empty)
  - [ ] Tidak bisa hapus kategori dengan produk

- [ ] Produk Management
  - [ ] Lihat list produk
  - [ ] Tambah produk baru
    - [ ] Validasi semua field
    - [ ] Upload gambar
    - [ ] File disimpan di storage/app/public/products
  - [ ] Edit produk
    - [ ] Preview gambar lama
    - [ ] Upload gambar baru
  - [ ] Hapus produk
    - [ ] Confirmation dialog
    - [ ] Redirect dengan success message

- [ ] Order Management
  - [ ] Lihat semua order
  - [ ] Status dropdown works
  - [ ] Update status (pending → completed)
  - [ ] Lihat detail order

### User Features
- [ ] Register akun baru
- [ ] Login dengan akun baru
- [ ] Logout

- [ ] Shop/Browse
  - [ ] Lihat semua produk dengan pagination
  - [ ] Filter kategori
  - [ ] Setiap produk card tampil benar
  - [ ] Produk tanpa stok = disabled "Ke Keranjang"

- [ ] Keranjang
  - [ ] Tambah produk ke keranjang (qty > 1)
  - [ ] Cek badge count di navbar update
  - [ ] Lihat cart page
  - [ ] Update qty item
  - [ ] Hapus item
  - [ ] Total harga calculate benar
  - [ ] Empty cart state handled

- [ ] Checkout
  - [ ] Checkout dari keranjang
  - [ ] Order dibuat
  - [ ] Order items created
  - [ ] Stock berkurang otomatis
  - [ ] Cart dikosongkan

- [ ] Receipt & History
  - [ ] Lihat bukti transaksi
  - [ ] Detail items tampil benar
  - [ ] Total harga benar
  - [ ] Riwayat pesanan tampil
  - [ ] Status order tampil

---

## 🐛 Common Issues & Solutions

### Issue: File gambar tidak bisa diupload
```
❌ Error: Storage disk "public" does not exist

✅ Solution:
php artisan storage:link
```

### Issue: 404 route tidak ketemu
```
❌ Error: Route [products.index] not defined

✅ Solution:
1. Cek routes/web.php - apakah route sudah didefinisikan?
2. php artisan route:clear
3. php artisan route:cache
```

### Issue: Migration error
```
❌ Error: SQLSTATE[HY000]: General error

✅ Solution:
1. php artisan migrate:rollback
2. php artisan migrate:fresh --seed
```

### Issue: Auth middleware tidak jalan
```
❌ Error: User tidak ter-redirect dari protected route

✅ Solution:
1. Cek bootstrap/app.php - middleware alias terdaftar?
2. Cek route group - middleware name benar?
3. php artisan route:clear
```

### Issue: Relasi model error
```
❌ Error: Call to undefined method orderItems()

✅ Solution:
1. Pastikan relasi defined di model
2. Gunakan with() untuk eager loading
3. Check relasi direction (hasMany vs belongsTo)
```

### Issue: CSRF token mismatch
```
❌ Error: CSRF token mismatch

✅ Solution:
Pastikan setiap form punya:
@csrf  (untuk POST)
@method('PUT')  (untuk PUT/DELETE)
```

### Issue: Unique constraint error
```
❌ Error: UNIQUE constraint failed

✅ Solution:
Untuk edit, gunakan:
'email' => 'unique:users,email,' . $user->id

Jangan lupa tambahkan ID untuk skip current record
```

### Issue: Stok tidak berkurang
```
❌ Stok produk tetap sama setelah checkout

✅ Solution:
1. Cek OrderController checkout() - ada decrement()?
2. Cek relasi Product-OrderItem
3. Cek nomor stok sebelum-sesudah
```

---

## 🔧 Debugging Tools

### Check Database
```bash
# SSH ke MySQL
mysql -u root -p cafe_pos

# Cek data
SELECT * FROM products;
SELECT * FROM orders;
SELECT COUNT(*) FROM carts;
```

### Check Routes
```bash
php artisan route:list
# atau dengan filter
php artisan route:list --name=products
```

### Check Models
```php
// Dalam tinker
php artisan tinker

>>> $user = User::first();
>>> $user->orders;
>>> $user->orders()->get();
>>> $user->orders->sum('total_price');
```

### Check Logs
```bash
tail -f storage/logs/laravel.log
```

### Browser Tools
```
1. F12 → Network tab - cek request/response
2. F12 → Console - cek JS errors
3. F12 → Application - cek cookies/session
```

---

## 📝 Common Code Review Checklist

### Code Quality
- [ ] Tidak ada hardcoded values
- [ ] Tidak ada commented code
- [ ] Naming conventions consistent
- [ ] Indentation rapi
- [ ] No duplicate code
- [ ] Error handling implemented

### Security
- [ ] CSRF protection di semua form
- [ ] Input validation di semua controller
- [ ] SQL injection protection (gunakan Eloquent)
- [ ] Authentication check di protected routes
- [ ] Authorization check untuk resource edit/delete

### Performance
- [ ] Pagination implemented (tidak load all)
- [ ] Eager loading (.with()) digunakan
- [ ] N+1 queries avoided
- [ ] Database indexes ada
- [ ] Image optimization

### Database
- [ ] Foreign keys defined
- [ ] Unique constraints dimana perlu
- [ ] Cascade delete diterapkan
- [ ] Default values set
- [ ] No data type mismatches

### Views
- [ ] Responsive design (mobile-friendly)
- [ ] Form validation error display
- [ ] Success/error messages shown
- [ ] Loading states handled
- [ ] Accessibility considered

---

## 🎯 Final Testing Scenarios

### Scenario 1: Complete Customer Journey
```
1. Register as new user
2. Browse products → Filter by category
3. Add 3 different products to cart
4. Edit quantities in cart
5. Remove 1 product
6. Checkout
7. Verify order created
8. Check recent order in history
```

### Scenario 2: Admin Workflow
```
1. Login as admin
2. Dashboard → Check stats
3. Create new category
4. Create 5 new products (with images)
5. Edit 1 product
6. Delete 1 product
7. Check orders
8. Update order status
```

### Scenario 3: Edge Cases
```
1. Add product to cart, then delete it → cart should handle
2. Checkout with 0 quantity → should error
3. Add product beyond stock → should validate
4. Upload 5MB image → should fail validation
5. Try access admin route as regular user → should redirect
6. Logout mid-transaction → should ask re-login
```

---

## 📊 Performance Benchmarks

**Acceptable Metrics:**
- Page load: < 2 seconds
- API response: < 500ms
- Database query: < 100ms per request
- Memory usage: < 50MB

**Check with:**
```php
// In controller
$start = microtime(true);
// ... code ...
$time = microtime(true) - $start;
Log::info("Took {$time} seconds");
```

---

## 🚨 Pre-Production Checklist

Before deploying to production:

- [ ] .env file secured
- [ ] APP_DEBUG=false
- [ ] Database backups setup
- [ ] Storage cleanup scheduled
- [ ] Image optimization done
- [ ] SSL certificate installed
- [ ] CORS headers configured
- [ ] Rate limiting implemented
- [ ] Monitoring setup
- [ ] Error logging configured
- [ ] Database indices created
- [ ] Caching layer setup (Redis)
- [ ] All secrets in .env
- [ ] Tests written & passing

---

## 📞 Support Contacts

For issues:
1. Check documentation in repo
2. Check Laravel official docs
3. Google the error message
4. Check database directly
5. Debug with tinker/log
6. Check network tab in browser

---

**Happy Coding! 🎉**
