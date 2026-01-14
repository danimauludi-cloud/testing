# 🏗️ CAFE POS - System Architecture

## 📊 Complete System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                      CLIENT LAYER (Blade)                       │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Admin Panel              User Panel              Auth Pages      │
│  ├─ Dashboard            ├─ Shop/Browse          ├─ Login        │
│  ├─ Products            ├─ Cart                 └─ Register     │
│  ├─ Categories          ├─ Checkout                             │
│  ├─ Orders              ├─ Receipt                              │
│  │  └─ Status Update    └─ Order History                        │
│  └─ Order Details                                               │
│                                                                   │
└─────────────────┬───────────────────────────────────────────────┘
                  │
           Route::group()
              /admin, /
         (middleware auth)
                  │
┌─────────────────┼───────────────────────────────────────────────┐
│                 ▼                                               │
│        ROUTING LAYER (routes/web.php)                          │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│ Public Routes              Protected Routes                     │
│ ├─ GET /                   ├─ User Routes                       │
│ └─ GET /category/{id}      │  ├─ /cart                          │
│                            │  ├─ /cart/add                      │
│                            │  └─ /checkout                      │
│                            │                                     │
│                            └─ Admin Routes                      │
│                               ├─ /admin/products               │
│                               ├─ /admin/categories             │
│                               └─ /admin/orders                 │
│                                                                   │
└─────────────────┬───────────────────────────────────────────────┘
                  │
         middleware('auth', 'admin'/'user')
                  │
┌─────────────────┼───────────────────────────────────────────────┐
│                 ▼                                               │
│       MIDDLEWARE LAYER (app/Http/Middleware/)                  │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  IsAdmin                          IsUser                        │
│  ├─ Check is_admin = true         ├─ Check is_admin = false    │
│  ├─ Allow if admin                ├─ Allow if user             │
│  └─ Redirect / if not             └─ Redirect / if admin       │
│                                                                   │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  │
┌─────────────────┼───────────────────────────────────────────────┐
│                 ▼                                               │
│     CONTROLLER LAYER (app/Http/Controllers/)                   │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  AdminController       ProductController    CategoryController  │
│  ├─ dashboard()       ├─ index()            ├─ index()         │
│  └─ Stats calc.       ├─ create()           ├─ create()        │
│                       ├─ store()            ├─ store()         │
│  CartController       ├─ edit()             ├─ edit()          │
│  ├─ index()          ├─ update()           ├─ update()        │
│  ├─ add()            └─ destroy()          └─ destroy()       │
│  ├─ update()                                                   │
│  └─ remove()         OrderController       HomeController      │
│                      ├─ index()            ├─ index()         │
│  Validation         ├─ checkout()         └─ filterByCategory()
│  File upload        ├─ receipt()                               │
│  Auth check         ├─ history()                               │
│                     └─ updateStatus()                          │
│                                                                   │
└─────────────────┬───────────────────────────────────────────────┘
                  │
           Service Logic
        (Validation, Business)
                  │
┌─────────────────┼───────────────────────────────────────────────┐
│                 ▼                                               │
│        MODEL LAYER (app/Models/)                               │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│     User                Product                Category          │
│     ├─ hasMany(Order)   ├─ belongsTo(Category)  ├─ hasMany      │
│     ├─ hasMany(Cart)    ├─ hasMany(OrderItem)   │  (Product)    │
│     └─ Fillable         ├─ hasMany(Cart)        └─ Fillable     │
│                         └─ Casts                                 │
│                                                                   │
│     Order              OrderItem              Cart              │
│     ├─ belongsTo(User) ├─ belongsTo(Order)     ├─ belongsTo     │
│     ├─ hasMany(        ├─ belongsTo(Product)   │  (User)        │
│     │  OrderItem)      └─ Fillable             ├─ belongsTo     │
│     ├─ Fillable                                │  (Product)     │
│     └─ Casts                                   └─ Unique key    │
│                                                                   │
└─────────────────┬───────────────────────────────────────────────┘
                  │
           Eloquent ORM
           Query Builder
                  │
