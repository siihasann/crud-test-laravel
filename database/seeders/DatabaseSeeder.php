<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===================== USER ADMIN =====================
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@catalog.com',
            'password' => Hash::make('password'),
        ]);

        // ===================== KATEGORI =====================
        $categories = [
            ['name' => 'Elektronik',      'slug' => 'elektronik'],
            ['name' => 'Pakaian',         'slug' => 'pakaian'],
            ['name' => 'Makanan & Minuman', 'slug' => 'makanan-minuman'],
            ['name' => 'Olahraga',        'slug' => 'olahraga'],
            ['name' => 'Rumah Tangga',    'slug' => 'rumah-tangga'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // ===================== PRODUK CONTOH =====================
        $products = [
            [
                'name'        => 'Smartphone Galaxy A55',
                'price'       => 4500000,
                'description' => 'Smartphone Android dengan RAM 8GB dan kamera 64MP. Baterai 5000mAh, layar AMOLED 6.4 inci.',
                'category_id' => 1,
            ],
            [
                'name'        => 'Laptop UltraBook Pro',
                'price'       => 12000000,
                'description' => 'Laptop tipis dan ringan dengan prosesor Intel Core i5 gen 12, RAM 16GB, SSD 512GB.',
                'category_id' => 1,
            ],
            [
                'name'        => 'Kaos Polos Premium',
                'price'       => 85000,
                'description' => 'Kaos berbahan cotton combed 30s, nyaman dipakai sehari-hari.',
                'category_id' => 2,
            ],
            [
                'name'        => 'Kopi Arabika Gayo 250g',
                'price'       => 65000,
                'description' => 'Biji kopi Arabika pilihan dari dataran tinggi Gayo, Aceh. Rasa fruity dan asam yang khas.',
                'category_id' => 3,
            ],
            [
                'name'        => 'Sepatu Running XR-500',
                'price'       => 450000,
                'description' => 'Sepatu lari dengan sol EVA ringan, cocok untuk jogging dan lari jarak jauh.',
                'category_id' => 4,
            ],
            [
                'name'        => 'Blender 2 Liter',
                'price'       => 320000,
                'description' => null,
                'category_id' => 5,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
