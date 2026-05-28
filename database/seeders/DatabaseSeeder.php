<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view dashboard',
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            'view products',
            'create products',
            'edit products',
            'delete products',
            'view users',
            'edit users',
            'delete users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $manager = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);
        $customer = Role::firstOrCreate(['name' => 'Customer', 'guard_name' => 'web']);

        $admin->syncPermissions($permissions);
        $manager->syncPermissions([
            'view dashboard',
            'view categories',
            'create categories',
            'edit categories',
            'view products',
            'create products',
            'edit products',
        ]);
        $customer->syncPermissions([]);

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => Hash::make('password')]
        );
        $managerUser = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            ['name' => 'Manager User', 'password' => Hash::make('password')]
        );
        $customerUser = User::firstOrCreate(
            ['email' => 'customer@example.com'],
            ['name' => 'Customer User', 'password' => Hash::make('password')]
        );

        $adminUser->syncRoles(['Admin']);
        $managerUser->syncRoles(['Manager']);
        $customerUser->syncRoles(['Customer']);

        $categories = collect(['Electronics', 'Fashion', 'Home Decor'])->map(fn ($name) => Category::firstOrCreate([
            'slug' => Category::makeSlug($name),
        ], [
            'name' => $name,
            'status' => true,
        ]));

        foreach ($categories as $category) {
            Product::firstOrCreate([
                'slug' => Product::makeSlug($category->name.' Sample Product'),
            ], [
                'category_id' => $category->id,
                'name' => $category->name.' Sample Product',
                'description' => 'A high quality product created for initial testing and frontend display.',
                'price' => 999,
                'image' => null,
                'status' => true,
            ]);
        }
    }
}
