@extends('layouts.app')

@section('title', 'Support & Tiket Bantuan — KP Store')

@section('content')
<div class="kp-container pt-10 max-w-3xl space-y-8">
    <div>
        <span class="kp-badge bg-kp/15 text-kp border border-kp/30">Layanan Pelanggan</span>
        <h1 class="text-3xl sm:text-4xl font-bold text-white mt-2">Buka Tiket Support</h1>
        <p class="text-sm text-mist mt-1">Mengalami kendala instalasi, konflik mod, atau butuh bantuan lisensi? Kirim tiket di bawah ini.</p>
    </div>

    <form method="POST" action="{{ route('support.store') }}" class="kp-panel p-6 sm:p-8 space-y-5">
        @csrf
        {{-- Honeypot: field ini harus kosong; bot yang mengisi akan diabaikan silently --}}
        <div style="display:none" aria-hidden="true">
            <label for="website">Biarkan kosong</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off" value="">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="buyer_name" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Nama Anda *</label>
                <input type="text" id="buyer_name" name="buyer_name" value="{{ old('buyer_name') }}" required
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
            </div>
            <div>
                <label for="discord_tag" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Discord Tag *</label>
                <input type="text" id="discord_tag" name="discord_tag" value="{{ old('discord_tag') }}" placeholder="contoh: username#0001" required
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white placeholder:text-mist/60 focus:border-kp focus:outline-none">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Email (Opsional)</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
            </div>
            <div>
                <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Kategori Kendala *</label>
                <select id="category" name="category" required
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
                    <option value="Instalasi & Error" @selected(old('category') === 'Instalasi & Error')>Instalasi & Error</option>
                    <option value="Konfirmasi Pembayaran" @selected(old('category') === 'Konfirmasi Pembayaran')>Konfirmasi Pembayaran</option>
                    <option value="Token Unduhan Kedaluwarsa" @selected(old('category') === 'Token Unduhan Kedaluwarsa')>Token Unduhan Kedaluwarsa</option>
                    <option value="Lainnya" @selected(old('category') === 'Lainnya')>Lainnya</option>
                </select>
            </div>
        </div>

        <div>
            <label for="subject" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Subjek *</label>
            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Ringkasan kendala atau kode order" required
                class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white placeholder:text-mist/60 focus:border-kp focus:outline-none">
        </div>

        <div>
            <label for="message" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Detail Pesan *</label>
            <textarea id="message" name="message" rows="5" required placeholder="Jelaskan kronologi, versi FiveM build, atau pesan error..."
                class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white placeholder:text-mist/60 focus:border-kp focus:outline-none">{{ old('message') }}</textarea>
        </div>

        <button type="submit" class="kp-btn-primary">Kirim Tiket Support</button>
    </form>
</div>
@endsection
