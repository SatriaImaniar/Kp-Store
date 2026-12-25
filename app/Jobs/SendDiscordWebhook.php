<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Kirim notifikasi ke webhook Discord secara asinkron (tidak di dalam transaksi DB).
 *
 * Dispatch via: SendDiscordWebhook::dispatch($url, $content)
 *
 * - Tidak dijalankan di dalam DB::transaction (menghindari lock timeout).
 * - Timeout pendek (5 detik) agar worker tidak ter-blok lama.
 * - Gagal silently: Discord down tidak boleh menggagalkan order.
 */
class SendDiscordWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 10;

    public int $tries = 2;

    public function __construct(
        private readonly string $webhookUrl,
        private readonly string $content,
    ) {}

    public function handle(): void
    {
        if (empty($this->webhookUrl)) {
            return;
        }

        try {
            Http::timeout(5)->post($this->webhookUrl, [
                'content'          => $this->content,
                'allowed_mentions' => ['parse' => []],
            ]);
        } catch (\Throwable $e) {
            // Log tapi jangan re-throw — Discord down tidak boleh menggagalkan proses bisnis
            Log::warning('Discord webhook gagal: '.$e->getMessage(), ['url' => $this->webhookUrl]);
        }
    }
}
