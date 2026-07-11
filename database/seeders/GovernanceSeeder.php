<?php

namespace Database\Seeders;

use App\Models\GovernanceRecord;
use App\Models\User;
use Illuminate\Database\Seeder;

class GovernanceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@mosques-care.sa')->first();

        GovernanceRecord::insert([
            [
                'title' => 'سياسة الشفافية المالية',
                'type' => 'policy',
                'status' => 'published',
                'description' => 'سياسة توضيحية لكيفية التعامل مع المبالغ المالية والتكاليف المرتبطة بالمشاريع والصيانة.',
                'disclosure_date' => '2026-01-01',
                'created_by' => $admin->id,
                'created_at' => now()->subDays(30),
                'updated_at' => now()->subDays(30),
            ],
            [
                'title' => 'كشف حساب الربع الأول 2026',
                'type' => 'disclosure',
                'status' => 'published',
                'description' => 'كشف تفصيلي بالدخل والمصروفات خلال الربع الأول من عام 2026.',
                'disclosure_date' => '2026-03-31',
                'created_by' => $admin->id,
                'created_at' => now()->subDays(15),
                'updated_at' => now()->subDays(15),
            ],
            [
                'title' => 'محضر اجتماع مجلس الإدارة - مارس',
                'type' => 'meeting_minutes',
                'status' => 'draft',
                'description' => 'محضر اجتماع مجلس الإدارة المنعقد في مارس 2026 لمناقشة المشاريع الجارية.',
                'disclosure_date' => '2026-03-15',
                'created_by' => $admin->id,
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
        ]);
    }
}
