<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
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
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        $permissions = [
            'lihat dashboard admin',
            'lihat dashboard editor',
            'lihat dashboard user',
            'kelola user',
            'kelola artikel',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole->givePermissionTo([
            'lihat dashboard admin',
            'kelola user',
            'kelola artikel',
        ]);

        $editorRole->givePermissionTo([
            'lihat dashboard editor',
            'kelola artikel',
        ]);

        $userRole->givePermissionTo([
            'lihat dashboard user',
        ]);
        $admin = User::firstOrCreate(
    ['email' => 'admin@gmail.com'],
    [
        'name' => 'Admin',
        'password' => Hash::make('password'),
    ]
    );

    $editor = User::firstOrCreate(
        ['email' => 'editor@gmail.com'],
        [
            'name' => 'Editor',
            'password' => Hash::make('password'),
        ]
    );

    $user = User::firstOrCreate(
        ['email' => 'user@gmail.com'],
        [
            'name' => 'User',
            'password' => Hash::make('password'),
        ]
    );

    $admin->assignRole('admin');
    $editor->assignRole('editor');
    $user->assignRole('user');
    }
}
