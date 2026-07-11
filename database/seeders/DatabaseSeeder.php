<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RegionSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            PermissionSeeder::class,
            MosqueSeeder::class,
            ProjectSeeder::class,
            MaintenanceReportSeeder::class,
            FieldVisitSeeder::class,
            GovernanceSeeder::class,
            FilesReportSeeder::class,
        ]);
    }
}
