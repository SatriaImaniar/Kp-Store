<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Gunakan command ini untuk membuat atau me-reset password admin di produksi.
 *
 *   php artisan kpstore:create-admin
 *
 * Password tidak pernah disimpan di seeder atau kode sumber.
 */
class CreateAdminUser extends Command
{
    protected $signature   = 'kpstore:create-admin';
    protected $description = 'Buat atau perbarui akun admin KP Store secara interaktif';

    public function handle(): int
    {
        $this->info('=== Buat / Perbarui Admin KP Store ===');

        $name  = $this->ask('Nama admin');
        $email = $this->ask('Email admin');

        $validator = Validator::make(['email' => $email], ['email' => 'required|email']);
        if ($validator->fails()) {
            $this->error('Email tidak valid.');

            return self::FAILURE;
        }

        $password = $this->secret('Password (min. 12 karakter, kombinasi huruf besar, kecil, angka, simbol)');
        if (! $password || strlen($password) < 12) {
            $this->error('Password terlalu pendek (minimal 12 karakter).');

            return self::FAILURE;
        }

        /** @var User $user */
        $user = User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => Hash::make($password)]
        );

        // is_admin tidak ada di $fillable, gunakan forceFill + save
        $user->forceFill(['is_admin' => true])->save();

        $this->info("Admin \"{$user->name}\" ({$user->email}) berhasil disimpan.");
        $this->warn('Simpan password ini di password manager — tidak bisa dipulihkan dari sistem.');

        return self::SUCCESS;
    }
}
