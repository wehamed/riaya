<?php

namespace Database\Seeders;

use App\Models\FilesReport;
use App\Models\User;
use Illuminate\Database\Seeder;

class FilesReportSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@mosques-care.sa')->first();

        FilesReport::insert([
            [
                'title' => 'تقرير زيارة مسجد النور',
                'type' => 'report',
                'related_module' => 'visit',
                'related_id' => 1,
                'file_path' => 'reports/report_visit_1.pdf',
                'status' => 'published',
                'approved_by' => $admin->id,
                'published_at' => now()->subDays(2),
                'created_by' => $admin->id,
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(2),
            ],
            [
                'title' => 'ملف صور قبل وبعد مسجد الرحمة',
                'type' => 'file',
                'related_module' => 'visit',
                'related_id' => 2,
                'file_path' => 'reports/photos_visit_2.pdf',
                'status' => 'draft',
                'approved_by' => null,
                'published_at' => null,
                'created_by' => $admin->id,
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay(),
            ],
            [
                'title' => 'تقرير مشاريع الربع الأول 2026',
                'type' => 'report',
                'related_module' => 'project',
                'related_id' => 1,
                'file_path' => 'reports/q1_projects_2026.pdf',
                'status' => 'pending_approval',
                'approved_by' => null,
                'published_at' => null,
                'created_by' => $admin->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