┌─────────────────┼───────────────────────────────────────────────┐
│                 ▼                                               │
│    DATABASE LAYER (database/migrations/)                       │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌──────────────────────────────────────────────────────┐      │
│  │  MySQL Database: cafe_pos                           │      │
│  │                                                      │      │
│  │  Tables:                                            │      │
│  │  ┌─────────┐  ┌──────────────┐  ┌───────────┐     │      │
│  │  │ Users   │  │ Categories   │  │ Products  │     │      │
│  │  │──────── │  │────────────  │  │────────── │     │      │
│  │  │id (PK)  │  │id (PK)       │  │id (PK)    │     │      │
│  │  │name     │  │name (UNIQUE) │  │name       │     │      │
│  │  │email    │  │description   │  │cat_id (FK)│────┤──┐   │      │
│  │  │password │  │created_at    │  │price      │     │  │   │      │
│  │  │is_admin │  │updated_at    │  │stock      │     │  │   │      │
│  │  │..       │  └──────────────┘  │image      │     │  │   │      │
│  │  └────┬────┘                     └───┬───────┘     │  │   │      │
│  │       │                              │             │  │   │      │
│  │       ├──→ FK user_id ───→ ┌─────────────────┐    │  │   │      │
│  │       │                    │ Orders          │    │  │   │      │
│  │       │                    │─────────────    │    │  │   │      │
│  │       │                    │id (PK)          │    │  │   │      │
│  │       │                    │user_id (FK)────┤───┐   │   │      │
│  │       │                    │total_price      │   │   │   │      │
│  │       └──→ FK user_id ───→ │status (enum)    │   │   │   │      │
│  │            ┌──────────────┐└─────┬───────────┘   │   │   │      │
│  │            │ Carts        │      │               │   │   │      │
│  │            │────────────  │      ├──→ FK order_id→ ┌─────────┐  │      │
│  │            │id (PK)       │      │              │ │ OrderItem│  │      │
│  │            │user_id (FK)──┤──┐   │              │ │──────────┤  │      │
│  │            │product_id────┤──┼─┐ │              │ │id (PK)  │  │      │
│  │            │quantity       │  │ │ │              │ │order_id │  │      │
│  │            │unique(usr,   │  │ │ │              │ │prod_id──┤──┼────┘  │      │
│  │            │product_id)    │  │ │ │              │ │qty      │  │      │
│  │            └──────────────┘  │ │ │              │ │price    │  │      │
│  │                              │ │ │              │ └─────────┘  │      │
│  │                              └─┼─┘              │              │      │
│  │                                │                │              │      │
│  │                                └────────────────┤──────────────┘      │
│  │                                                 │                     │
│  └─────────────────────────────────────────────────┴─────────────────────┘
│                                                                   │
│  Relationships:                                                 │
│  • User 1→Many Orders (cascade delete)                         │
│  • User 1→Many Carts (cascade delete)                          │
│  • Category 1→Many Products (cascade delete)                   │
│  • Product 1→Many OrderItems (cascade delete)                  │
│  • Product 1→Many Carts (cascade delete)                       │
│  • Order 1→Many OrderItems (cascade delete)                    │
│  • Carts: unique(user_id, product_id)                          │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🔄 Data Flow Diagram

### Shopping Process
```
User Access
    ↓
Home/Shop Page
    ├─ HomeController@index
    ├─ Load Categories
    ├─ Load Products (paginated)
    └─ Display products grid
    
    ↓
Add to Cart
    ├─ CartController@add
    ├─ Check if item exist
    ├─ Update qty OR Create new
    ├─ Save to Carts table
    └─ Show success message
    
    ↓
View Cart
    ├─ CartController@index
    ├─ Query user->cartItems
    ├─ Load related products
    ├─ Calculate total
    └─ Display cart items
    
    ↓
Checkout
    ├─ OrderController@checkout
    ├─ Create Order record
    ├─ Loop Cart items
    │  ├─ Create OrderItem
    │  ├─ Reduce Product stock
    │  └─ Delete Cart item
    ├─ Save transaction
    └─ Redirect to receipt
    
    ↓
Receipt/Confirmation
    ├─ OrderController@receipt
    ├─ Load Order with items
    ├─ Display confirmation
    └─ Send to Order History
```

### Admin Process
```
Admin Login (is_admin=true)
    ├─ AdminController@dashboard
    ├─ Calculate stats
    └─ Show dashboard
    
    ├─ CRUD Kategori
    │  ├─ CategoryController@index (list)
    │  ├─ CategoryController@create (form)
    │  ├─ CategoryController@store (save)
    │  ├─ CategoryController@edit (form)
    │  ├─ CategoryController@update (save)
    │  └─ CategoryController@destroy (delete)
    
    ├─ CRUD Produk
    │  ├─ ProductController@index (list)
    │  ├─ ProductController@create (form)
    │  ├─ ProductController@store (save + file upload)
    │  ├─ ProductController@edit (form)
    │  ├─ ProductController@update (save + file)
    │  └─ ProductController@destroy (delete)
    
    └─ Manage Orders
       ├─ OrderController@index (list all)
       └─ OrderController@updateStatus (change status)
```

