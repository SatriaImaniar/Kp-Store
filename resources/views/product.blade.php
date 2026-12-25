@extends('layouts.app')

@section('title', $product->name . ' — KP Store')

@section('content')
@php
    $features = is_string($product->features) ? json_decode($product->features, true) : ($product->features ?? []);
    $requirements = is_string($product->requirements) ? json_decode($product->requirements, true) : ($product->requirements ?? []);
    $changelog = is_string($product->changelog) ? json_decode($product->changelog, true) : ($product->changelog ?? []);
@endphp

<div class="kp-container pt-8 space-y-12">
    <nav class="text-xs text-mist flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog') }}" class="hover:text-white">Katalog</a>
        <span>/</span>
        <span class="text-slate-200">{{ $product->name }}</span>
    </nav>

    <div class="grid lg:grid-cols-12 gap-8 items-start">
        {{-- Left Detail --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="kp-panel overflow-hidden">
                <div class="aspect-video bg-graphite flex items-center justify-center overflow-hidden">
                    @if($product->thumbnail_path)
                        <img src="{{ asset('storage/' . $product->thumbnail_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @elseif($product->images->isNotEmpty())
                        <img src="{{ asset('storage/' . $product->images->first()->path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="text-center p-8">
                            <span class="kp-badge bg-kp/15 text-kp border border-kp/30 mb-3">{{ $product->category?->name }}</span>
                            <div class="font-display text-4xl font-bold text-slate-500 tracking-widest">{{ strtoupper($product->name) }}</div>
                            <p class="text-xs text-mist mt-2">{{ $product->compatibility }} &bull; {{ $product->file_size }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="kp-panel p-6 space-y-4">
                <h2 class="text-2xl font-bold text-white">Deskripsi Paket</h2>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
            </div>

            @if(!empty($features) || !empty($requirements))
                <div class="grid md:grid-cols-2 gap-5">
                    @if(!empty($features))
                        <div class="kp-panel p-6 space-y-3">
                            <h3 class="text-lg font-bold text-white">Fitur Utama</h3>
                            <ul class="space-y-2 text-sm text-slate-300">
                                @foreach($features as $feature)
                                    <li class="flex items-start gap-2">
                                        <span class="text-kp font-bold">&check;</span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(!empty($requirements))
                        <div class="kp-panel p-6 space-y-3">
                            <h3 class="text-lg font-bold text-white">Persyaratan</h3>
                            <ul class="space-y-2 text-sm text-slate-300">
                                @foreach($requirements as $req)
                                    <li class="flex items-start gap-2">
                                        <span class="text-mist">&bull;</span>
                                        <span>{{ $req }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif

            @if(!empty($changelog))
                <div class="kp-panel p-6 space-y-3">
                    <h3 class="text-lg font-bold text-white">Riwayat Pembaruan (Changelog)</h3>
                    <div class="space-y-3">
                        @foreach($changelog as $log)
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 border-b border-steel/60 pb-2.5 last:border-0 last:pb-0 text-sm">
                                <div>
                                    <span class="kp-badge bg-graphite text-kp border border-steel mr-2">{{ $log['version'] ?? '-' }}</span>
                                    <span class="text-slate-200">{{ $log['note'] ?? '' }}</span>
                                </div>
                                <span class="text-xs text-mist">{{ $log['date'] ?? '' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Right Purchase Box --}}
        <aside class="lg:col-span-4 kp-panel p-6 space-y-5 sticky top-24">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-kp">{{ $product->category?->name }}</span>
                <h1 class="text-2xl sm:text-3xl font-bold text-white mt-1">{{ $product->name }}</h1>
            </div>

            <div class="border-y border-steel py-4">
                @if($product->compare_at_price)
                    <span class="block text-xs text-mist line-through">Rp {{ number_format($product->compare_at_price, 0, ',', '.') }}</span>
                @endif
                <div class="font-display text-4xl font-bold text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                <span class="text-xs text-mist">Lisensi standar &bull; Pembayaran sekali</span>
            </div>

            <dl class="space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <dt class="text-mist">Versi</dt>
                    <dd class="font-semibold text-white">{{ $product->version }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-mist">Kompatibilitas</dt>
                    <dd class="font-semibold text-white">{{ $product->compatibility }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-mist">Ukuran File</dt>
                    <dd class="font-semibold text-white">{{ $product->file_size }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-mist">Unduhan Aman</dt>
                    <dd class="font-semibold text-emerald-400">Token 15 Menit</dd>
                </div>
            </dl>

            @php
                $waMessage = urlencode("Halo Admin KP Store, saya ingin membeli *{$product->name}* ({$product->version}) seharga Rp " . number_format($product->price, 0, ',', '.') . ".");
                $waUrl = 'https://wa.me/' . config('services.whatsapp.number') . '?text=' . $waMessage;
                $discordUrl = config('services.discord.invite');
            @endphp

            <div class="space-y-2.5">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="kp-btn-primary w-full">
                    Beli via WhatsApp Admin
                </a>
                <a href="{{ $discordUrl }}" target="_blank" rel="noopener noreferrer" class="kp-btn-secondary w-full">
                    Beli via Discord Admin
                </a>
                <p class="text-[11px] text-center text-mist">
                    Discord Admin: <span class="text-slate-200 font-medium">{{ config('services.discord.admin_tag') }}</span>
                </p>
            </div>
            <a href="{{ route('support.index') }}" class="block text-center text-xs text-mist hover:text-white transition-colors pt-1">Ada pertanyaan? Buka Tiket Support</a>
        </aside>
    </div>

    @if($related->isNotEmpty())
        <section class="pt-6 border-t border-steel space-y-5">
            <h2 class="text-2xl font-bold text-white">Produk Terkait</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($related as $item)
                    <a href="{{ route('product.show', $item->slug) }}" class="kp-panel p-5 hover:border-kp/60 transition-colors flex flex-col justify-between gap-3">
                        <div>
                            <span class="text-xs text-kp uppercase font-semibold">{{ $item->version }}</span>
                            <h3 class="text-lg font-bold text-white mt-1">{{ $item->name }}</h3>
                            <p class="text-xs text-mist mt-1 line-clamp-2">{{ $item->short_description }}</p>
                        </div>
                        <div class="font-display text-xl font-bold text-white">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
