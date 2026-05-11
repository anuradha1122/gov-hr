<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view dashboard',

            'view users',
            'create users',
            'update users',
            'delete users',

            'view roles',
            'create roles',
            'update roles',
            'delete roles',
            'manage permissions',

            'view office levels',
            'create office levels',
            'update office levels',
            'delete office levels',

            'view offices',
            'create offices',
            'update offices',
            'delete offices',

            'view office sections',
            'create office sections',
            'update office sections',
            'delete office sections',

            'view office relationships',
            'create office relationships',
            'update office relationships',
            'delete office relationships',

            'view services',
            'create services',
            'update services',
            'delete services',

            'view service grades',
            'create service grades',
            'update service grades',
            'delete service grades',

            'view positions',
            'create positions',
            'update positions',
            'delete positions',

            'view persons',
            'create persons',
            'update persons',
            'delete persons',

            'view government officials',
            'create government officials',
            'update government officials',
            'delete government officials',

            'view service appointments',
            'create service appointments',
            'update service appointments',
            'delete service appointments',

            'view grade histories',
            'create grade histories',
            'update grade histories',
            'delete grade histories',

            'view office assignments',
            'create office assignments',
            'update office assignments',
            'delete office assignments',

            'view position appointments',
            'create position appointments',
            'update position appointments',
            'delete position appointments',

            'view leave types',
            'create leave types',
            'update leave types',
            'delete leave types',

            'view leave requests',
            'create leave requests',
            'update leave requests',
            'approve leave requests',
            'reject leave requests',
            'cancel leave requests',

            'view hr reports',
            'export hr reports',
            'view leave reports',
            'export leave reports',

            'view audit logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $superAdmin = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        $ministryAdmin = Role::firstOrCreate([
            'name' => 'Ministry Admin',
            'guard_name' => 'web',
        ]);

        $provincialAdmin = Role::firstOrCreate([
            'name' => 'Provincial Admin',
            'guard_name' => 'web',
        ]);

        $districtAdmin = Role::firstOrCreate([
            'name' => 'District Admin',
            'guard_name' => 'web',
        ]);

        $divisionalAdmin = Role::firstOrCreate([
            'name' => 'Divisional Admin',
            'guard_name' => 'web',
        ]);

        $officeAdmin = Role::firstOrCreate([
            'name' => 'Office Admin',
            'guard_name' => 'web',
        ]);

        $hrOfficer = Role::firstOrCreate([
            'name' => 'HR Officer',
            'guard_name' => 'web',
        ]);

        $leaveOfficer = Role::firstOrCreate([
            'name' => 'Leave Officer',
            'guard_name' => 'web',
        ]);

        $viewer = Role::firstOrCreate([
            'name' => 'Viewer',
            'guard_name' => 'web',
        ]);

        $superAdmin->syncPermissions($permissions);

        $ministryAdmin->syncPermissions([
            'view dashboard',
            'view offices',
            'create offices',
            'update offices',
            'view office sections',
            'create office sections',
            'update office sections',
            'view government officials',
            'create government officials',
            'update government officials',
            'view hr reports',
            'export hr reports',
        ]);

        $provincialAdmin->syncPermissions([
            'view dashboard',
            'view offices',
            'view office sections',
            'view government officials',
            'create government officials',
            'update government officials',
            'view hr reports',
            'export hr reports',
        ]);

        $districtAdmin->syncPermissions([
            'view dashboard',
            'view offices',
            'view office sections',
            'view government officials',
            'create government officials',
            'update government officials',
            'view hr reports',
            'export hr reports',
        ]);

        $divisionalAdmin->syncPermissions([
            'view dashboard',
            'view offices',
            'view office sections',
            'view government officials',
            'create government officials',
            'update government officials',
            'view hr reports',
        ]);

        $officeAdmin->syncPermissions([
            'view dashboard',
            'view office sections',
            'view government officials',
            'create government officials',
            'update government officials',
        ]);

        $hrOfficer->syncPermissions([
            'view dashboard',
            'view persons',
            'create persons',
            'update persons',
            'view government officials',
            'create government officials',
            'update government officials',
            'view service appointments',
            'create service appointments',
            'update service appointments',
            'view grade histories',
            'create grade histories',
            'update grade histories',
            'view office assignments',
            'create office assignments',
            'update office assignments',
            'view position appointments',
            'create position appointments',
            'update position appointments',
        ]);

        $leaveOfficer->syncPermissions([
            'view dashboard',
            'view leave types',
            'view leave requests',
            'create leave requests',
            'update leave requests',
            'approve leave requests',
            'reject leave requests',
            'cancel leave requests',
            'view leave reports',
        ]);

        $viewer->syncPermissions([
            'view dashboard',
            'view offices',
            'view office sections',
            'view services',
            'view service grades',
            'view positions',
            'view government officials',
            'view hr reports',
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@govhr.test'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );

        $admin->assignRole($superAdmin);
    }
}
