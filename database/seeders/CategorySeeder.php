<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * Seeder kategori — aman dijalankan di produksi.
 * Kategori adalah data master yang memang perlu ada sejak awal.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Mod Grafik Pack',    'slug' => 'mod-grafik-pack',   'tagline' => 'Visual & Lighting Overhaul FiveM', 'sort_order' => 1],
            ['name' => 'Citizen & Character','slug' => 'citizen-character',  'tagline' => 'Face, Skin & Outfit Pack Roleplay', 'sort_order' => 2],
            ['name' => 'MLO & Mapping',      'slug' => 'mlo-mapping',        'tagline' => 'Interior & Custom Map Optimized',   'sort_order' => 3],
            ['name' => 'Handling & Drift',   'slug' => 'handling-drift',     'tagline' => 'Physics & Vehicle Tuning',          'sort_order' => 4],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
