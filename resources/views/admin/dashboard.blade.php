@extends('layouts.app')

@section('title', 'Admin Dashboard — KP Store')

@section('content')
<div class="kp-container pt-10 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-steel pb-5">
        <div>
            <span class="kp-badge bg-kp/15 text-kp border border-kp/30">Admin Panel</span>
            <h1 class="text-3xl font-bold text-white mt-1">Ringkasan KP Store</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.orders') }}" class="kp-btn-primary !py-2 !px-4 !text-xs">Kelola Pesanan</a>
            <a href="{{ route('admin.products') }}" class="kp-btn-secondary !py-2 !px-4 !text-xs">Kelola Produk</a>
            <a href="{{ route('admin.tickets') }}" class="kp-btn-secondary !py-2 !px-4 !text-xs">Tiket Support</a>
            <a href="{{ route('admin.audit-log') }}" class="kp-btn-secondary !py-2 !px-4 !text-xs">Audit Log</a>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="kp-panel p-5">
            <div class="text-xs text-mist uppercase tracking-wider">Total Produk</div>
            <div class="font-display text-3xl font-bold text-white mt-1">{{ $stats['products'] }}</div>
        </div>
        <div class="kp-panel p-5">
            <div class="text-xs text-mist uppercase tracking-wider">Order Pending</div>
            <div class="font-display text-3xl font-bold text-amber-300 mt-1">{{ $stats['orders_pending'] }}</div>
        </div>
        <div class="kp-panel p-5">
            <div class="text-xs text-mist uppercase tracking-wider">Order Lunas</div>
            <div class="font-display text-3xl font-bold text-emerald-400 mt-1">{{ $stats['orders_paid'] }}</div>
        </div>
        <div class="kp-panel p-5">
            <div class="text-xs text-mist uppercase tracking-wider">Pendapatan</div>
            <div class="font-display text-2xl font-bold text-kp mt-1">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
        </div>
        <div class="kp-panel p-5">
            <div class="text-xs text-mist uppercase tracking-wider">Tiket Terbuka</div>
            <div class="font-display text-3xl font-bold text-white mt-1">{{ $stats['tickets_open'] }}</div>
        </div>
    </div>

    <div class="kp-panel overflow-hidden">
        <div class="px-6 py-4 border-b border-steel flex items-center justify-between">
            <h2 class="text-xl font-bold text-white">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders') }}" class="text-xs text-kp hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-graphite text-xs uppercase text-mist">
                    <tr>
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-6 py-3">Pembeli</th>
                        <th class="px-6 py-3">Discord</th>
                        <th class="px-6 py-3">Total</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-steel/70">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-graphite/40">
                            <td class="px-6 py-3.5 font-semibold text-white">
                                <a href="{{ route('checkout.status', $order->order_code) }}" class="hover:text-kp">{{ $order->order_code }}</a>
                            </td>
                            <td class="px-6 py-3.5 text-slate-300">{{ $order->buyer_name }}</td>
                            <td class="px-6 py-3.5 text-mist">{{ $order->discord_tag }}</td>
                            <td class="px-6 py-3.5 font-semibold text-white">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5">
                                @if($order->payment_status === 'paid')
                                    <span class="kp-badge bg-emerald-500/15 text-emerald-400">Paid</span>
                                @else
                                    <span class="kp-badge bg-amber-500/15 text-amber-300">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-mist">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
