@extends('layouts.app')

@section('title', 'Kelola Pesanan — KP Store Admin')

@section('content')
<div class="kp-container pt-10 space-y-6">
    <div class="flex items-center justify-between border-b border-steel pb-5">
        <div>
            <h1 class="text-3xl font-bold text-white">Daftar Pesanan</h1>
            <p class="text-xs text-mist mt-1">Verifikasi pembayaran untuk menerbitkan token unduhan 15 menit.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="kp-btn-secondary !py-2 !px-4 !text-xs">&larr; Dashboard</a>
    </div>

    <div class="kp-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-graphite text-xs uppercase text-mist">
                    <tr>
                        <th class="px-5 py-3">Kode Order</th>
                        <th class="px-5 py-3">Pembeli</th>
                        <th class="px-5 py-3">Item</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-steel/70">
                    @forelse($orders as $order)
                        <tr class="hover:bg-graphite/40">
                            <td class="px-5 py-4 font-semibold text-white">
                                <a href="{{ route('checkout.status', $order->order_code) }}" class="hover:text-kp">{{ $order->order_code }}</a>
                            </td>
                            <td class="px-5 py-4">
                                <div class="text-white">{{ $order->buyer_name }}</div>
                                <div class="text-xs text-mist">{{ $order->discord_tag }}</div>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-300">
                                @foreach($order->items as $item)
                                    <div>{{ $item->product_name_snapshot }} (&times;{{ $item->quantity }})</div>
                                @endforeach
                            </td>
                            <td class="px-5 py-4 font-semibold text-white">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                @if($order->payment_status === 'paid')
                                    <span class="kp-badge bg-emerald-500/15 text-emerald-400">Paid</span>
                                @else
                                    <span class="kp-badge bg-amber-500/15 text-amber-300">Pending</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if($order->payment_status !== 'paid')
                                    <form method="POST" action="{{ route('admin.orders.approve', $order) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="kp-btn-primary !py-1.5 !px-3 !text-xs">Approve & Terbitkan Token</button>
                                    </form>
                                @else
                                    <span class="text-xs text-mist">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-mist">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $orders->links() }}</div>
</div>
@endsection
