<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'posts.view',
            'posts.create',
            'posts.update',
            'posts.delete',
            'posts.restore',
            'posts.forceDelete',
            'posts.toggle',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'administrador']);
        $tecnicoRole = Role::firstOrCreate(['name' => 'tecnico']);

        $adminRole->givePermissionTo($permissions);

        $tecnicoRole->givePermissionTo(['posts.view', 'posts.toggle']);
    }
}
