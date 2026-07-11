<?php

namespace Database\Seeders;

use App\Models\FieldVisit;
use Illuminate\Database\Seeder;

class FieldVisitSeeder extends Seeder
{
    public function run(): void
    {
        FieldVisit::firstOrCreate(
            ['mosque_id' => 2, 'visit_date' => '2026-06-15', 'purpose' => 'report_followup'],
            [
                'visitor_id' => 3,
                'related_report_id' => 1,
                'notes' => 'تم رصد استمرار التسرب، جاري التنسيق مع فريق الصيانة لاستبدال الوصلة.',
                'status' => 'submitted',
            ]
        );

        FieldVisit::firstOrCreate(
            ['mosque_id' => 1, 'visit_date' => '2026-06-20', 'purpose' => 'routine_check'],
            [
                'visitor_id' => 3,
                'notes' => 'فحص دوري rutine للمسجد، تم ملاحظة بعض الأمور البسيطة.',
                'status' => 'reviewed',
            ]
        );

        FieldVisit::firstOrCreate(
            ['mosque_id' => 3, 'visit_date' => '2026-06-22', 'purpose' => 'routine_check'],
            [
                'visitor_id' => 3,
                'notes' => 'زيارة دورية، المسجد في حالة جيدة بشكل عام.',
                'status' => 'draft',
            ]
        );
    }
}
