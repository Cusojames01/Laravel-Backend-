<?php

namespace Database\Seeders;
use App\Models\Users;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class AdminSeeder extends Seeder

{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        $userId = 'BRGY-' . strtoupper(Str::random(5)) . '-' . date('Y');

        Users::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'user_id' => $userId,
                'fullname' => 'System Admin',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
                'status' => null
            ]
        );
    }
}
