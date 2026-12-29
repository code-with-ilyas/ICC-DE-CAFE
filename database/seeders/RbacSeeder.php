<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $rolesData = [
            ['name' => 'super_admin', 'display_name' => 'Super Admin', 'description' => 'Full unrestricted system access including roles, audit logs, and backups.'],
            ['name' => 'admin', 'display_name' => 'Admin', 'description' => 'Full cafe operations, staff management, reports, and settings access.'],
            ['name' => 'manager', 'display_name' => 'Manager', 'description' => 'Daily operations, discounts/refunds, stock, purchases, expenses, and reports.'],
            ['name' => 'cashier', 'display_name' => 'Cashier', 'description' => 'POS order entry, kitchen & customer receipt printing, and sales summary.'],
            ['name' => 'waiter', 'display_name' => 'Waiter', 'description' => 'Take dine-in orders, view menu, and send orders to kitchen.'],
            ['name' => 'kitchen_staff', 'display_name' => 'Kitchen Staff', 'description' => 'View kitchen queue, print KOTs, and update preparation status.'],
            ['name' => 'inventory_manager', 'display_name' => 'Inventory Manager', 'description' => 'Manage raw stocks, product recipes, and purchase orders.'],
            ['name' => 'accountant', 'display_name' => 'Accountant', 'description' => 'Manage expenses, review purchases, financial reports, and audit logs.'],
            ['name' => 'delivery_staff', 'display_name' => 'Delivery Staff', 'description' => 'View online delivery orders and update delivery completion status.'],
        ];

        $roles = [];
        foreach ($rolesData as $r) {
            $roles[$r['name']] = Role::updateOrCreate(
                ['name' => $r['name']],
                ['display_name' => $r['display_name'], 'description' => $r['description'], 'is_system' => true]
            );
        }

        $permissionsData = [
            // Dashboard
            ['dashboard', 'view', 'dashboard.view', 'View Main Dashboard'],
            ['dashboard', 'view', 'dashboard.stocks', 'View Stock Dashboard'],

            // POS & Orders
            ['orders', 'view', 'orders.view', 'View POS Orders'],
            ['orders', 'create', 'orders.create', 'Create POS Orders'],
            ['orders', 'edit', 'orders.edit', 'Edit POS Orders'],
            ['orders', 'delete', 'orders.delete', 'Delete (Soft) POS Orders'],
            ['orders', 'manage', 'orders.discount', 'Apply Order Discounts & Refunds'],
            ['orders', 'view', 'orders.print', 'Print Receipts & KOT'],
            ['orders', 'manage', 'orders.restore', 'View & Restore Deleted Orders'],
            ['orders', 'delete', 'orders.force_delete', 'Permanently Delete Orders'],

            // Online Orders
            ['online_orders', 'view', 'online_orders.view', 'View Online Orders'],
            ['online_orders', 'edit', 'online_orders.edit', 'Update Online Order Status'],
            ['online_orders', 'delete', 'online_orders.delete', 'Cancel / Delete Online Orders'],
            ['online_orders', 'view', 'online_orders.reports', 'View Online Order Reports'],

            // Categories
            ['categories', 'view', 'categories.view', 'View Categories'],
            ['categories', 'create', 'categories.create', 'Create Categories'],
            ['categories', 'edit', 'categories.edit', 'Edit Categories'],
            ['categories', 'delete', 'categories.delete', 'Delete Categories'],

            // Products
            ['products', 'view', 'products.view', 'View Menu Products'],
            ['products', 'create', 'products.create', 'Create Menu Products'],
            ['products', 'edit', 'products.edit', 'Edit Menu Products'],
            ['products', 'delete', 'products.delete', 'Delete Menu Products'],

            // Stocks
            ['stocks', 'view', 'stocks.view', 'View Inventory Stocks'],
            ['stocks', 'create', 'stocks.create', 'Add Inventory Stocks'],
            ['stocks', 'edit', 'stocks.edit', 'Update Inventory Stocks'],
            ['stocks', 'delete', 'stocks.delete', 'Delete Inventory Stocks'],

            // Recipes (Product Stock)
            ['recipes', 'view', 'recipes.view', 'View Product Recipes'],
            ['recipes', 'create', 'recipes.create', 'Create Product Recipes'],
            ['recipes', 'edit', 'recipes.edit', 'Update Product Recipes'],
            ['recipes', 'delete', 'recipes.delete', 'Delete Product Recipes'],

            // Purchases
            ['purchases', 'view', 'purchases.view', 'View Purchases'],
            ['purchases', 'create', 'purchases.create', 'Create Purchases'],
            ['purchases', 'edit', 'purchases.edit', 'Edit Purchases'],
            ['purchases', 'delete', 'purchases.delete', 'Delete Purchases'],

            // Expenses
            ['expenses', 'view', 'expenses.view', 'View Expenses'],
            ['expenses', 'create', 'expenses.create', 'Create Expenses'],
            ['expenses', 'edit', 'expenses.edit', 'Edit Expenses'],
            ['expenses', 'delete', 'expenses.delete', 'Delete Expenses'],

            // Reports
            ['reports', 'view', 'reports.view', 'View Sales Reports'],
            ['reports', 'view', 'reports.sales_summary', 'View Sales Summary'],
            ['reports', 'view', 'reports.purchases', 'View Purchase Reports'],
            ['reports', 'view', 'reports.ingredients', 'View Ingredient Calculations'],
            ['reports', 'export', 'reports.export', 'Export PDF & Print Reports'],

            // Settings
            ['settings', 'manage', 'settings.manage', 'Manage Cafe & Footer Settings'],

            // Staff Users & Roles
            ['users', 'view', 'users.view', 'View Staff Users'],
            ['users', 'create', 'users.create', 'Create Staff Users'],
            ['users', 'edit', 'users.edit', 'Edit Staff Users'],
            ['users', 'delete', 'users.delete', 'Delete / Deactivate Users'],
            ['roles', 'view', 'roles.view', 'View Roles & Permissions'],
            ['roles', 'manage', 'roles.manage', 'Manage Role Permissions'],

            // Audit & Backups
            ['audit_logs', 'view', 'audit_logs.view', 'View Activity & Audit Logs'],
            ['backups', 'view', 'backups.view', 'View Database Backups'],
            ['backups', 'create', 'backups.create', 'Create & Download Backups'],
            ['backups', 'manage', 'backups.restore', 'Restore Database Backups'],
            ['backups', 'delete', 'backups.delete', 'Delete Backup Files'],
        ];

        $permissions = [];
        foreach ($permissionsData as [$module, $action, $slug, $displayName]) {
            $permissions[$slug] = Permission::updateOrCreate(
                ['slug' => $slug],
                ['module' => $module, 'action' => $action, 'display_name' => $displayName]
            );
        }

        $allPermissionIds = collect($permissions)->pluck('id')->all();

        // Assign permissions cleanly (only set defaults when a role currently has zero permissions so admin edits aren't overwritten)
        $roleDefaults = [
            'super_admin' => $allPermissionIds,
            'admin' => $allPermissionIds,
            'manager' => collect($permissions)->except(['roles.manage', 'users.delete', 'orders.force_delete', 'backups.restore', 'backups.delete'])->pluck('id')->all(),
            'cashier' => collect($permissions)->only([
                'dashboard.view', 'dashboard.stocks',
                'orders.view', 'orders.create', 'orders.edit', 'orders.print', 'orders.discount',
                'categories.view', 'products.view',
                'reports.view', 'reports.sales_summary', 'reports.ingredients', 'reports.export',
                'online_orders.view', 'online_orders.edit',
            ])->pluck('id')->all(),
            'waiter' => collect($permissions)->only([
                'dashboard.view', 'orders.view', 'orders.create', 'orders.edit', 'orders.print',
                'categories.view', 'products.view',
            ])->pluck('id')->all(),
            'kitchen_staff' => collect($permissions)->only([
                'orders.view', 'orders.print', 'online_orders.view', 'online_orders.edit', 'products.view',
            ])->pluck('id')->all(),
            'inventory_manager' => collect($permissions)->only([
                'dashboard.stocks', 'categories.view', 'products.view',
                'stocks.view', 'stocks.create', 'stocks.edit', 'stocks.delete',
                'recipes.view', 'recipes.create', 'recipes.edit', 'recipes.delete',
                'purchases.view', 'purchases.create', 'purchases.edit', 'reports.purchases', 'reports.ingredients',
            ])->pluck('id')->all(),
            'accountant' => collect($permissions)->only([
                'dashboard.view', 'expenses.view', 'expenses.create', 'expenses.edit', 'expenses.delete',
                'purchases.view', 'reports.view', 'reports.sales_summary', 'reports.purchases', 'reports.export',
                'online_orders.reports', 'audit_logs.view',
            ])->pluck('id')->all(),
            'delivery_staff' => collect($permissions)->only([
                'online_orders.view', 'online_orders.edit',
            ])->pluck('id')->all(),
        ];

        foreach ($roleDefaults as $roleName => $permIds) {
            $role = $roles[$roleName];
            if ($role->permissions()->count() === 0) {
                $role->permissions()->sync($permIds);
            }
        }

        // Safely link existing users to roles without overwriting passwords or custom assignments
        User::whereNull('role_id')->each(function (User $user) use ($roles) {
            if ($user->role === 'admin') {
                $user->role_id = $roles['super_admin']->id;
                $user->saveQuietly();
            } elseif ($user->role === 'client') {
                $user->role_id = $roles['cashier']->id;
                $user->saveQuietly();
            }
        });
    }
}
