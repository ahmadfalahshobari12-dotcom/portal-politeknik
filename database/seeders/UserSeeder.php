<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminName = config('portal.admin.name');
        $adminEmail = config('portal.admin.email');
        $adminPassword = config('portal.admin.password');

        if (blank($adminName) || blank($adminEmail) || blank($adminPassword)) {
            throw new RuntimeException(
                'ADMIN_NAME, ADMIN_EMAIL, dan ADMIN_PASSWORD wajib diisi di .env sebelum menjalankan seeder.'
            );
        }

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => $adminName,
                'password' => Hash::make($adminPassword),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        $editorEmail = config('portal.editor.email');
        $editorPassword = config('portal.editor.password');

        User::updateOrCreate(
            ['email' => $editorEmail],
            [
                'name' => config('portal.editor.name', 'Editor Portal'),
                'password' => Hash::make($editorPassword),
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );
    }
}
