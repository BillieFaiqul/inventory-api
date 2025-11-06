<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Administrator',
                'email' => 'admin@inventory.com',
                'password' => Hash::make('password123'),
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta',
                'role' => 'admin',
            ],
            [
                'nama' => 'Manager Gudang',
                'email' => 'manager@inventory.com',
                'password' => Hash::make('password123'),
                'no_telepon' => '081234567891',
                'alamat' => 'Jl. Sudirman No. 456, Jakarta',
                'role' => 'manager',
            ],
            [
                'nama' => 'Staff Gudang 1',
                'email' => 'staff1@inventory.com',
                'password' => Hash::make('password123'),
                'no_telepon' => '081234567892',
                'alamat' => 'Jl. Thamrin No. 789, Jakarta',
                'role' => 'staff',
            ],
            [
                'nama' => 'Staff Gudang 2',
                'email' => 'staff2@inventory.com',
                'password' => Hash::make('password123'),
                'no_telepon' => '081234567893',
                'alamat' => 'Jl. Gatot Subroto No. 321, Jakarta',
                'role' => 'staff',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}