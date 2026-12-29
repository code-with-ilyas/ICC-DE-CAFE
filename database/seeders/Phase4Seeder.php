<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class Phase4Seeder extends Seeder
{
    public function run(): void
    {
        $perms = [
            ['module' => 'finance', 'action' => 'pnl', 'slug' => 'finance.pnl', 'display_name' => 'View Profit & Loss (P&L) Analytics'],
            ['module' => 'finance', 'action' => 'export', 'slug' => 'finance.export', 'display_name' => 'Export P&L Financial Reports'],
            ['module' => 'customers', 'action' => 'view', 'slug' => 'customers.view', 'display_name' => 'View Customer CRM & Loyalty'],
            ['module' => 'customers', 'action' => 'manage', 'slug' => 'customers.manage', 'display_name' => 'Manage Customers, Loyalty & Credits'],
            ['module' => 'suppliers', 'action' => 'view', 'slug' => 'suppliers.view', 'display_name' => 'View Suppliers Ledger & Low Stock'],
            ['module' => 'suppliers', 'action' => 'manage', 'slug' => 'suppliers.manage', 'display_name' => 'Record Supplier Payments'],
        ];

        $permIds = [];
        foreach ($perms as $p) {
            $perm = Permission::firstOrCreate(['slug' => $p['slug']], $p);
            $permIds[$p['slug']] = $perm->id;
        }

        $grants = [
            'super_admin' => array_values($permIds),
            'admin' => array_values($permIds),
            'manager' => array_values($permIds),
            'accountant' => [
                $permIds['finance.pnl'],
                $permIds['finance.export'],
                $permIds['customers.view'],
                $permIds['suppliers.view'],
                $permIds['suppliers.manage'],
            ],
            'cashier' => [
                $permIds['customers.view'],
                $permIds['customers.manage'],
            ],
            'inventory_manager' => [
                $permIds['suppliers.view'],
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
