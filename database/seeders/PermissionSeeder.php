<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $moduleMap = [
            'المستخدمون والصلاحيات' => 'users',
            'إدارة المساجد' => 'mosques',
            'البلاغات والصيانة' => 'reports',
            'الزيارات الميدانية' => 'visits',
            'المشاريع والمبادرات' => 'projects',
            'التكاليف والمصروفات' => 'expenses',
            'سجل العمليات' => 'audit',
        ];

        $allActions = ['view', 'create', 'edit', 'delete', 'approve', 'publish', 'export'];

        foreach ($moduleMap as $arabicName => $moduleCode) {
            foreach ($allActions as $action) {
                Permission::firstOrCreate(
                    ['code' => $moduleCode.'.'.$action],
                    ['module' => $moduleCode, 'action' => $action]
                );
            }
        }

        $matrix = [
            1 => [
                'users' => ['view', 'create', 'edit', 'delete', 'export'],
                'mosques' => ['view', 'create', 'edit', 'delete', 'export'],
                'reports' => ['view', 'create', 'edit', 'delete', 'approve', 'export'],
                'visits' => ['view', 'create', 'edit', 'delete', 'approve', 'export'],
                'projects' => ['view', 'create', 'edit', 'delete', 'approve', 'export'],
                'expenses' => ['view', 'create', 'edit', 'delete', 'approve', 'export'],
                'audit' => ['view', 'export'],
            ],
            2 => [
                'users' => ['view', 'create', 'edit', 'export'],
                'mosques' => ['view', 'create', 'edit', 'delete', 'export'],
                'reports' => ['view', 'create', 'edit', 'approve', 'export'],
                'visits' => ['view', 'approve', 'export'],
                'projects' => ['view', 'create', 'edit', 'approve', 'export'],
                'expenses' => ['view', 'create', 'edit', 'approve', 'export'],
                'audit' => ['view', 'export'],
            ],
            3 => [
                'mosques' => ['view', 'edit', 'export'],
                'reports' => ['view', 'create', 'edit', 'approve', 'export'],
                'visits' => ['view', 'create', 'edit', 'approve', 'export'],
                'projects' => ['view'],
                'expenses' => ['view', 'create', 'export'],
            ],
            4 => [
                'mosques' => ['view'],
                'reports' => ['view', 'create'],
                'visits' => ['view', 'create', 'edit'],
            ],
            5 => [
                'mosques' => ['view'],
                'reports' => ['view'],
                'visits' => ['view'],
                'projects' => ['view'],
                'expenses' => ['view'],
            ],
        ];

        foreach ($matrix as $roleId => $modules) {
            $role = Role::find($roleId);
            if (! $role) {
                continue;
            }

            foreach ($modules as $moduleCode => $actions) {
                foreach ($actions as $action) {
                    $permission = Permission::where('module', $moduleCode)->where('action', $action)->first();
                    if ($permission) {
                        $role->permissions()->syncWithoutDetaching([$permission->id]);
                    }
                }
            }
        }
    }
}
