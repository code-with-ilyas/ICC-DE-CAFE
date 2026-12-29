<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Optional: Delete specific old users by email
        User::where('email', 'net3zahid@gmail.com')->delete();
        User::where('email', 'net3client@gmail.com')->delete();
        
        // Or delete all users (be careful!)
        // DB::table('users')->truncate();
        
        // Admin - Full Access
        User::updateOrCreate(
            ['email' => 'admin@cheezyhut.com'],
            [
                'name' => 'Cheezy Hut Admin',
                'password' => Hash::make('admin123@'),
                'role' => 'admin',
            ]
        );

        // Cashier - Limited Access
        User::updateOrCreate(
            ['email' => 'cashier@cheezyhut.com'],
            [
                'name' => 'Cashier',
                'password' => Hash::make('cashier123@'),
                'role' => 'client',
            ]
        );
    }
}