---

## 🔐 Authentication & Authorization Flow

```
Login Request
    ↓
Check email & password (Laravel Auth)
    ├─ Valid? 
    │  ├─ Yes → Set session
    │  └─ No → Show error
    ↓
Set session (auth()->login($user))
    ↓
Redirect based on role
    ├─ is_admin = true? → /admin/dashboard
    └─ is_admin = false? → / (shop)
    
Protected Routes:
    ├─ middleware('auth') → Check if logged in
    ├─ middleware('admin') → Check is_admin = true
    ├─ middleware('user') → Check is_admin = false
    └─ Auth check fails → Redirect /login
```

---

## 📦 Request-Response Cycle

```
HTTP Request (GET/POST/PUT/DELETE)
    ↓
Match Route (routes/web.php)
    ├─ Find matching route
    └─ Check parameters
    ↓
Apply Middleware
    ├─ Check auth status
    ├─ Check role (admin/user)
    └─ Continue if ok
    ↓
Call Controller Method
    ├─ Process request
    ├─ Validate input
    ├─ Query database (via Models)
    ├─ Business logic
    └─ Return view or redirect
    ↓
Render View (Blade Template)
    ├─ Inject data
    ├─ Compile Blade
    └─ Output HTML
    ↓
HTTP Response (HTML/JSON)
    ↓
Browser renders page
```

---

## 🗄️ Database Query Pattern

```
Controller Action
    ↓
Model Query (using Eloquent)
    ├─ Simple: User::all()
    ├─ With: Product::with('category')->get()
    ├─ Where: Product::where('stock', '>', 0)->get()
    ├─ Paginate: Product::paginate(12)
    └─ Count: Category::withCount('products')->get()
    ↓
Execute Query (SQL)
    ↓
Return Collection/Model
    ↓
Process in Controller
    ├─ Modify data
    ├─ Calculate values
    ├─ Format results
    └─ Pass to view
    ↓
View displays data
```

---

## 🎨 File Upload Flow

```
User uploads image
    ↓
Form submission (multipart/form-data)
    ↓
ProductController@store
    ├─ Check if file exists
    ├─ Validate file
    │  ├─ Type: image/*
    │  ├─ Size: max 2MB
    │  └─ Mimes: jpeg,png,jpg,gif
    ↓
Store file
    ├─ Save to storage/app/public/products/
    ├─ Get path
    └─ Save path to database
    ↓
Serve image
    ├─ Access: storage/products/{filename}
    ├─ URL: http://localhost:8000/storage/products/{filename}
    └─ Display in Blade: asset('storage/products/{filename}')
```

---

## 🔄 Middleware Execution Order

```
Request comes in
    ↓
1. VerifyCsrfToken → Check CSRF token
    ↓
2. auth → Check if user logged in
    ↓
3. admin/user → Check specific role
    ↓
4. web → Web middleware
    ↓
5. Route handler → Controller action
    ↓
6. Response returned
```

---

## 💾 Database Transaction (Checkout)

```
BEGIN TRANSACTION
    ↓
1. Create Order
   → INSERT into orders (user_id, total_price, status)
    ↓
2. For each cart item:
   → a. INSERT into order_items (order_id, product_id, qty, price)
   → b. UPDATE products SET stock = stock - qty
   → c. DELETE from carts (user_id, product_id)
    ↓
COMMIT or ROLLBACK (on error)
    ↓
Return result
```

---

## 📊 Performance Optimization

```
N+1 Problem (BEFORE):
foreach($products as $product) {
    echo $product->category->name; // Query each time!
    // Result: 1 + N queries
}

Solution (AFTER - Eager Loading):
$products = Product::with('category')->get();
foreach($products as $product) {
    echo $product->category->name; // Already loaded!
    // Result: 2 queries total
}
```

---

## 🎯 Key Design Patterns

1. **MVC Pattern**
   - Model: Eloquent models (User, Product, etc)
   - View: Blade templates
   - Controller: Business logic

2. **Resource Controller Pattern**
   - index, create, store, edit, update, destroy

3. **Eager Loading Pattern**
   - `.with()` untuk mencegah N+1 queries

4. **Validation Pattern**
   - Form request validation di controller

5. **Middleware Pattern**
   - Authentication & authorization

---

**Complete architecture overview! 🏗️**
