<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori aman dijalankan di mana saja
        $this->call(CategorySeeder::class);

        if (app()->isLocal() || app()->runningUnitTests()) {
            // Admin dev — JANGAN di produksi; gunakan: php artisan kpstore:create-admin
            User::updateOrCreate(
                ['email' => 'admin@kpstore.local'],
                [
                    'name'     => 'KP Store Admin (Dev)',
                    'password' => Hash::make('KpStoreDev@local!2026'),
                    'is_admin' => true,
                ]
            );

            // Produk demo, ZIP dummy, testimoni placeholder
            $this->call(DemoSeeder::class);
        }
    }
}
