<?php

namespace Database\Seeders;
use App\Models\Users;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    
          Users::updateOrCreate(
            ['email' => 'admin@gmail.com'], // unique identifier
            [
                'fullname' => 'System Admin',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
                'status' => null // para makalogin agad
            ]
        );
    }
}
