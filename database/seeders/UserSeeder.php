<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
    */
    public function run(): void
    {
                User::insert([
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
                'phone' => '9876543210',
                'role' => 'admin',
            ],
            [
                'name' => 'Manager User',
                'email' => 'manager@example.com',
                'password' => Hash::make('password123'),
                'phone' => '9876543211',
                'role' => 'customer',
            ],
            [
                'name' => 'Staff User',
                'email' => 'staff@example.com',
                'password' => Hash::make('password123'),
                'phone' => '9876543212',
                'role' => 'customer',
            ],
            [
                'name' => 'Customer One',
                'email' => 'customer1@example.com',
                'password' => Hash::make('password123'),
                'phone' => '9876543213',
                'role' => 'customer',
            ],
            [
                'name' => 'Customer Two',
                'email' => 'customer2@example.com',
                'password' => Hash::make('password123'),
                'phone' => '9876543214',
                'role' => 'customer',
            ],
        ]);
    }
}
