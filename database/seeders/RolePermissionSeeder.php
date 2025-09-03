<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Illuminate\Contracts\Container\BindingResolutionException;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


    public function run(): void
    {
        Permission::create(['name' => 'manage_users']);
        Permission::create(['name' => 'create_content']);
        Permission::create(['name' => 'edit_content']);
        Permission::create(['name' => 'delete_content']);

        $admin = Role::create(['name' => 'admin']);
        $editor = Role::create(['name' => 'editor']);
        $reviewer = Role::create(['name' => 'reviewer']);
        $developerFree = Role::create(['name' => 'developer_free']);
        $developerPro = Role::create(['name' => 'developer_pro']);
        $developerEnterprise = Role::create(['name' => 'developer_enterprise']);

        $admin->givePermissionTo(['manage_users', 'create_content', 'edit_content', 'delete_content']);
        $editor->givePermissionTo(['create_content', 'edit_content']);
        $reviewer->givePermissionTo(['edit_content']);
    }

}
