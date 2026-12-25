<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

/**
 * Jalankan via scheduler setiap jam.
 * Order dengan status pending yang sudah lebih dari 24 jam otomatis menjadi expired.
 */
class ExpireStaleOrders extends Command
{
    protected $signature   = 'kpstore:expire-orders';
    protected $description = 'Tandai order pending > 24 jam sebagai expired';

    public function handle(): int
    {
        $count = Order::where('payment_status', 'pending')
            ->where('created_at', '<', now()->subHours(24))
            ->update([
                'payment_status' => 'expired',
                'expired_at'     => now(),
            ]);

        $this->info("Ditandai expired: {$count} order.");

        return self::SUCCESS;
    }
}
