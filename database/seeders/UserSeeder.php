<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        if (filled($adminEmail) && filled($adminPassword)) {
            User::firstOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => 'Administrator Poliban',
                    'password' => $adminPassword,
                    'role' => User::ROLE_ADMIN,
                ],
            );
        } else {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD belum diisi di .env; akun admin dilewati.');
        }

        $editorEmail = env('EDITOR_EMAIL');
        $editorPassword = env('EDITOR_PASSWORD');

        if (filled($editorEmail) && filled($editorPassword)) {
            User::firstOrCreate(
                ['email' => $editorEmail],
                [
                    'name' => 'Editor Poliban',
                    'password' => $editorPassword,
                    'role' => User::ROLE_EDITOR,
                ],
            );
        } else {
            $this->command?->warn('EDITOR_EMAIL / EDITOR_PASSWORD belum diisi di .env; akun editor dilewati.');
        }
    }
}
