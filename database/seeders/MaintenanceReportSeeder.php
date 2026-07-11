<?php

namespace Database\Seeders;

use App\Models\MaintenanceReport;
use Illuminate\Database\Seeder;

class MaintenanceReportSeeder extends Seeder
{
    public function run(): void
    {
        MaintenanceReport::firstOrCreate(
            ['title' => 'تسرب مياه في دورة المياه'],
            [
                'mosque_id' => 2,
                'description' => 'تسرب مياه واضح أسفل حوض دورة مياه الرجال، مع رائحة رطوبة في الممر المجاور.',
                'category' => 'plumbing',
                'priority' => 'high',
                'status' => 'in_progress',
                'reported_by' => 3,
            ]
        );

        MaintenanceReport::firstOrCreate(
            ['title' => 'عطل تكييف القاعة الرئيسية'],
            [
                'mosque_id' => 1,
                'description' => 'التكييف المركزي في القاعة الرئيسية لا يعمل بشكل طبيعي.',
                'category' => 'ac',
                'priority' => 'medium',
                'status' => 'new',
                'reported_by' => 3,
            ]
        );

        MaintenanceReport::firstOrCreate(
            ['title' => 'إنارة خارجية معطلة'],
            [
                'mosque_id' => 3,
                'description' => 'مصباح الإنارة الخارجي في مدخل المسجد معطل.',
                'category' => 'electrical',
                'priority' => 'low',
                'status' => 'resolved',
                'reported_by' => 3,
            ]
        );
    }
}
