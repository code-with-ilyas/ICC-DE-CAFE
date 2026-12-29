<?php

namespace Database\Seeders;

use App\Models\CafeTable;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class Phase3Seeder extends Seeder
{
    public function run(): void
    {
        // Seed default cafe tables
        $tables = [
            ['code' => '1', 'name' => 'Table 1', 'capacity' => 4, 'section' => 'Main Hall', 'sort_order' => 1],
            ['code' => '2', 'name' => 'Table 2', 'capacity' => 4, 'section' => 'Main Hall', 'sort_order' => 2],
            ['code' => '3', 'name' => 'Table 3', 'capacity' => 4, 'section' => 'Main Hall', 'sort_order' => 3],
            ['code' => '4', 'name' => 'Table 4', 'capacity' => 4, 'section' => 'Main Hall', 'sort_order' => 4],
            ['code' => '5', 'name' => 'Table 5', 'capacity' => 6, 'section' => 'Main Hall', 'sort_order' => 5],
            ['code' => '6', 'name' => 'Table 6', 'capacity' => 6, 'section' => 'Main Hall', 'sort_order' => 6],
            ['code' => '7', 'name' => 'Table 7', 'capacity' => 2, 'section' => 'Window', 'sort_order' => 7],
            ['code' => '8', 'name' => 'Table 8', 'capacity' => 2, 'section' => 'Window', 'sort_order' => 8],
            ['code' => 'VIP-1', 'name' => 'VIP Lounge 1', 'capacity' => 8, 'section' => 'Family / VIP', 'sort_order' => 9],
            ['code' => 'VIP-2', 'name' => 'VIP Lounge 2', 'capacity' => 10, 'section' => 'Family / VIP', 'sort_order' => 10],
        ];

        foreach ($tables as $t) {
            CafeTable::firstOrCreate(['code' => $t['code']], $t + ['is_active' => true]);
        }

        // Seed Phase 3 Permissions
        $perms = [
            ['module' => 'kds', 'action' => 'view', 'slug' => 'kds.view', 'display_name' => 'View Kitchen Display (KDS)'],
            ['module' => 'kds', 'action' => 'manage', 'slug' => 'kds.manage', 'display_name' => 'Update KDS Ticket Status'],
            ['module' => 'tables', 'action' => 'view', 'slug' => 'tables.view', 'display_name' => 'View Table Status Board'],
            ['module' => 'tables', 'action' => 'manage', 'slug' => 'tables.manage', 'display_name' => 'Manage Cafe Tables'],
            ['module' => 'shifts', 'action' => 'view', 'slug' => 'shifts.view', 'display_name' => 'View Cashier Shifts & Z-Report'],
            ['module' => 'shifts', 'action' => 'manage', 'slug' => 'shifts.manage', 'display_name' => 'Open & Close Cashier Shifts'],
        ];

        $permIds = [];
        foreach ($perms as $p) {
            $perm = Permission::firstOrCreate(['slug' => $p['slug']], $p);
            $permIds[$p['slug']] = $perm->id;
        }

        // Grant to roles cleanly
        $grants = [
            'super_admin' => array_values($permIds),
            'admin' => array_values($permIds),
            'manager' => array_values($permIds),
            'cashier' => [
                $permIds['kds.view'],
                $permIds['tables.view'],
                $permIds['shifts.view'],
                $permIds['shifts.manage'],
            ],
            'waiter' => [
                $permIds['kds.view'],
                $permIds['tables.view'],
            ],
            'kitchen_staff' => [
                $permIds['kds.view'],
                $permIds['kds.manage'],
            ],
            'accountant' => [
                $permIds['shifts.view'],
            ],
        ];

        foreach ($grants as $roleSlug => $ids) {
            $role = Role::where('name', $roleSlug)->first();
            if ($role) {
                $role->permissions()->syncWithoutDetaching($ids);
            }
        }
    }
}
