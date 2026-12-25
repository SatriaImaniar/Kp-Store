<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel audit log untuk aksi admin: approve, hapus, ubah harga, reply tiket
        Schema::create('admin_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('action');               // approve_order, delete_product, update_price, reply_ticket, close_ticket
            $table->string('target_type');          // Order, Product, SupportTicket
            $table->unsignedBigInteger('target_id');
            $table->jsonb('context')->nullable();   // snapshot data sebelum/sesudah
            $table->string('ip')->nullable();
            $table->timestamps();

            $table->index(['target_type', 'target_id']);
            $table->index('created_at');
        });

        // Perpanjang panjang token_hash dari 64 ke 128 karakter (SHA-256 hex = 64, sudah cukup, tapi kita buat konsisten)
        // Dan perbaiki kolom download_tokens: expires_at fleksibel (7 hari bukan 15 menit)
        // Ini tidak perlu alter karena sudah timestamp — tidak ada perubahan skema di sini.

        // Tambah kolom cancelled_at, expired_at, refunded_at ke orders
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('cancelled_at')->nullable()->after('paid_at');
            $table->timestamp('expired_at')->nullable()->after('cancelled_at');
            $table->timestamp('refunded_at')->nullable()->after('expired_at');
        });

        // Kolom untuk melacak apakah download diizinkan bagi pembeli lama (produk nonaktif)
        Schema::table('order_items', function (Blueprint $table) {
            $table->boolean('download_access')->default(true)->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_audit_logs');
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['cancelled_at', 'expired_at', 'refunded_at']);
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('download_access');
        });
    }
};
