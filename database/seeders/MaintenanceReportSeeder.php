<?php

namespace Database\Seeders;

use App\Models\MaintenanceReport;
use Illuminate\Database\Seeder;

class MaintenanceReportSeeder extends Seeder
{
    public function run(): void
    {
        MaintenanceReport::create([
            'mosque_id' => 2,
            'title' => 'تسرب مياه في دورة المياه',
            'description' => 'تسرب مياه واضح أسفل حوض دورة مياه الرجال، مع رائحة رطوبة في الممر المجاور.',
            'category' => 'plumbing',
            'priority' => 'high',
            'status' => 'in_progress',
            'reported_by' => 3,
        ]);

        MaintenanceReport::create([
            'mosque_id' => 1,
            'title' => 'عطل تكييف القاعة الرئيسية',
            'description' => 'التكييف المركزي في القاعة الرئيسية لا يعمل بشكل طبيعي.',
            'category' => 'ac',
            'priority' => 'medium',
            'status' => 'new',
            'reported_by' => 3,
        ]);

        MaintenanceReport::create([
            'mosque_id' => 3,
            'title' => 'إنارة خارجية معطلة',
            'description' => 'مصباح الإنارة الخارجي في مدخل المسجد معطل.',
            'category' => 'electrical',
            'priority' => 'low',
            'status' => 'resolved',
            'reported_by' => 3,
        ]);
    }
}
