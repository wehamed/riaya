<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        Region::create(['name' => 'القطاع الجنوبي']);
        Region::create(['name' => 'القطاع الشمالي']);
        Region::create(['name' => 'القطاع الأوسط']);
    }
}
