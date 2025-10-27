<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        // Create Categories
        $makanan = Category::create([
            'name' => 'Makanan',
            'description' => 'Menu makanan'
        ]);

        $minuman = Category::create([
            'name' => 'Minuman',
            'description' => 'Menu minuman'
        ]);

        $snack = Category::create([
            'name' => 'Snack',
            'description' => 'Cemilan dan snack'
        ]);

        // Create Products - Makanan
        Product::create([
            'category_id' => $makanan->id,
            'name' => 'Nasi Goreng',
            'description' => 'Nasi goreng spesial dengan telur',
            'price' => 15000,
            'stock' => 50,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $makanan->id,
            'name' => 'Mie Goreng',
            'description' => 'Mie goreng pedas',
            'price' => 12000,
            'stock' => 40,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $makanan->id,
            'name' => 'Ayam Geprek',
            'description' => 'Ayam geprek sambel ijo',
            'price' => 18000,
            'stock' => 30,
            'is_active' => true,
        ]);

        // Create Products - Minuman
        Product::create([
            'category_id' => $minuman->id,
            'name' => 'Es Teh Manis',
            'description' => 'Es teh manis segar',
            'price' => 5000,
            'stock' => 100,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $minuman->id,
            'name' => 'Es Jeruk',
            'description' => 'Es jeruk peras asli',
            'price' => 8000,
            'stock' => 80,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $minuman->id,
            'name' => 'Kopi Susu',
            'description' => 'Kopi susu gula aren',
            'price' => 12000,
            'stock' => 60,
            'is_active' => true,
        ]);

        // Create Products - Snack
        Product::create([
            'category_id' => $snack->id,
            'name' => 'Pisang Goreng',
            'description' => 'Pisang goreng crispy',
            'price' => 10000,
            'stock' => 25,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $snack->id,
            'name' => 'Tahu Crispy',
            'description' => 'Tahu crispy isi sayur',
            'price' => 8000,
            'stock' => 35,
            'is_active' => true,
        ]);

        $seeders = [
            RolePermissionSeeder::class,
            UserSeeder::class,
            TransactionSeeder::class,
            SettingSeeder::class,
        ];


        foreach ($seeders as $seeder) {
            $basename = class_basename($seeder);
            if (\Illuminate\Support\Facades\Config::get("seeder.skip.{$basename}", false) === true) {
                continue;
            }
            $this->call($seeder);
        }
    }
}
