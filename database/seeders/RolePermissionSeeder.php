<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $permissions = [
            'admin.access',
            'blogs.manage',
            'blogs.publish',
            'categories.manage',
            'tags.manage',
            'comments.moderate',
            'pages.manage',
            'files.manage',
            'themes.manage',
            'plugins.manage',
            'menus.manage',
            'users.manage',
            'config.manage',
        ];

        $permIds = [];
        foreach ($permissions as $perm) {
            $existing = DB::table('permissions')->where('name', $perm)->where('guard_name', 'web')->first();
            if ($existing) {
                $permIds[$perm] = $existing->id;
            } else {
                $permIds[$perm] = DB::table('permissions')->insertGetId([
                    'name' => $perm,
                    'guard_name' => 'web',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $roleMatrix = [
            'superadmin' => $permissions,
            'admin' => $permissions,
            'editor' => ['admin.access', 'blogs.manage', 'blogs.publish', 'categories.manage', 'tags.manage', 'comments.moderate', 'pages.manage', 'files.manage'],
            'author' => ['admin.access', 'blogs.manage', 'files.manage'],
            'subscriber' => [],
        ];

        foreach ($roleMatrix as $roleName => $rolePerms) {
            $role = DB::table('roles')->where('name', $roleName)->where('guard_name', 'web')->first();
            $roleId = $role ? $role->id : DB::table('roles')->insertGetId([
                'name' => $roleName,
                'guard_name' => 'web',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($rolePerms as $perm) {
                DB::table('role_has_permissions')->updateOrInsert([
                    'permission_id' => $permIds[$perm],
                    'role_id' => $roleId,
                ]);
            }
        }
    }
}
