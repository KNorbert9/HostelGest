<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Dashboard
            'view dashboard',
            // Rooms
            'view rooms','create rooms','edit rooms','delete rooms','manage room status',
            // Reservations
            'view reservations','create reservations','edit reservations','delete reservations',
            'checkin reservations','checkout reservations','cancel reservations',
            // Clients
            'view clients','create clients','edit clients','delete clients',
            // Billing
            'view invoices','create invoices','edit invoices','delete invoices','manage payments',
            // Restaurant
            'view orders','create orders','edit orders','delete orders','manage menu',
            // Staff
            'view employees','create employees','edit employees','delete employees',
            'manage schedules','approve leave requests',
            // Stock
            'view stock','manage stock','delete stock movements',
            // Reports
            'view reports','export reports',
            // Settings
            'manage settings','manage users',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $roles = [
            'Admin' => $permissions, // All permissions
            'Manager' => [
                'view dashboard',
                'view rooms','create rooms','edit rooms','manage room status',
                'view reservations','create reservations','edit reservations','checkin reservations','checkout reservations','cancel reservations',
                'view clients','create clients','edit clients',
                'view invoices','create invoices','edit invoices','manage payments',
                'view orders','create orders','edit orders','manage menu',
                'view employees','create employees','edit employees','manage schedules','approve leave requests',
                'view stock','manage stock',
                'view reports','export reports',
            ],
            'Réceptionniste' => [
                'view dashboard',
                'view rooms','manage room status',
                'view reservations','create reservations','edit reservations','checkin reservations','checkout reservations','cancel reservations',
                'view clients','create clients','edit clients',
                'view invoices','create invoices','manage payments',
                'view orders','create orders','edit orders',
            ],
            'Staff' => [
                'view dashboard',
                'view rooms','manage room status',
                'view reservations',
                'view clients',
                'view orders','create orders',
                'view stock',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($rolePermissions);
        }
    }
}
