<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // create roles
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleEditor = Role::firstOrCreate(['name' => 'editor']);
        $roleAuthor = Role::firstOrCreate(['name' => 'author']);

        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@headlinecore.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole($roleAdmin);

        // Create Editor User
        $editor = User::firstOrCreate(
            ['email' => 'editor@headlinecore.test'],
            [
                'name' => 'Editor User',
                'password' => Hash::make('password'),
            ]
        );
        $editor->assignRole($roleEditor);

        // Create Author User
        $author = User::firstOrCreate(
            ['email' => 'author@headlinecore.test'],
            [
                'name' => 'Author User',
                'password' => Hash::make('password'),
            ]
        );
        $author->assignRole($roleAuthor);
    }
}
