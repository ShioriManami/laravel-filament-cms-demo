<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD');

        $generatedPassword = null;
        if (empty($password)) {
            $generatedPassword = Str::random(16);
            $password = $generatedPassword;
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name'     => env('ADMIN_NAME', 'Administrator'),
                'password' => Hash::make($password),
                'is_admin' => true,
            ]
        );

        if ($generatedPassword) {
            $this->command->warn('=========================================================');
            $this->command->warn('Admin user created with auto-generated password.');
            $this->command->warn("Email:    {$email}");
            $this->command->warn("Password: {$generatedPassword}");
            $this->command->warn('Save this password — it will NOT be shown again.');
            $this->command->warn('Set ADMIN_PASSWORD in .env to use a custom one.');
            $this->command->warn('=========================================================');
        }
    }
}
