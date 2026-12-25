<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambah kolom filter spesifik FiveM ke tabel products.
 * Sebelumnya hanya ada `compatibility` sebagai teks bebas.
 * Sekarang ada kolom terstruktur agar bisa difilter di katalog.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Build minimum FiveM (mis. 3095, 3258)
            $table->unsignedInteger('min_fivem_build')->nullable()->after('compatibility');

            // Framework yang didukung: array JSON (mis. ["ESX","QBCore","standalone"])
            $table->jsonb('supported_frameworks')->nullable()->after('min_fivem_build');

            // Dampak performa: low / medium / high
            $table->string('performance_impact', 20)->nullable()->after('supported_frameworks');

            // Indeks untuk filter
            $table->index('min_fivem_build');
            $table->index('performance_impact');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['min_fivem_build']);
            $table->dropIndex(['performance_impact']);
            $table->dropColumn(['min_fivem_build', 'supported_frameworks', 'performance_impact']);
        });
    }
};
