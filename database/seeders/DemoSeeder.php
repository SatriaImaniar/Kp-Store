<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

/**
 * Seeder demo — HANYA untuk environment lokal / testing.
 * JANGAN jalankan di produksi.
 *
 * Berisi: produk contoh + ZIP dummy + testimoni contoh.
 * Kategori sudah ditangani CategorySeeder.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $catMap = Category::pluck('id', 'slug');

        $products = [
            [
                'category_slug'     => 'mod-grafik-pack',
                'name'              => 'Mod Grafik Pack V1 FiveM',
                'slug'              => 'mod-grafik-pack-v1-fivem',
                'short_description' => 'Paket visual dasar: color grading bersih, shadow presisi, dan optimasi FPS untuk server roleplay.',
                'description'       => 'Mod Grafik Pack V1 dirancang untuk pemilik server yang ingin meningkatkan kedalaman visual tanpa mengorbankan frame rate pemain mid-end.',
                'price'             => 75000,
                'compare_at_price'  => 100000,
                'version'           => 'v1.4.2',
                'compatibility'     => 'FiveM Build 3095+',
                'min_fivem_build'   => 3095,
                'supported_frameworks' => ['ESX', 'QBCore', 'standalone'],
                'performance_impact'   => 'low',
                'file_size'         => '38 MB',
                'is_featured'       => true,
                'features'          => ['Timecycle & Visualsettings terkalibrasi', 'Anti-overexposed night lighting', 'Optimasi partikel hujan & debu', 'Preset Reshade opsional'],
                'requirements'      => ['FiveM Client stable', 'Tidak bentrok dengan NVE/QuantV kecuali diatur manual'],
                'changelog'         => [['version' => 'v1.4.2', 'date' => '2026-11-10', 'note' => 'Penyesuaian gamma malam & fiksasi shadow artifact']],
            ],
            [
                'category_slug'     => 'mod-grafik-pack',
                'name'              => 'Mod Grafik Pack V2 FiveM',
                'slug'              => 'mod-grafik-pack-v2-fivem',
                'short_description' => 'Peningkatan warna sinematik, bloom terkontrol, dan detail aspal HD.',
                'description'       => 'V2 menghadirkan keseimbangan kontras siang-malam dengan kurva warna lebih natural.',
                'price'             => 95000,
                'compare_at_price'  => 125000,
                'version'           => 'v2.1.0',
                'compatibility'     => 'FiveM Build 3095+',
                'min_fivem_build'   => 3095,
                'supported_frameworks' => ['ESX', 'QBCore', 'Qbox', 'standalone'],
                'performance_impact'   => 'medium',
                'file_size'         => '52 MB',
                'is_featured'       => true,
                'features'          => ['Kurva warna sinematik', 'Detail tekstur aspal & refleksi', 'Bloom lampu kota terkontrol'],
                'requirements'      => ['Disarankan GPU 4GB VRAM+'],
                'changelog'         => [['version' => 'v2.1.0', 'date' => '2026-11-22', 'note' => 'Tuning ulang reflection kendaraan']],
            ],
            [
                'category_slug'     => 'mod-grafik-pack',
                'name'              => 'Mod Grafik Pack V3 FiveM',
                'slug'              => 'mod-grafik-pack-v3-fivem',
                'short_description' => 'Edisi paling tajam: lighting realistis, kontras tinggi, profil adaptif.',
                'description'       => 'V3 adalah paket terlengkap KP Store dengan preset adaptif high/low.',
                'price'             => 120000,
                'compare_at_price'  => 160000,
                'version'           => 'v3.0.0',
                'compatibility'     => 'FiveM Build 3258+',
                'min_fivem_build'   => 3258,
                'supported_frameworks' => ['ESX', 'QBCore', 'Qbox', 'standalone'],
                'performance_impact'   => 'high',
                'file_size'         => '64 MB',
                'is_featured'       => true,
                'features'          => ['Lighting realistis & volumetric fog', 'Profil High-End & Balanced'],
                'requirements'      => ['FiveM Client', 'Backup folder mods sebelum instalasi'],
                'changelog'         => [['version' => 'v3.0.0', 'date' => '2026-12-01', 'note' => 'Rilis perdana V3']],
            ],
            [
                'category_slug'     => 'citizen-character',
                'name'              => 'Paket Citizen & Tutorial Instalasi FiveM',
                'slug'              => 'paket-citizen-tutorial-fivem',
                'short_description' => 'Template karakter citizen rapi + panduan pemasangan untuk server roleplay.',
                'description'       => 'Paket citizen mencakup preset wajah, pakaian, dan konfigurasi dasar karakter roleplay.',
                'price'             => 50000,
                'compare_at_price'  => null,
                'version'           => 'v1.2',
                'compatibility'     => 'FiveM Build 3095+',
                'min_fivem_build'   => 3095,
                'supported_frameworks' => ['ESX', 'QBCore'],
                'performance_impact'   => 'low',
                'file_size'         => '24 MB',
                'is_featured'       => true,
                'features'          => ['Preset karakter pria & wanita', 'Tutorial video instalasi'],
                'requirements'      => ['Akses server key / admin server'],
                'changelog'         => [['version' => 'v1.2', 'date' => '2026-12-05', 'note' => 'Update panduan skinchanger terbaru']],
            ],
        ];

        Storage::disk('downloads')->makeDirectory('');

        foreach ($products as $p) {
            $catSlug = $p['category_slug'];
            unset($p['category_slug']);
            $p['category_id']    = $catMap[$catSlug];
            $zipFilename         = $p['slug'].'.zip';
            $p['download_file_path'] = $zipFilename;
            $p['thumbnail_path'] = 'products/'.$p['slug'].'.jpg';

            $fullZipPath = Storage::disk('downloads')->path($zipFilename);
            if (! file_exists($fullZipPath)) {
                $zip = new ZipArchive;
                if ($zip->open($fullZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                    $zip->addFromString('README.txt', "KP Store — {$p['name']} ({$p['version']})\nFile DEMO untuk pengujian.\n");
                    $zip->addFromString('fxmanifest.lua', "fx_version 'cerulean'\ngame 'gta5'\n");
                    $zip->close();
                }
            }

            Product::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // Testimoni demo — HAPUS sebelum rilis, ganti dengan testimoni dari order nyata
        $testimonials = [
            ['buyer_name' => 'Raka',  'server_name' => 'Los Santos Street RP',  'role' => 'Server Owner',   'content' => 'Mod Grafik Pack V2 bikin suasana malam kota jauh lebih hidup, FPS pemain tetap stabil di 60+.', 'rating' => 5],
            ['buyer_name' => 'Dimas', 'server_name' => 'Nusantara Roleplay',     'role' => 'Head Admin',     'content' => 'Pack V3 rapi banget struktur filenya, tidak ada konflik dengan MLO yang sudah terpasang.',    'rating' => 5],
            ['buyer_name' => 'Bagas', 'server_name' => 'Jogja Drift Community',  'role' => 'Community Lead', 'content' => 'Paket Citizen + handling sesuai ekspektasi. Support tiketnya responsif.',                     'rating' => 5],
        ];
        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(
                ['buyer_name' => $t['buyer_name'], 'server_name' => $t['server_name']],
                $t
            );
        }
    }
}
