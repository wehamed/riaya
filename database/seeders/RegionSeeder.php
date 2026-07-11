<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        Region::firstOrCreate(['name' => 'القطاع الجنوبي']);
        Region::firstOrCreate(['name' => 'القطاع الشمالي']);
        Region::firstOrCreate(['name' => 'القطاع الأوسط']);
    }
}
