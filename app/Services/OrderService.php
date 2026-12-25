<?php

namespace App\Services;

use App\Jobs\SendDiscordWebhook;
use App\Models\DownloadToken;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrderService
{
    // ------------------------------------------------------------------ //
    //  Buat order baru
    // ------------------------------------------------------------------ //

    public function createOrder(array $data, array $items): Order
    {
        $order = DB::transaction(function () use ($data, $items) {
            $orderCode = 'KP-'.strtoupper(Str::ulid());
            $total     = 0;
            $resolvedItems = [];

            foreach ($items as $item) {
                $product = Product::where('id', $item['product_id'])
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->firstOrFail();

                $qty    = $item['quantity'] ?? 1;
                $total += $product->price * $qty;

                $resolvedItems[] = [
                    'product_id'            => $product->id,
                    'product_name_snapshot' => $product->name,
                    'price_snapshot'        => $product->price,
                    'license_type'          => $item['license_type'] ?? 'standard',
                    'quantity'              => $qty,
                    'download_access'       => true,
                    'downloads_total'       => 5,
                    'downloads_remaining'   => 5,
                ];
            }

            $order = Order::create([
                'order_code'     => $orderCode,
                'buyer_name'     => $data['buyer_name'],
                'buyer_email'    => $data['buyer_email'] ?? null,
                'discord_tag'    => $data['discord_tag'],
                'server_name'    => $data['server_name'] ?? null,
                'payment_method' => $data['payment_method'] ?? 'discord_manual',
                'payment_status' => 'pending',
                'total_amount'   => $total,
                'notes'          => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($resolvedItems);

            return $order;
        });

        // Webhook dijalankan di luar transaksi, via queue — Discord down tidak menggagalkan order
        $webhook = config('services.discord.webhook');
        if ($webhook) {
            $msg = "🟠 **Order Baru KP Store** `{$order->order_code}`\n"
                ."Pembeli: **{$order->buyer_name}** (`{$order->discord_tag}`)\n"
                .'Total: **Rp '.number_format($order->total_amount, 0, ',', '.')."**\n"
                ."Status: `pending`";
            SendDiscordWebhook::dispatch($webhook, $msg);
        }

        return $order;
    }

    // ------------------------------------------------------------------ //
    //  Approve order → tandai paid (token dibuat on-demand saat unduh)
    // ------------------------------------------------------------------ //

    public function markPaid(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $fresh = Order::lockForUpdate()->findOrFail($order->id);

            if ($fresh->payment_status !== 'pending') {
                return; // idempoten: hanya proses dari pending
            }

            $fresh->update(['payment_status' => 'paid', 'paid_at' => now()]);
            $fresh->load('items');

            // Naikkan sales_count satu kali per approve
            foreach ($fresh->items as $item) {
                Product::where('id', $item->product_id)->increment('sales_count', $item->quantity);
            }
        });
    }

    // ------------------------------------------------------------------ //
    //  Buat token unduhan on-demand (dipanggil dari halaman Cek Pesanan)
    //
    //  Alur:
    //    1. Pembeli buka /order/{kode} → klik "Unduh"
    //    2. POST /order/{kode}/download/{itemId} → createDownloadToken()
    //    3. downloads_remaining dikurangi 1; token berlaku 15 menit, 1x pakai
    //    4. Pembeli langsung diarahkan ke /download/{token}
    //    5. Jika unduhan terputus, pembeli bisa minta token baru selama kuota > 0
    // ------------------------------------------------------------------ //

    public function createDownloadToken(Order $order, OrderItem $item): string
    {
        // Validasi order berstatus paid dan item milik order ini
        if ($order->payment_status !== 'paid') {
            abort(403, 'Order belum dikonfirmasi pembayarannya.');
        }
        if ($item->order_id !== $order->id) {
            abort(403, 'Item bukan bagian dari order ini.');
        }
        if (! $item->download_access) {
            abort(403, 'Akses unduhan dicabut untuk item ini.');
        }

        $plainToken = null;

        DB::transaction(function () use ($item, &$plainToken) {
            $fresh = OrderItem::lockForUpdate()->findOrFail($item->id);

            if ($fresh->downloads_remaining <= 0) {
                abort(429, 'Kuota unduhan habis. Hubungi admin dengan kode order.');
            }

            $fresh->decrement('downloads_remaining');

            $plain = Str::random(64);
            DownloadToken::create([
                'order_item_id' => $fresh->id,
                'token_hash'    => hash('sha256', $plain),
                'expires_at'    => now()->addMinutes(15),
                'max_uses'      => 1,
                'used_count'    => 0,
            ]);

            $plainToken = $plain;
        });

        return $plainToken;
    }

    // ------------------------------------------------------------------ //
    //  Batalkan order (pending → cancelled)
    // ------------------------------------------------------------------ //

    public function cancelOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $fresh = Order::lockForUpdate()->findOrFail($order->id);

            if (! in_array($fresh->payment_status, ['pending'])) {
                abort(422, 'Hanya order berstatus pending yang bisa dibatalkan.');
            }

            $fresh->update([
                'payment_status' => 'cancelled',
                'cancelled_at'   => now(),
            ]);
        });
    }

    // ------------------------------------------------------------------ //
    //  Refund order (paid → refunded) — cabut akses unduhan
    // ------------------------------------------------------------------ //

    public function refundOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $fresh = Order::lockForUpdate()->findOrFail($order->id);

            if ($fresh->payment_status !== 'paid') {
                abort(422, 'Hanya order berstatus paid yang bisa di-refund.');
            }

            $fresh->update([
                'payment_status' => 'refunded',
                'refunded_at'    => now(),
            ]);

            // Cabut akses unduhan semua item
            $fresh->items()->update(['download_access' => false, 'downloads_remaining' => 0]);

            // Batalkan semua token yang belum kedaluwarsa
            DownloadToken::whereIn('order_item_id', $fresh->items()->pluck('id'))
                ->where('expires_at', '>', now())
                ->update(['expires_at' => now()]);

            // Koreksi sales_count
            foreach ($fresh->items as $item) {
                Product::where('id', $item->product_id)
                    ->decrement('sales_count', $item->quantity);
            }
        });
    }
}
