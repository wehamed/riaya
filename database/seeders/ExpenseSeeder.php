<?php

namespace Database\Seeders;

use App\Models\Expense;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        Expense::firstOrCreate(
            ['project_id' => 1, 'mosque_id' => 2, 'category' => 'مواد سباكة', 'expense_date' => '2026-06-16'],
            [
                'amount' => 4200,
                'description' => 'شراء مواد سباكة لصيانة التسرب',
                'created_by' => 1,
            ]
        );

        Expense::firstOrCreate(
            ['project_id' => 1, 'mosque_id' => 2, 'category' => 'أجور عمالة', 'expense_date' => '2026-06-17'],
            [
                'amount' => 2500,
                'description' => 'أجر فريق الصيانة',
                'created_by' => 1,
            ]
        );
    }
}
