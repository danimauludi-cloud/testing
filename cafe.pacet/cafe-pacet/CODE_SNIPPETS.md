# 💻 Code Snippets & Reference

## 🎯 Model Relationships

### User.php - Relasi Lengkap
```php
public function orders()
{
    return $this->hasMany(Order::class);
}

public function cartItems()
{
    return $this->hasMany(Cart::class);
}
```
**Penggunaan:**
```php
$user = auth()->user();
$user->orders;        // Semua order user
$user->cartItems;     // Semua item di keranjang
$user->orders->count(); // Hitung order
```

### Product.php - Multi Relasi
```php
public function category()
{
    return $this->belongsTo(Category::class);
}

public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}

public function cartItems()
{
    return $this->hasMany(Cart::class);
}
```
**Penggunaan:**
```php
$product->category->name;      // Nama kategori
$product->orderItems;          // Semua order yg punya produk ini
$product->cartItems->sum('qty'); // Total qty di semua cart
```

---

## 🔄 Common Controller Patterns

### Upload File
```php
if ($request->hasFile('image')) {
    $path = $request->file('image')->store('products', 'public');
    $validated['image'] = $path;
}
```

### Validasi Form
```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
    'price' => 'required|numeric|min:0',
    'stock' => 'required|integer|min:0',
    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
]);
```

### Increment/Decrement
```php
// Kurangi stok saat checkout
$product->decrement('stock', $quantity);

// Tambah stok (jika refund)
$product->increment('stock', $quantity);
```

### Update atau Create
```php
$cartItem = Cart::where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();

if ($cartItem) {
    $cartItem->quantity += $quantity;
    $cartItem->save();
} else {
    Cart::create([
        'user_id' => $userId,
        'product_id' => $productId,
        'quantity' => $quantity
    ]);
}
```

### Sum dengan Closure
```php
$total = $cartItems->sum(function($item) {
    return $item->product->price * $item->quantity;
});
```

---

## 🎨 Blade Template Snippets

### Loop dengan Fallback
```blade
@forelse($products as $product)
    <div>{{ $product->name }}</div>
@empty
    <p>Tidak ada produk</p>
@endforelse
```

### Conditional CSS Class
```blade
<span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }}">
    {{ $product->stock > 0 ? 'Tersedia' : 'Habis' }}
</span>
```

### Form dengan CSRF & Method
```blade
<form action="{{ route('products.update', $product) }}" method="POST">
    @csrf
    @method('PUT')
    
    <input type="text" name="name" value="{{ old('name', $product->name) }}">
    
    @error('name')
        <span class="error">{{ $message }}</span>
    @enderror
    
    <button type="submit">Simpan</button>
</form>
```

### Auth Check & Role Check
```blade
@auth
    @if(auth()->user()->is_admin)
        <a href="{{ route('admin.dashboard') }}">Admin</a>
    @else
        <a href="{{ route('cart.index') }}">Keranjang</a>
    @endif
@else
    <a href="{{ route('login') }}">Login</a>
@endauth
```

### Format Uang Indonesia
```blade
Rp {{ number_format($order->total_price, 0, ',', '.') }}
```

### Pagination
```blade
{{ $products->links() }}
```

### Limit String
```blade
{{ Str::limit($description, 50) }}
```

### Format Waktu
```blade
{{ $order->created_at->format('d M Y H:i') }}
```

---

## 🛣️ Route & URL Generation

### Named Route
```php
// routes/web.php
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Dalam blade
<a href="{{ route('products.show', $product) }}">Lihat</a>
```

### Route dengan Multiple Parameters
```php
Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');

<form action="{{ route('cart.update', $cart) }}" method="POST">
```

### Route Group dengan Prefix & Middleware
```php
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('products', ProductController::class);
});
```

---

## 🔐 Middleware & Authorization

### Middleware Check
```php
// app/Http/Middleware/IsAdmin.php
if (!auth()->check() || !auth()->user()->is_admin) {
    return redirect('/')->with('error', 'Unauthorized');
}
```

### Policy Authorization (Optional)
```php
// Check in blade
@can('update', $product)
    <a href="{{ route('products.edit', $product) }}">Edit</a>
@endcan

// Check in controller
$this->authorize('update', $product);
```

---

## 📊 Query Optimization

### With (Eager Loading) - Hindari N+1 Problem
```php
// ❌ BURUK - N+1 queries
$products = Product::all();
foreach ($products as $product) {
    echo $product->category->name; // Query per iterasi!
}

// ✅ BAIK - 2 queries total
$products = Product::with('category')->get();
foreach ($products as $product) {
    echo $product->category->name;
}
```

### WithCount
```php
$categories = Category::withCount('products')->get();
// Bisa akses $category->products_count
```

### Where & Pagination
```php
$products = Product::where('stock', '>', 0)
                   ->with('category')
                   ->paginate(12);
```

---

## 🎯 Eloquent Tips

### Get ID dari Relasi
```php
$order = Order::find(1);
$userEmail = $order->user->email;      // Via relasi
$userId = $order->user_id;             // Direct FK
```

### Create dengan Relasi
```php
$category = Category::find(1);
$product = $category->products()->create([
    'name' => 'Espresso',
    'price' => 25000,
    'stock' => 50
]);
```

### Delete dengan Relasi
```php
$order->orderItems()->delete();  // Delete all items in order
$order->delete();                 // Delete order itself
```

### Exists Check
```php
if ($category->products()->exists()) {
    // Kategori punya produk
}

if (!$product->orderItems()->exists()) {
    // Produk tidak pernah dipesan
}
```

---

## 🧪 Common Validation Rules

```php
// Required fields
'email' => 'required|email|unique:users'

// Numeric fields
'price' => 'required|numeric|min:0|max:9999999.99'
'stock' => 'required|integer|min:0'

// String fields
'name' => 'required|string|max:255'
'description' => 'nullable|string'

// File fields
'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'

// Select fields
'category_id' => 'required|exists:categories,id'
'status' => 'required|in:pending,completed,cancelled'

// Conditional
'email' => 'required|email|unique:users,email,' . $user->id
```

---

## ⚙️ Debugging Tips

### dd() - Dump & Die
```php
dd($user);              // Tampilkan & stop
dd($user->orders);      // Debug relasi
```

### Log
```php
Log::info('Order created', ['order_id' => $order->id]);
```

### Query Debug
```php
DB::enableQueryLog();
// ... queries ...
dd(DB::getQueryLog());
```

---

## 🚀 Performance Tips

1. **Always use pagination**
   ```php
   // Jangan
   $products = Product::all();
   
   // Ya
   $products = Product::paginate(15);
   ```

2. **Use eager loading**
   ```php
   Product::with('category', 'orderItems.order')->get();
   ```

3. **Limit results**
   ```php
   $recent = Order::latest()->limit(5)->get();
   ```

4. **Use cache untuk data statis**
   ```php
   $categories = Cache::remember('categories', 3600, function () {
       return Category::all();
   });
   ```

---

**Referensi lengkap untuk development! 🎉**
