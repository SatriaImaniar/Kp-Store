@extends('layouts.app')

@section('title', 'KP Store — Mod Grafik & Aset FiveM Teroptimasi')

@section('content')
    {{-- Hero Section --}}
    <section class="border-b border-steel bg-asphalt">
        <div class="kp-container py-14 lg:py-20 grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <span class="kp-badge bg-kp/15 text-kp border border-kp/30">FiveM Build 3095+ Ready</span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-none text-white">
                    Visual Tajam.<br>
                    <span class="text-kp">Performa Stabil</span> di Server Ramai.
                </h1>
                <p class="text-slate-300 text-base sm:text-lg max-w-2xl leading-relaxed">
                    KP Store menyediakan paket mod grafik, citizen character, MLO, dan tuning kendaraan FiveM yang terstruktur rapi, minim konflik, dan didampingi support langsung via Discord.
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('catalog') }}" class="kp-btn-primary">Jelajahi Katalog</a>
                    <a href="{{ route('support.index') }}" class="kp-btn-secondary">Butuh Konsultasi?</a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="kp-panel p-6 space-y-5 bg-graphite/60">
                    <div class="flex items-center justify-between border-b border-steel pb-3">
                        <span class="font-display text-sm font-bold tracking-wider text-mist uppercase">Spesifikasi Layanan</span>
                        <span class="kp-badge bg-emerald-500/15 text-emerald-400">Online</span>
                    </div>
                    <dl class="grid grid-cols-2 gap-4 text-sm">
                        <div class="p-3 rounded-btn bg-carbon border border-steel">
                            <dt class="text-xs text-mist">Pengiriman File</dt>
                            <dd class="mt-1 font-display text-lg font-bold text-white">Token 15 Menit</dd>
                        </div>
                        <div class="p-3 rounded-btn bg-carbon border border-steel">
                            <dt class="text-xs text-mist">Batas Unduhan</dt>
                            <dd class="mt-1 font-display text-lg font-bold text-white">Maks. 3x / Token</dd>
                        </div>
                        <div class="p-3 rounded-btn bg-carbon border border-steel">
                            <dt class="text-xs text-mist">Kompatibilitas</dt>
                            <dd class="mt-1 font-display text-lg font-bold text-white">Build 3095+</dd>
                        </div>
                        <div class="p-3 rounded-btn bg-carbon border border-steel">
                            <dt class="text-xs text-mist">Dukungan Teknis</dt>
                            <dd class="mt-1 font-display text-lg font-bold text-kp">Tiket & Discord</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="kp-container pt-14">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-white">Kategori Aset</h2>
                <p class="text-sm text-mist mt-1">Pilih kategori sesuai kebutuhan server roleplay atau drift Anda.</p>
            </div>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('catalog', ['category' => $category->slug]) }}" class="kp-panel p-5 hover:border-kp/70 transition-colors group">
                    <div class="flex items-center justify-between">
                        <span class="font-display text-lg font-bold text-white group-hover:text-kp transition-colors">{{ $category->name }}</span>
                        <span class="kp-badge bg-graphite text-mist border border-steel">{{ $category->products_count }}</span>
                    </div>
                    @if($category->tagline)
                        <p class="mt-2 text-xs text-mist leading-relaxed">{{ $category->tagline }}</p>
                    @endif
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured Products --}}
    <section class="kp-container pt-14">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-white">Paket Unggulan</h2>
                <p class="text-sm text-mist mt-1">Produk paling banyak digunakan oleh server owner & komunitas FiveM.</p>
            </div>
            <a href="{{ route('catalog') }}" class="text-xs font-semibold uppercase tracking-wider text-kp hover:text-kp-soft">Semua Produk &rarr;</a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($featured as $product)
                <article class="kp-panel overflow-hidden flex flex-col justify-between hover:border-kp/60 transition-colors">
                    <div>
                        <div class="aspect-video bg-graphite border-b border-steel relative flex items-center justify-center overflow-hidden">
                            @if($product->thumbnail_path)
                                <img src="{{ asset('storage/' . $product->thumbnail_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center px-4">
                                    <span class="font-display text-2xl font-bold text-steel tracking-widest">{{ strtoupper($product->version) }}</span>
                                    <span class="block text-[11px] text-mist mt-1">{{ $product->category?->name }}</span>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 kp-badge bg-carbon/90 text-kp border border-steel">{{ $product->version }}</span>
                        </div>
                        <div class="p-5 space-y-2">
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-mist">{{ $product->category?->name }}</div>
                            <h3 class="text-lg font-bold text-white leading-snug">
                                <a href="{{ route('product.show', $product->slug) }}" class="hover:text-kp transition-colors">{{ $product->name }}</a>
                            </h3>
                            <p class="text-xs text-slate-300 leading-relaxed line-clamp-3">{{ $product->short_description }}</p>
                        </div>
                    </div>
                    <div class="px-5 pb-5 pt-3 border-t border-steel/60 flex items-center justify-between">
                        <div>
                            @if($product->compare_at_price)
                                <span class="block text-[11px] text-mist line-through">Rp {{ number_format($product->compare_at_price, 0, ',', '.') }}</span>
                            @endif
                            <span class="font-display text-xl font-bold text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('product.show', $product->slug) }}" class="kp-btn-secondary !py-2 !px-3.5 !text-xs">Detail</a>
                    </div>
                </article>
            @empty
                <div class="col-span-full kp-panel p-8 text-center text-mist text-sm">Belum ada produk unggulan.</div>
            @endforelse
        </div>
    </section>

    {{-- Testimonials --}}
    @if($testimonials->isNotEmpty())
        <section class="kp-container pt-14">
            <div class="mb-6">
                <h2 class="text-2xl sm:text-3xl font-bold text-white">Dipercaya Pengelola Server</h2>
                <p class="text-sm text-mist mt-1">Ulasan terverifikasi dari pembeli paket KP Store.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-5">
                @foreach($testimonials as $item)
                    <div class="kp-panel p-6 flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <div class="text-kp text-xs tracking-widest">{{ str_repeat('★', $item->rating) }}</div>
                            <p class="text-sm text-slate-200 leading-relaxed">"{{ $item->content }}"</p>
                        </div>
                        <div class="pt-3 border-t border-steel/70 text-xs">
                            <span class="font-semibold text-white">{{ $item->buyer_name }}</span>
                            <span class="text-mist"> — {{ $item->role }}, {{ $item->server_name }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
