<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::create(['guard_name' => 'admin', 'name' => 'dashboard']);
        Permission::create(['guard_name' => 'admin', 'name' => 'manage student']);
        Permission::create(['guard_name' => 'admin', 'name' => 'manage instructor']);
        Permission::create(['guard_name' => 'admin', 'name' => 'manage course']);
        Permission::create(['guard_name' => 'admin', 'name' => 'manage category']);
        Permission::create(['guard_name' => 'admin', 'name' => 'manage employee']);
        Permission::create(['guard_name' => 'admin', 'name' => 'manage role']);
        Permission::create(['guard_name' => 'admin', 'name' => 'manage report']);
        Permission::create(['guard_name' => 'admin', 'name' => 'manage promotional_discount']);
        Permission::create(['guard_name' => 'admin', 'name' => 'manage promotional_banner']);
        Permission::create(['guard_name' => 'admin', 'name' => 'manage enrollments']);
        Permission::create(['guard_name' => 'admin', 'name' => 'manage system_settings']);

        Permission::create(['guard_name' => 'instructor', 'name' => 'dashboard']);
        Permission::create(['guard_name' => 'instructor', 'name' => 'manage student']);
        Permission::create(['guard_name' => 'instructor', 'name' => 'manage instructor']);
        Permission::create(['guard_name' => 'instructor', 'name' => 'manage course']);
        Permission::create(['guard_name' => 'instructor', 'name' => 'manage category']);
        Permission::create(['guard_name' => 'instructor', 'name' => 'manage employee']);
        Permission::create(['guard_name' => 'instructor', 'name' => 'manage role']);
        Permission::create(['guard_name' => 'instructor', 'name' => 'manage report']);
        Permission::create(['guard_name' => 'instructor', 'name' => 'manage promotional_discount']);
        Permission::create(['guard_name' => 'instructor', 'name' => 'manage promotional_banner']);
        Permission::create(['guard_name' => 'instructor', 'name' => 'manage enrollments']);
        Permission::create(['guard_name' => 'instructor', 'name' => 'manage system_settings']);

        Permission::create(['guard_name' => 'employee', 'name' => 'dashboard']);
        Permission::create(['guard_name' => 'employee', 'name' => 'manage student']);
        Permission::create(['guard_name' => 'employee', 'name' => 'manage instructor']);
        Permission::create(['guard_name' => 'employee', 'name' => 'manage course']);
        Permission::create(['guard_name' => 'employee', 'name' => 'manage category']);
        Permission::create(['guard_name' => 'employee', 'name' => 'manage employee']);
        Permission::create(['guard_name' => 'employee', 'name' => 'manage role']);
        Permission::create(['guard_name' => 'employee', 'name' => 'manage report']);
        Permission::create(['guard_name' => 'employee', 'name' => 'manage promotional_discount']);
        Permission::create(['guard_name' => 'employee', 'name' => 'manage promotional_banner']);
        Permission::create(['guard_name' => 'employee', 'name' => 'manage enrollments']);
        Permission::create(['guard_name' => 'employee', 'name' => 'manage system_settings']);


        // Permission::create(['name' => 'view users']);
        // Permission::create(['name' => 'create users']);
        // Permission::create(['name' => 'edit users']);
        // Permission::create(['name' => 'delete users']);

        // Permission::create(['name' => 'view enrollments']);
        // Permission::create(['name' => 'create enrollments']);
        // Permission::create(['name' => 'edit enrollments']);
        // Permission::create(['name' => 'delete enrollments']);

        // Permission::create(['name' => 'view roles']);
        // Permission::create(['name' => 'create roles']);
        // Permission::create(['name' => 'edit roles']);
        // Permission::create(['name' => 'delete roles']);

        // Permission::create(['name' => 'view employees']);
        // Permission::create(['name' => 'create employees']);
        // Permission::create(['name' => 'edit employees']);
        // Permission::create(['name' => 'delete employees']);

        // Permission::create(['name' => 'view instructors']);
        // Permission::create(['name' => 'create instructors']);
        // Permission::create(['name' => 'edit instructors']);
        // Permission::create(['name' => 'delete instructors']);

        // Permission::create(['name' => 'view students']);
        // Permission::create(['name' => 'create students']);
        // Permission::create(['name' => 'edit students']);
        // Permission::create(['name' => 'delete students']);

        // Permission::create(['name' => 'view courses']);
        // Permission::create(['name' => 'create courses']);
        // Permission::create(['name' => 'edit courses']);
        // Permission::create(['name' => 'delete courses']);

        // Permission::create(['name' => 'view categories']);
        // Permission::create(['name' => 'create categories']);
        // Permission::create(['name' => 'edit categories']);
        // Permission::create(['name' => 'delete categories']);

        // Permission::create(['name' => 'view promotional_discounts']);
        // Permission::create(['name' => 'create promotional_discounts']);
        // Permission::create(['name' => 'edit promotional_discounts']);
        // Permission::create(['name' => 'delete promotional_discounts']);

        // Permission::create(['name' => 'view promotional_banners']);
        // Permission::create(['name' => 'create promotional_banners']);
        // Permission::create(['name' => 'edit promotional_banners']);
        // Permission::create(['name' => 'delete promotional_banners']);


    }
}
