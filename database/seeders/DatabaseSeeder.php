<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Example Users (for testing)
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'balance' => 0,
        ]);

        User::create([
            'name' => 'Regular User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'user',
            'balance' => 150000,
        ]);

        // Create Admin User
        User::create([
            'name' => 'Admin Kantin',
            'email' => 'admin@kantin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'balance' => 0,
        ]);

        // Create Regular Users with Balance
        $users = [];
        $users[] = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'balance' => 100000,
        ]);

        $users[] = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'balance' => 75000,
        ]);

        $users[] = User::create([
            'name' => 'Joko Widodo',
            'email' => 'joko@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'balance' => 50000,
        ]);

        $users[] = User::create([
            'name' => 'Ani Susanti',
            'email' => 'ani@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'balance' => 120000,
        ]);

        $users[] = User::create([
            'name' => 'Rudi Hartono',
            'email' => 'rudi@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'balance' => 90000,
        ]);

        // Create Categories
        $categories = [];
        $categories['makanan'] = Category::create([
            'name' => 'Makanan Berat',
            'description' => 'Nasi dan lauk pauk',
            'is_active' => true,
        ]);

        $categories['snack'] = Category::create([
            'name' => 'Snack',
            'description' => 'Makanan ringan dan cemilan',
            'is_active' => true,
        ]);

        $categories['minuman'] = Category::create([
            'name' => 'Minuman',
            'description' => 'Minuman segar dan hangat',
            'is_active' => true,
        ]);

        $categories['dessert'] = Category::create([
            'name' => 'Dessert',
            'description' => 'Makanan penutup',
            'is_active' => true,
        ]);

        // Create Menus - Makanan Berat
        $menus = [];
        $menus[] = Menu::create([
            'category_id' => $categories['makanan']->id,
            'name' => 'Nasi Goreng',
            'description' => 'Nasi goreng spesial dengan telur mata sapi',
            'price' => 15000,
            'stock' => 20,
            'is_available' => true,
        ]);

        $menus[] = Menu::create([
            'category_id' => $categories['makanan']->id,
            'name' => 'Mie Ayam',
            'description' => 'Mie ayam dengan bakso dan pangsit',
            'price' => 12000,
            'stock' => 25,
            'is_available' => true,
        ]);

        $menus[] = Menu::create([
            'category_id' => $categories['makanan']->id,
            'name' => 'Ayam Geprek',
            'description' => 'Ayam crispy dengan sambal geprek pedas',
            'price' => 18000,
            'stock' => 15,
            'is_available' => true,
        ]);

        $menus[] = Menu::create([
            'category_id' => $categories['makanan']->id,
            'name' => 'Nasi Uduk',
            'description' => 'Nasi uduk dengan lauk lengkap',
            'price' => 13000,
            'stock' => 18,
            'is_available' => true,
        ]);

        $menus[] = Menu::create([
            'category_id' => $categories['makanan']->id,
            'name' => 'Soto Ayam',
            'description' => 'Soto ayam kuah kuning dengan nasi',
            'price' => 14000,
            'stock' => 12,
            'is_available' => true,
        ]);

        // Create Menus - Snack
        $menus[] = Menu::create([
            'category_id' => $categories['snack']->id,
            'name' => 'Pisang Goreng',
            'description' => 'Pisang goreng crispy (5 pcs)',
            'price' => 8000,
            'stock' => 30,
            'is_available' => true,
        ]);

        $menus[] = Menu::create([
            'category_id' => $categories['snack']->id,
            'name' => 'Tahu Isi',
            'description' => 'Tahu isi sayuran (5 pcs)',
            'price' => 7000,
            'stock' => 25,
            'is_available' => true,
        ]);

        $menus[] = Menu::create([
            'category_id' => $categories['snack']->id,
            'name' => 'Bakwan Jagung',
            'description' => 'Bakwan jagung goreng (5 pcs)',
            'price' => 6000,
            'stock' => 28,
            'is_available' => true,
        ]);

        // Create Menus - Minuman
        $menus[] = Menu::create([
            'category_id' => $categories['minuman']->id,
            'name' => 'Es Teh Manis',
            'description' => 'Es teh manis segar',
            'price' => 3000,
            'stock' => 50,
            'is_available' => true,
        ]);

        $menus[] = Menu::create([
            'category_id' => $categories['minuman']->id,
            'name' => 'Es Jeruk',
            'description' => 'Es jeruk peras segar',
            'price' => 5000,
            'stock' => 40,
            'is_available' => true,
        ]);

        $menus[] = Menu::create([
            'category_id' => $categories['minuman']->id,
            'name' => 'Kopi Susu',
            'description' => 'Kopi susu creamy',
            'price' => 8000,
            'stock' => 35,
            'is_available' => true,
        ]);

        $menus[] = Menu::create([
            'category_id' => $categories['minuman']->id,
            'name' => 'Teh Tarik',
            'description' => 'Teh tarik panas atau dingin',
            'price' => 6000,
            'stock' => 30,
            'is_available' => true,
        ]);

        $menus[] = Menu::create([
            'category_id' => $categories['minuman']->id,
            'name' => 'Jus Alpukat',
            'description' => 'Jus alpukat segar dengan coklat',
            'price' => 10000,
            'stock' => 20,
            'is_available' => true,
        ]);

        // Create Menus - Dessert
        $menus[] = Menu::create([
            'category_id' => $categories['dessert']->id,
            'name' => 'Es Campur',
            'description' => 'Es campur dengan buah dan agar-agar',
            'price' => 12000,
            'stock' => 15,
            'is_available' => true,
        ]);

        $menus[] = Menu::create([
            'category_id' => $categories['dessert']->id,
            'name' => 'Pudding Coklat',
            'description' => 'Pudding coklat lembut',
            'price' => 8000,
            'stock' => 20,
            'is_available' => true,
        ]);

        // Tidak ada data pesanan dummy - pesanan akan dibuat langsung oleh user

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin : admin@gmail.com  / 12345678');
        $this->command->info('User  : user@gmail.com   / 12345678');
    }
}

