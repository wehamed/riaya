<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'أحمد الشريف',
                'email' => 'admin@mosques-care.sa',
                'password' => Hash::make('password'),
                'role_id' => 1,
                'region_id' => null,
                'status' => 'active',
            ],
            [
                'name' => 'عبدالله السالم',
                'email' => 'abdullah.s@mosques-care.sa',
                'password' => Hash::make('password'),
                'role_id' => 2,
                'region_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'سعيد المطيري',
                'email' => 'saeed.m@mosques-care.sa',
                'password' => Hash::make('password'),
                'role_id' => 3,
                'region_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'فهد العتيبي',
                'email' => 'fahad.o@mosques-care.sa',
                'password' => Hash::make('password'),
                'role_id' => 4,
                'region_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'سارة العلي',
                'email' => 'sara.a@mosques-care.sa',
                'password' => Hash::make('password'),
                'role_id' => 5,
                'region_id' => 1,
                'status' => 'active',
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
