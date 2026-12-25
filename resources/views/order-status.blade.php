@extends('layouts.app')

@section('title', 'Status Order ' . $order->order_code . ' — KP Store')

@section('meta_noindex')
<meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="kp-container pt-10 max-w-3xl space-y-6">
    <div class="kp-panel p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-steel pb-5">
            <div>
                <span class="text-xs uppercase tracking-wider text-mist">Kode Pesanan</span>
                <h1 class="text-3xl font-bold text-white mt-0.5">{{ $order->order_code }}</h1>
            </div>
            @if($order->payment_status === 'paid')
                <span class="kp-badge bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 !px-3 !py-1">Lunas (Paid)</span>
            @else
                <span class="kp-badge bg-amber-500/15 text-amber-300 border border-amber-500/30 !px-3 !py-1">Menunggu Verifikasi</span>
            @endif
        </div>

        <dl class="grid sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-xs text-mist">Pembeli</dt>
                <dd class="font-semibold text-white mt-0.5">{{ $order->buyer_name }} ({{ $order->discord_tag }})</dd>
            </div>
            <div>
                <dt class="text-xs text-mist">Email</dt>
                <dd class="font-semibold text-white mt-0.5">{{ $order->buyer_email }}</dd>
            </div>
            <div>
                <dt class="text-xs text-mist">Metode Pembayaran</dt>
                <dd class="font-semibold text-white mt-0.5 uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</dd>
            </div>
            <div>
                <dt class="text-xs text-mist">Total</dt>
                <dd class="font-display text-xl font-bold text-kp mt-0.5">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</dd>
            </div>
        </dl>

        <div class="border-t border-steel pt-5 space-y-3">
            <h2 class="text-lg font-bold text-white">Item Pesanan & Unduhan</h2>
            @foreach($order->items as $item)
                @php
                    $plainToken = $order->payment_status === 'paid'
                        ? cache()->get("order_token:{$order->id}:{$item->id}")
                        : null;
                @endphp
                <div class="rounded-btn bg-carbon border border-steel p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="font-semibold text-white">{{ $item->product_name_snapshot }}</div>
                        <div class="text-xs text-mist mt-0.5">
                            Rp {{ number_format($item->price_snapshot, 0, ',', '.') }} &bull; Lisensi {{ ucfirst($item->license_type) }}
                        </div>
                    </div>
                    @if($order->payment_status === 'paid')
                        @if($plainToken)
                            <a href="{{ route('download.token', $plainToken) }}" class="kp-btn-primary !py-2 !px-4 !text-xs">
                                Unduh File ZIP (15 Menit)
                            </a>
                        @else
                            <span class="text-xs text-amber-300">Token kedaluwarsa atau belum diterbitkan ulang. Hubungi Support.</span>
                        @endif
                    @else
                        <span class="text-xs text-mist">Menunggu konfirmasi admin</span>
                    @endif
                </div>
            @endforeach
        </div>

        @if($order->payment_status !== 'paid')
            <div class="rounded-btn bg-graphite/70 border border-steel p-4 text-sm text-slate-300 space-y-2">
                <div class="font-semibold text-white">Langkah Selanjutnya:</div>
                <p>Silakan kirim kode pesanan <strong class="text-kp">{{ $order->order_code }}</strong> beserta bukti transfer ke admin KP Store di Discord. Setelah dikonfirmasi, muat ulang halaman ini untuk mengunduh file.</p>
            </div>
        @endif
    </div>
</div>
@endsection
