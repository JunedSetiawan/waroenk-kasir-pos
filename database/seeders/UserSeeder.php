<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Users
        $superadmin = User::firstOrCreate(
            ['email' => 'superadmin@warung.com'],
            [
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'password' => Hash::make('password'),
            ]
        );
        $superadmin->assignRole('Super Admin');

        $admin = User::firstOrCreate(
            ['email' => 'admin@warung.com'],
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('admin');

        $kasir1 = User::firstOrCreate(
            ['email' => 'kasir1@warung.com'],
            [
                'name' => 'Kasir 1',
                'username' => 'kasir1',
                'password' => Hash::make('password'),
            ]
        );
        $kasir1->assignRole('kasir');

        $kasir2 = User::firstOrCreate(
            ['email' => 'kasir2@warung.com'],
            [
                'name' => 'Kasir 2',
                'username' => 'kasir2',
                'password' => Hash::make('password'),
            ]
        );
        $kasir2->assignRole('kasir');
    }
}
