<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Buat Admin User
        User::firstOrCreate([
            'email' => 'admin@cafe.com',
        ], [
            'name' => 'Admin Kafe',
            'password' => bcrypt('admin123'),
            'is_admin' => true,
        ]);

        // Buat Regular Users
        User::factory(5)->create([
            'is_admin' => false,
        ]);

        // Buat Kategori
        $categories = [
            ['name' => 'Kopi', 'description' => 'Berbagai jenis minuman kopi'],
            ['name' => 'Teh', 'description' => 'Minuman teh hangat dan dingin'],
            ['name' => 'Makanan', 'description' => 'Makanan ringan dan berat'],
            ['name' => 'Dessert', 'description' => 'Kue dan dessert lezat'],
            ['name' => 'Minuman Dingin', 'description' => 'Minuman segar dan dingin'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }

        // Buat Produk Kopi
        $coffeeCategory = Category::where('name', 'Kopi')->first();
        $coffeeProducts = [
            ['name' => 'Espresso', 'price' => 25000, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?w=400&h=300&fit=crop'],
            ['name' => 'Americano', 'price' => 30000, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1559496417-e7f25cb247f3?w=400&h=300&fit=crop'],
            ['name' => 'Cappuccino', 'price' => 35000, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400&h=300&fit=crop'],
            ['name' => 'Latte', 'price' => 35000, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1561047029-3000c68339ca?w=400&h=300&fit=crop'],
            ['name' => 'Macchiato', 'price' => 40000, 'stock' => 30, 'image' => 'https://images.unsplash.com/photo-1559054660-2c7b5c4b09f7?w=400&h=300&fit=crop'],
        ];

        foreach ($coffeeProducts as $product) {
            Product::firstOrCreate([
                'name' => $product['name'],
                'category_id' => $coffeeCategory->id,
            ], [
                'price' => $product['price'],
                'stock' => $product['stock'],
                'description' => 'Produk kopi pilihan',
                'image' => $product['image'],
            ]);
        }

        // Buat Produk Teh
        $teaCategory = Category::where('name', 'Teh')->first();
        $teaProducts = [
            ['name' => 'Teh Hitam', 'price' => 20000, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=400&h=300&fit=crop'],
            ['name' => 'Teh Hijau', 'price' => 20000, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1627435601361-ec25f5b1d0e5?w=400&h=300&fit=crop'],
            ['name' => 'Teh Oolong', 'price' => 25000, 'stock' => 40, 'image' => 'https://images.unsplash.com/photo-1556881286-fc6915169729?w=400&h=300&fit=crop'],
            ['name' => 'Teh Chamomile', 'price' => 25000, 'stock' => 40, 'image' => 'https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?w=400&h=300&fit=crop'],
        ];

        foreach ($teaProducts as $product) {
            Product::firstOrCreate([
                'name' => $product['name'],
                'category_id' => $teaCategory->id,
            ], [
                'price' => $product['price'],
                'stock' => $product['stock'],
                'description' => 'Teh berkualitas tinggi',
                'image' => $product['image'],
            ]);
        }

        // Buat Produk Makanan
        $foodCategory = Category::where('name', 'Makanan')->first();
        $foodProducts = [
            ['name' => 'Sandwich', 'price' => 45000, 'stock' => 30, 'image' => 'https://images.unsplash.com/photo-1553909489-cd47e7ef7909?w=400&h=300&fit=crop'],
            ['name' => 'Pasta', 'price' => 55000, 'stock' => 25, 'image' => 'https://images.unsplash.com/photo-1621996346565-e3dbc353d2e5?w=400&h=300&fit=crop'],
            ['name' => 'Nasi Goreng', 'price' => 50000, 'stock' => 40, 'image' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400&h=300&fit=crop'],
            ['name' => 'Burger', 'price' => 60000, 'stock' => 35, 'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&h=300&fit=crop'],
        ];

        foreach ($foodProducts as $product) {
            Product::firstOrCreate([
                'name' => $product['name'],
                'category_id' => $foodCategory->id,
            ], [
                'price' => $product['price'],
                'stock' => $product['stock'],
                'description' => 'Makanan lezat dan bergizi',
                'image' => $product['image'],
            ]);
        }

        // Buat Produk Dessert
        $dessertCategory = Category::where('name', 'Dessert')->first();
        $dessertProducts = [
            ['name' => 'Cheesecake', 'price' => 35000, 'stock' => 20, 'image' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=400&h=300&fit=crop'],
            ['name' => 'Brownie', 'price' => 25000, 'stock' => 30, 'image' => 'https://images.unsplash.com/photo-1607478900766-efe13248b125?w=400&h=300&fit=crop'],
            ['name' => 'Tiramisu', 'price' => 30000, 'stock' => 25, 'image' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400&h=300&fit=crop'],
            ['name' => 'Donut', 'price' => 15000, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=400&h=300&fit=crop'],
        ];

        foreach ($dessertProducts as $product) {
            Product::firstOrCreate([
                'name' => $product['name'],
                'category_id' => $dessertCategory->id,
            ], [
                'price' => $product['price'],
                'stock' => $product['stock'],
                'description' => 'Dessert manis dan nikmat',
                'image' => $product['image'],
            ]);
        }

        // Buat Produk Minuman Dingin
        $coldCategory = Category::where('name', 'Minuman Dingin')->first();
        $coldProducts = [
            ['name' => 'Iced Americano', 'price' => 35000, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=300&fit=crop'],
            ['name' => 'Iced Latte', 'price' => 40000, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=400&h=300&fit=crop'],
            ['name' => 'Iced Tea', 'price' => 20000, 'stock' => 60, 'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400&h=300&fit=crop'],
            ['name' => 'Smoothie', 'price' => 45000, 'stock' => 40, 'image' => 'https://images.unsplash.com/photo-1505252585461-9044ba741705?w=400&h=300&fit=crop'],
        ];

        foreach ($coldProducts as $product) {
            Product::firstOrCreate([
                'name' => $product['name'],
                'category_id' => $coldCategory->id,
            ], [
                'price' => $product['price'],
                'stock' => $product['stock'],
                'description' => 'Minuman dingin menyegarkan',
                'image' => $product['image'],
            ]);
        }
    }
}
