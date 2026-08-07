<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'مدير عام', 'description' => 'صلاحية كاملة على كل الوحدات'],
            ['name' => 'مدير إداري', 'description' => 'إدارة تشغيلية شاملة عدا حذف المستخدمين والنشر النهائي للحوكمة'],
            ['name' => 'مشرف قطاع', 'description' => 'يتابع مساجد قطاعه فقط'],
            ['name' => 'باحث ميداني', 'description' => 'ينشئ بلاغات ويسجل زيارات ميدانية فقط'],
            ['name' => 'مطّلع', 'description' => 'عرض فقط، بدون أي تعديل'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                ['description' => $role['description']]
            );
        }
    }
}
