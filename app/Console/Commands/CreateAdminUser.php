<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Membuat akun Admin PROCOMA 2026';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nama admin'));
        $email = strtolower(trim((string) $this->ask('Email admin')));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Nama atau format email tidak valid.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error(
                'Email sudah terdaftar. Akun yang ada tidak diubah.'
            );

            return self::FAILURE;
        }

        $password = (string) $this->secret('Kata sandi admin (minimal 8 karakter)');
        $confirmation = (string) $this->secret('Ulangi kata sandi admin');

        if (strlen($password) < 8 || $password !== $confirmation) {
            $this->error(
                'Kata sandi minimal 8 karakter dan kedua input harus sama.'
            );

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->info('Akun Admin PROCOMA 2026 berhasil dibuat.');

        return self::SUCCESS;
    }
}