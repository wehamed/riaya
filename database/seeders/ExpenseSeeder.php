<?php

namespace Database\Seeders;

use App\Models\Expense;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        Expense::create([
            'project_id' => 1,
            'mosque_id' => 2,
            'category' => 'مواد سباكة',
            'amount' => 4200,
            'expense_date' => '2026-06-16',
            'description' => 'شراء مواد سباكة لصيانة التسرب',
            'created_by' => 1,
        ]);

        Expense::create([
            'project_id' => 1,
            'mosque_id' => 2,
            'category' => 'أجور عمالة',
            'amount' => 2500,
            'expense_date' => '2026-06-17',
            'description' => 'أجر فريق الصيانة',
            'created_by' => 1,
        ]);
    }
}
