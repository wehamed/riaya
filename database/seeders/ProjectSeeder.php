<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Mosque;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@mosques-care.sa')->first();
        $mosques = Mosque::all();

        if (! $admin || $mosques->isEmpty()) {
            return;
        }

        $projects = [
            ['title' => 'صيانة مسجد النور', 'category' => 'renovation', 'status' => 'ongoing', 'budget' => 50000, 'description' => 'صيانة شاملة للمسجد تشمل السقف والجدران والأرضيات', 'start_date' => '2026-01-15', 'end_date' => '2026-06-30'],
            ['title' => 'تجهيز مسجد الرحمة', 'category' => 'equipment', 'status' => 'completed', 'budget' => 30000, 'description' => 'شراء وتركيب أجهزة مكيفات', 'start_date' => '2025-10-01', 'end_date' => '2025-12-15'],
            ['title' => 'حملة توعية بمحافظة المساجد', 'category' => 'awareness', 'status' => 'planned', 'budget' => 15000, 'description' => 'حملة توعية في المساجد حول أهمية المحافظة والنظافة'],
            ['title' => 'ترميم مسجد التقوى', 'category' => 'renovation', 'status' => 'ongoing', 'budget' => 80000, 'description' => 'ترميم شامل يشمل المئذنة والقبو والزخارف'],
        ];

        foreach ($projects as $i => $data) {
            $project = Project::firstOrCreate(
                ['title' => $data['title']],
                array_merge($data, ['created_by' => $admin->id])
            );
            if ($project->wasRecentlyCreated) {
                $project->mosques()->syncWithoutDetaching([$mosques->get($i % $mosques->count())->id]);
                if ($i === 0) {
                    $project->mosques()->syncWithoutDetaching([$mosques->get(($i + 1) % $mosques->count())->id]);
                }
            }
        }

        $projects = Project::all();

        $expenses = [
            ['category' => 'مواد بناء', 'amount' => 12000, 'expense_date' => '2026-02-01', 'description' => 'شراء الأسمنت والحديد والطوب'],
            ['category' => 'عمالة', 'amount' => 8000, 'expense_date' => '2026-02-15', 'description' => 'أجور عمال الترميم'],
            ['category' => 'مكيفات', 'amount' => 25000, 'expense_date' => '2025-11-01', 'description' => 'شراء وتركيب 4 مكيفات'],
        ];

        foreach ($expenses as $i => $data) {
            Expense::firstOrCreate(
                [
                    'project_id' => $projects->get($i % $projects->count())->id,
                    'mosque_id' => $mosques->get($i % $mosques->count())->id,
                    'category' => $data['category'],
                    'expense_date' => $data['expense_date'],
                ],
                array_merge($data, [
                    'created_by' => $admin->id,
                ])
            );
        }
    }
}
