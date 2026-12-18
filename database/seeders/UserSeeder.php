<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $users = [
            [
                'fullname' => 'Administrator LaraPress',
                'username' => 'admin',
                'email' => 'admin@larapress.test',
                'password' => Hash::make('AdminLaraPress123!'),
                'job' => 'Lead Editor & System Architect',
                'bio' => 'Pengelola utama platform publikasi artikel dan tutorial teknologi LaraPress.',
                'website' => 'https://larapress.test',
                'role' => 'superadmin',
            ],
            [
                'fullname' => 'Redaksi Editorial',
                'username' => 'editor',
                'email' => 'editor@larapress.test',
                'password' => Hash::make('EditorLaraPress123!'),
                'job' => 'Senior Managing Editor',
                'bio' => 'Mengkurasi artikel Laravel, DevOps, dan arsitektur perangkat lunak.',
                'website' => null,
                'role' => 'editor',
            ],
            [
                'fullname' => 'Penulis Kontributor',
                'username' => 'penulis',
                'email' => 'penulis@larapress.test',
                'password' => Hash::make('AuthorLaraPress123!'),
                'job' => 'Technical Writer',
                'bio' => 'Berbagi tutorial praktis PHP, database, dan pengembangan web modern.',
                'website' => null,
                'role' => 'author',
            ],
        ];

        foreach ($users as $u) {
            $existing = DB::table('users')->where('email', $u['email'])->first();
            if ($existing) {
                $userId = $existing->id;
            } else {
                $userId = DB::table('users')->insertGetId(array_merge($u, [
                    'active' => true,
                    'email_verified_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }

            $roleId = DB::table('roles')->where('name', $u['role'])->value('id');
            if ($roleId) {
                DB::table('model_has_roles')->updateOrInsert([
                    'role_id' => $roleId,
                    'model_type' => 'App\\Models\\User',
                    'model_id' => $userId,
                ]);
            }
        }
    }
}
