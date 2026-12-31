<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Customers
            ['slug' => 'customers.view', 'name' => 'View Customers', 'group' => 'Customers'],
            ['slug' => 'customers.manage', 'name' => 'Create & Edit Customers / Measurements', 'group' => 'Customers'],
            ['slug' => 'customers.delete', 'name' => 'Delete Customers', 'group' => 'Customers'],

            // Orders
            ['slug' => 'orders.view', 'name' => 'View Orders & Job Cards', 'group' => 'Orders'],
            ['slug' => 'orders.create', 'name' => 'Create Orders', 'group' => 'Orders'],
            ['slug' => 'orders.edit', 'name' => 'Edit Orders', 'group' => 'Orders'],
            ['slug' => 'orders.delete', 'name' => 'Delete Orders', 'group' => 'Orders'],
            ['slug' => 'orders.status', 'name' => 'Update Order Status', 'group' => 'Orders'],
            ['slug' => 'orders.assign', 'name' => 'Assign Karigar', 'group' => 'Orders'],

            // Invoices & Payments
            ['slug' => 'invoices.view', 'name' => 'View Invoices & Receipts', 'group' => 'Invoices & Payments'],
            ['slug' => 'invoices.manage', 'name' => 'Generate Invoices', 'group' => 'Invoices & Payments'],
            ['slug' => 'payments.record', 'name' => 'Record Customer Payments', 'group' => 'Invoices & Payments'],
            ['slug' => 'payments.delete', 'name' => 'Delete Payment Entries', 'group' => 'Invoices & Payments'],

            // Reports & Exports
            ['slug' => 'reports.view', 'name' => 'View Reports & Analytics', 'group' => 'Reports & Exports'],
            ['slug' => 'exports.download', 'name' => 'Export CSV Files', 'group' => 'Reports & Exports'],

            // Staff & Payouts
            ['slug' => 'staff.manage', 'name' => 'Manage Staff / Karigar', 'group' => 'Staff & Payouts'],
            ['slug' => 'payouts.manage', 'name' => 'Manage Karigar Payouts', 'group' => 'Staff & Payouts'],
            ['slug' => 'payouts.delete', 'name' => 'Delete Payout Entries', 'group' => 'Staff & Payouts'],

            // Style Options
            ['slug' => 'styles.manage', 'name' => 'Manage Style Categories & Options', 'group' => 'Style Options'],

            // Administration
            ['slug' => 'users.manage', 'name' => 'Manage Users', 'group' => 'Administration'],
            ['slug' => 'roles.manage', 'name' => 'Manage Roles & Permissions', 'group' => 'Administration'],
            ['slug' => 'settings.manage', 'name' => 'Manage Shop Settings', 'group' => 'Administration'],
            ['slug' => 'activity_logs.view', 'name' => 'View Activity Log', 'group' => 'Administration'],
        ];

        $permissionMap = [];
        foreach ($permissions as $data) {
            $permission = Permission::updateOrCreate(
                ['slug' => $data['slug']],
                ['name' => $data['name'], 'group' => $data['group']]
            );
            $permissionMap[$data['slug']] = $permission->id;
        }

        $roles = [
            [
                'slug' => 'admin',
                'name' => 'Admin',
                'description' => 'Full system access including users, roles, settings, and deletions.',
                'is_system' => true,
                'permissions' => array_keys($permissionMap),
            ],
            [
                'slug' => 'manager',
                'name' => 'Manager',
                'description' => 'Operations access: orders, billing, reports, exports, staff, payouts, and styles.',
                'is_system' => true,
                'permissions' => [
                    'customers.view', 'customers.manage', 'customers.delete',
                    'orders.view', 'orders.create', 'orders.edit', 'orders.delete', 'orders.status', 'orders.assign',
                    'invoices.view', 'invoices.manage', 'payments.record',
                    'reports.view', 'exports.download',
                    'staff.manage', 'payouts.manage',
                    'styles.manage',
                ],
            ],
            [
                'slug' => 'staff',
                'name' => 'Staff',
                'description' => 'Front-desk & workshop access: customers, orders, job cards, status updates.',
                'is_system' => true,
                'permissions' => [
                    'customers.view', 'customers.manage',
                    'orders.view', 'orders.create', 'orders.status',
                    'invoices.view',
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            $role = Role::updateOrCreate(
                ['slug' => $roleData['slug']],
                [
                    'name' => $roleData['name'],
                    'description' => $roleData['description'],
                    'is_system' => $roleData['is_system'],
                ]
            );

            $ids = collect($roleData['permissions'])
                ->map(fn (string $slug) => $permissionMap[$slug] ?? null)
                ->filter()
                ->all();

            $role->permissions()->sync($ids);
        }

        // Backfill role_id for existing users
        $roleIdsBySlug = Role::pluck('id', 'slug');
        User::whereNull('role_id')->each(function (User $user) use ($roleIdsBySlug): void {
            if (isset($roleIdsBySlug[$user->role])) {
                $user->update(['role_id' => $roleIdsBySlug[$user->role]]);
            }
        });
    }
}
