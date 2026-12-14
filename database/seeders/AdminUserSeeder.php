<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = (string) env('ADMIN_PASSWORD', '');

        if (trim($password) === '') {
            throw new RuntimeException(
                'ADMIN_PASSWORD belum diisi di environment (.env). AdminUserSeeder dibatalkan dan tidak membuat akun admin.'
            );
        }

        $username = trim((string) env('ADMIN_USERNAME', 'admin_pixelab'));
        $name = trim((string) env('ADMIN_NAME', 'PIXELAB Admin'));
        $email = trim((string) env('ADMIN_EMAIL', 'admin@pixelab.local'));
        $forceReset = filter_var(env('ADMIN_FORCE_RESET_PASSWORD', false), FILTER_VALIDATE_BOOLEAN);

        $user = User::where('username', $username)->first();

        if (! $user) {
            User::create([
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]);

            return;
        }

        $updates = [
            'name' => $name,
            'email' => $email,
            'role' => 'admin',
        ];

        if ($forceReset) {
            $updates['password'] = Hash::make($password);
        }

        $user->update($updates);
    }
}