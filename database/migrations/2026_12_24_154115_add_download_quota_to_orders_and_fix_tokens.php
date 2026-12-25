<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Model token baru: hak unduh berbasis kuota per order_item (bukan per token awal).
 *
 * Alur lama  : token dibuat saat admin approve, berlaku 7 hari, 5x/token.
 *              Masalah: halaman Cek Pesanan tidak bisa menyusun ulang URL download karena
 *              token hanya tersimpan sebagai SHA-256.
 *
 * Alur baru  : download_tokens sekarang dibuat on-demand saat pembeli klik tombol Unduh
 *              di halaman Cek Pesanan (POST /order/{kode}/download/{itemId}).
 *              - Token berlaku 15 menit, 1x unduhan (cukup untuk satu sesi download).
 *              - Hak unduh = order berstatus 'paid' + order_items.downloads_remaining > 0.
 *              - downloads_remaining dikurangi saat token dibuat, bukan saat digunakan.
 *              - Unduhan yang terputus tidak membuang jatah karena token expired < 15 mnt
 *                yang belum dipakai bisa diminta ulang selama kuota masih ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Tambah kuota unduhan per order_item
        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedSmallInteger('downloads_total')->default(5)->after('download_access');
            $table->unsignedSmallInteger('downloads_remaining')->default(5)->after('downloads_total');
        });

        // Kolom noindex pada orders & tiket (token di URL adalah rahasia)
        // — ditangani via meta tag Blade, tidak perlu kolom DB
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['downloads_total', 'downloads_remaining']);
        });
    }
};
