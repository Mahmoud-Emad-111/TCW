<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::create(['guard_name' => 'admin', 'name' => 'super-admin']);
        $role->givePermissionTo(Permission::where('guard_name', 'admin')->get());
        $role2 = Role::create(['guard_name' => 'instructor', 'name' => 'instructor']);
        $role2->givePermissionTo(['dashboard', 'manage course', 'manage enrollments']);

        $role3 = Role::create(['guard_name' => 'employee', 'name' => 'employee']);
        $role3->givePermissionTo(['dashboard']);
    }
}
