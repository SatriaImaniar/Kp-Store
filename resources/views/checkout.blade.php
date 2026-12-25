@extends('layouts.app')

@section('title', 'Checkout — KP Store')

@section('content')
<div class="kp-container pt-10 max-w-5xl">
    <div class="mb-8">
        <span class="kp-badge bg-kp/15 text-kp border border-kp/30">Langkah Pemesanan</span>
        <h1 class="text-3xl sm:text-4xl font-bold text-white mt-2">Checkout Paket</h1>
        <p class="text-sm text-mist mt-1">Isi data pembeli dan tag Discord Anda untuk verifikasi dan pengiriman token unduhan.</p>
    </div>

    <div class="grid lg:grid-cols-12 gap-8 items-start">
        <form method="POST" action="{{ route('checkout.store') }}" class="lg:col-span-7 kp-panel p-6 space-y-5">
            @csrf
            {{-- Honeypot: harus kosong --}}
            <div style="display:none" aria-hidden="true">
                <label for="website">Biarkan kosong</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off" value="">
            </div>
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="buyer_name" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Nama Lengkap *</label>
                    <input type="text" id="buyer_name" name="buyer_name" value="{{ old('buyer_name') }}" required
                        class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
                </div>
                <div>
                    <label for="buyer_email" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Email *</label>
                    <input type="email" id="buyer_email" name="buyer_email" value="{{ old('buyer_email') }}" required
                        class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="discord_tag" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Discord Username / Tag *</label>
                    <input type="text" id="discord_tag" name="discord_tag" value="{{ old('discord_tag') }}" placeholder="contoh: username#0001" required
                        class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white placeholder:text-mist/60 focus:border-kp focus:outline-none">
                </div>
                <div>
                    <label for="server_name" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Nama Server FiveM (Opsional)</label>
                    <input type="text" id="server_name" name="server_name" value="{{ old('server_name') }}" placeholder="contoh: Nusantara RP"
                        class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white placeholder:text-mist/60 focus:border-kp focus:outline-none">
                </div>
            </div>

            <div>
                <label for="payment_method" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Metode Pembayaran *</label>
                <select id="payment_method" name="payment_method" required
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
                    <option value="discord_manual" @selected(old('payment_method') === 'discord_manual')>Konfirmasi Manual via Discord</option>
                    <option value="qris" @selected(old('payment_method') === 'qris')>QRIS (Transfer Instan)</option>
                    <option value="tebex" @selected(old('payment_method') === 'tebex')>Tebex Gateway</option>
                </select>
            </div>

            <div>
                <label for="notes" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Catatan Tambahan (Opsional)</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Permintaan khusus atau informasi tambahan..."
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white placeholder:text-mist/60 focus:border-kp focus:outline-none">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="kp-btn-primary w-full">Buat Pesanan Sekarang</button>
        </form>

        <aside class="lg:col-span-5 kp-panel p-6 space-y-4">
            <h2 class="text-xl font-bold text-white border-b border-steel pb-3">Ringkasan Pesanan</h2>
            <div class="space-y-1">
                <div class="text-xs uppercase tracking-wider text-kp">{{ $product->category?->name }}</div>
                <div class="font-display text-xl font-bold text-white">{{ $product->name }}</div>
                <div class="text-xs text-mist">{{ $product->version }} &bull; {{ $product->compatibility }} &bull; {{ $product->file_size }}</div>
            </div>
            <div class="border-t border-steel pt-4 flex items-center justify-between">
                <span class="text-sm text-mist">Total Pembayaran</span>
                <span class="font-display text-3xl font-bold text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </div>
            <p class="text-xs text-mist leading-relaxed bg-carbon border border-steel rounded-btn p-3">
                Setelah pembayaran diverifikasi oleh admin, tautan unduhan terenkripsi akan aktif selama 15 menit (maksimal 3 kali unduh).
            </p>
        </aside>
    </div>
</div>
@endsection
