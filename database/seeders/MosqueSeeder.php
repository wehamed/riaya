<?php

namespace Database\Seeders;

use App\Models\Mosque;
use Illuminate\Database\Seeder;

class MosqueSeeder extends Seeder
{
    public function run(): void
    {
        Mosque::firstOrCreate(
            ['code' => 'MSQ-1001'],
            [
                'name' => 'جامع الأمير سلطان',
                'region_id' => 1,
                'city' => 'الرياض',
                'capacity' => 800,
                'status' => 'active',
                'created_by' => 1,
            ]
        );

        Mosque::firstOrCreate(
            ['code' => 'MSQ-1002'],
            [
                'name' => 'مسجد النور',
                'region_id' => 1,
                'city' => 'الخرج',
                'capacity' => 250,
                'status' => 'under_maintenance',
                'created_by' => 1,
            ]
        );

        Mosque::firstOrCreate(
            ['code' => 'MSQ-1003'],
            [
                'name' => 'مسجد بلال بن رباح',
                'region_id' => 2,
                'city' => 'بريدة',
                'capacity' => 400,
                'status' => 'active',
                'created_by' => 1,
            ]
        );
    }
}
