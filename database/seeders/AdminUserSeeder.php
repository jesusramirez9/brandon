<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Crea (o actualiza) el usuario administrador desde ADMIN_EMAIL / ADMIN_PASSWORD.
     */
    public function run(): void
    {
        $email = config('services.admin.email');
        $password = config('services.admin.password');

        if (blank($password)) {
            $password = Str::password(16);
            $this->command?->warn("ADMIN_PASSWORD no está definido. Contraseña generada para {$email}: {$password}");
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('services.admin.name', 'Administrador'),
                'password' => $password,
                'email_verified_at' => now(),
            ],
        );
    }
}
