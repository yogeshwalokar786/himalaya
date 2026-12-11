<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'Manage Projects', 'slug' => 'projects.manage', 'module' => 'Projects'],
            ['name' => 'Manage Media', 'slug' => 'media.manage', 'module' => 'Media'],
            ['name' => 'Manage Blogs', 'slug' => 'blogs.manage', 'module' => 'Blogs'],
            ['name' => 'Manage Careers', 'slug' => 'careers.manage', 'module' => 'Careers'],
            ['name' => 'Manage Enquiries', 'slug' => 'enquiries.manage', 'module' => 'Enquiries'],
            ['name' => 'Manage Admins & Staff', 'slug' => 'admins.manage', 'module' => 'Access Control'],
            ['name' => 'Manage Roles & Permissions', 'slug' => 'roles.manage', 'module' => 'Access Control'],
        ];

        $permIds = [];
        foreach ($permissions as $perm) {
            $record = Permission::updateOrCreate(
                ['slug' => $perm['slug']],
                ['name' => $perm['name'], 'module' => $perm['module']]
            );
            $permIds[$perm['slug']] = $record->id;
        }

        $superAdminRole = Role::updateOrCreate(
            ['slug' => 'super-admin'],
            [
                'name' => 'Super Admin',
                'description' => 'Full unrestricted access across all modules, admins, staff, and roles.',
                'is_system' => true,
            ]
        );
        $superAdminRole->permissions()->sync(array_values($permIds));

        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'description' => 'Manages projects, media, blogs, careers, and client enquiries.',
                'is_system' => true,
            ]
        );
        $adminRole->permissions()->sync([
            $permIds['projects.manage'],
            $permIds['media.manage'],
            $permIds['blogs.manage'],
            $permIds['careers.manage'],
            $permIds['enquiries.manage'],
        ]);

        $staffRole = Role::updateOrCreate(
            ['slug' => 'staff'],
            [
                'name' => 'Staff',
                'description' => 'Handles customer enquiries and career applications.',
                'is_system' => false,
            ]
        );
        $staffRole->permissions()->sync([
            $permIds['enquiries.manage'],
            $permIds['careers.manage'],
        ]);

        $editorRole = Role::updateOrCreate(
            ['slug' => 'editor'],
            [
                'name' => 'Content Editor',
                'description' => 'Publishes and updates media clippings and blog articles.',
                'is_system' => false,
            ]
        );
        $editorRole->permissions()->sync([
            $permIds['media.manage'],
            $permIds['blogs.manage'],
        ]);

        Admin::updateOrCreate(
            ['email' => 'admin@himalayainfra.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('Admin@12345'),
                'role_id' => $superAdminRole->id,
                'is_active' => true,
                'is_super_admin' => true,
            ]
        );
    }
}
