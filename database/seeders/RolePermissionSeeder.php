<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $administrator = Role::findByName('administrator', 'web');
        $pegawai = Role::findByName('pegawai', 'web');
        $customer = Role::findByName('customer', 'web');

        $administrator->syncPermissions([
            'view products',
            'create products',
            'edit products',
            'delete products',
            'view orders',
            'manage orders',
            'view transactions',
            'manage transactions',
            'manage users',
            'manage roles',
            'manage permissions',
        ]);

        $pegawai->syncPermissions([
            'view products',
            'create products',
            'edit products',
            'view orders',
            'manage orders',
            'view transactions',
            'manage transactions',
        ]);

        $customer->syncPermissions([
            'view products',
            'view orders',
        ]);
    }
}
