# 🗄️ Database Schema - Cafe POS

## Entity Relationship Diagram (Text Format)

```
┌─────────────┐
│    Users    │
├─────────────┤
│ id (PK)     │
│ name        │
│ email (UQ)  │
│ password    │
│ is_admin    │ ───┐
│ timestamps  │    │
└─────────────┘    │
       │ 1          │
       │ ├─→ Orders (user_id FK)
       │ └─→ Carts  (user_id FK)
       │
       ├─────────────────────────────┐
       │                             │
       ▼ N                           ▼ N
┌──────────────┐                ┌─────────────┐
│   Orders     │                │    Carts    │
├──────────────┤                ├─────────────┤
│ id (PK)      │                │ id (PK)     │
│ user_id (FK) │                │ user_id (FK)│
│ total_price  │                │ product_id  │
│ status       │                │ quantity    │
│ timestamps   │                │ timestamps  │
└──────────────┘                └─────────────┘
       │ 1                              │ N
       │                               │
       ▼ N                             ▼ 1
┌──────────────────┐            ┌──────────────┐
│   OrderItems     │            │  Products    │
├──────────────────┤            ├──────────────┤
│ id (PK)          │            │ id (PK)      │
│ order_id (FK)    │            │ name         │
│ product_id (FK)  │            │ category_id  │ ──┐
│ quantity         │            │ price        │   │
│ price            │            │ stock        │   │
│ timestamps       │            │ image        │   │
└──────────────────┘            │ description  │   │
       │ N                       │ timestamps   │   │
       │                         └──────────────┘   │
       └─────────────────────────────────┬────┐    │
                                         │    │    │
                                         ▼ 1  ▼ N  ▼
                                    ┌──────────────┐
                                    │ Categories   │
                                    ├──────────────┤
                                    │ id (PK)      │
                                    │ name (UQ)    │
                                    │ description  │
                                    │ timestamps   │
                                    └──────────────┘
```

---

## Tabel Detail

### 1. Users
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    is_admin BOOLEAN DEFAULT false,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```
**Penjelasan:**
- Menyimpan data user (admin & regular customer)
- `is_admin` membedakan admin dari user biasa
- Foreign key: ke Orders, Carts

---

### 2. Categories
```sql
CREATE TABLE categories (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```
**Penjelasan:**
- Kategorisasi produk (Kopi, Teh, Makanan, dll)
- Nama harus unik
- Foreign key: dari Products

---

### 3. Products
```sql
CREATE TABLE products (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) NULL,
    description TEXT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (category_id) 
        REFERENCES categories(id) 
        ON DELETE CASCADE
);
```
**Penjelasan:**
- Menu kafe dengan detail harga & stok
- `category_id` menunjuk ke Categories
- CASCADE DELETE: jika kategori dihapus, produk ikut terhapus
- Foreign key: ke OrderItems, Carts

---

### 4. Carts
```sql
CREATE TABLE carts (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (user_id) 
        REFERENCES users(id) 
        ON DELETE CASCADE,
    FOREIGN KEY (product_id) 
        REFERENCES products(id) 
        ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
);
```
**Penjelasan:**
- Keranjang temporary user (bukan data final)
- `UNIQUE(user_id, product_id)`: 1 user tidak bisa punya 2x item yang sama di cart
- CASCADE DELETE: jika user/produk dihapus, cart ikut terhapus

---

### 5. Orders
```sql
CREATE TABLE orders (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (user_id) 
        REFERENCES users(id) 
        ON DELETE CASCADE
);
```
**Penjelasan:**
- Riwayat transaksi/pesanan
- `total_price` calculated dari OrderItems
- `status` terbatas pada 3 pilihan
- Foreign key: ke OrderItems

---

### 6. OrderItems
```sql
CREATE TABLE order_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (order_id) 
        REFERENCES orders(id) 
        ON DELETE CASCADE,
    FOREIGN KEY (product_id) 
        REFERENCES products(id) 
        ON DELETE CASCADE
);
```
**Penjelasan:**
- Detail item dalam setiap order
- `price` snapshot harga saat order dibuat (bukan dari Products)
- Satu order bisa punya banyak items
- Foreign keys: Orders & Products

---

## Relasi Antar Tabel

### One-to-Many Relasi
```
1 User      → Many Orders
1 User      → Many Carts
1 Category  → Many Products
1 Order     → Many OrderItems
1 Product   → Many OrderItems
1 Product   → Many Carts
```

### Many-to-Many (Implicit via Junction)
```
Users ←→ Products (via Carts)
Users ←→ Products (via Orders → OrderItems)
```

---

## Constraint & Index

| Tabel | Constraint | Tipe | Keterangan |
|-------|-----------|------|-----------|
| Users | email | UNIQUE | Email tidak boleh sama |
| Categories | name | UNIQUE | Nama kategori unik |
| Carts | (user_id, product_id) | UNIQUE | 1 user max 1 item per produk |
| Products | category_id | FK → CASCADE | Hapus kategori = hapus produk |
| Carts | user_id, product_id | FK → CASCADE | Hapus user/produk = hapus cart |
| Orders | user_id | FK → CASCADE | Hapus user = hapus order |
| OrderItems | order_id, product_id | FK → CASCADE | Hapus order/produk = hapus item |

---

## Data Flow

### 🛒 Checkout Process
```
1. User tambah produk ke Cart (INSERT)
2. User checkout → BUAT Order (INSERT)
3. Loop setiap item di Cart:
   - INSERT ke OrderItems dengan qty & price
   - UPDATE Products stok (stok - qty)
4. DELETE Cart items user
5. RETURN bukti transaksi
```

### 📊 Data Relationships
```
Saat user checkout:
- Order.user_id = auth()->id()
- Order.total_price = SUM(product.price * qty)
- Setiap OrderItem.price = snapshot harga saat itu
- Product.stock dikurangi
```

---

## Tips Query

### Get user dengan semua order & detail items
```php
$user->orders()->with('orderItems.product')->get()
```

### Get order dengan harga total
```php
$order->orderItems->sum(fn($item) => $item->price * $item->quantity)
```

### Get kategori dengan jumlah produk
```php
Category::withCount('products')->get()
```

### Get produk yang tersedia (stok > 0)
```php
Product::where('stock', '>', 0)->get()
```

---

**Database dibuat dengan struktur yang scalable dan maintain-able! ✨**
