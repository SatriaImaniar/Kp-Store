<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kaitkan testimonials ke order nyata.
 * Label "Terverifikasi" dihitung dari relasi order_id.payment_status = 'paid',
 * bukan dari kolom is_verified yang bisa diubah manual.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            // Nullable karena data lama belum punya order
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete()->after('id');
            // is_verified dihapus — computed dari order_id
            $table->dropColumn('is_verified');
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropColumn('order_id');
            $table->boolean('is_verified')->default(true)->after('rating');
        });
    }
};
