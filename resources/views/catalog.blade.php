@extends('layouts.app')

@section('title', 'Katalog Produk — KP Store')

@section('content')
<div class="kp-container pt-10 space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-steel pb-6">
        <div>
            <h1 class="text-3xl sm:text-4xl font-bold text-white">Katalog Produk FiveM</h1>
            <p class="text-sm text-mist mt-1">Filter berdasarkan kategori, kata kunci, atau urutan harga & popularitas.</p>
        </div>
        <span class="text-xs text-mist">Menampilkan {{ $products->total() }} produk aktif</span>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('catalog') }}" class="kp-panel p-4 grid sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-5">
            <label for="q" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Cari Produk</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Contoh: Grafik V2, Citizen..."
                class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white placeholder:text-mist/60 focus:border-kp focus:outline-none">
        </div>
        <div class="lg:col-span-4">
            <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Kategori</label>
            <select id="category" name="category"
                class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label for="sort" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Urutkan</label>
            <select id="sort" name="sort"
                class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
                <option value="featured" @selected($sort === 'featured')>Unggulan</option>
                <option value="popular" @selected($sort === 'popular')>Terlaris</option>
                <option value="price_asc" @selected($sort === 'price_asc')>Harga Terendah</option>
                <option value="price_desc" @selected($sort === 'price_desc')>Harga Tertinggi</option>
            </select>
        </div>
        <div class="lg:col-span-1 flex gap-2">
            <button type="submit" class="kp-btn-primary w-full !py-2.5">Filter</button>
        </div>
    </form>

    {{-- Grid Produk --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($products as $product)
            <article class="kp-panel overflow-hidden flex flex-col justify-between hover:border-kp/60 transition-colors">
                <div>
                    <div class="aspect-video bg-graphite border-b border-steel relative flex items-center justify-center overflow-hidden">
                        @if($product->thumbnail_path)
                            <img src="{{ asset('storage/' . $product->thumbnail_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-center px-4">
                                <span class="font-display text-2xl font-bold text-steel tracking-widest">{{ strtoupper($product->version) }}</span>
                                <span class="block text-xs text-mist mt-1">{{ $product->compatibility }}</span>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 kp-badge bg-carbon/90 text-kp border border-steel">{{ $product->version }}</span>
                    </div>
                    <div class="p-5 space-y-2">
                        <div class="flex items-center justify-between text-[11px] uppercase tracking-wider text-mist">
                            <span>{{ $product->category?->name }}</span>
                            <span>{{ $product->file_size }}</span>
                        </div>
                        <h2 class="text-xl font-bold text-white leading-snug">
                            <a href="{{ route('product.show', $product->slug) }}" class="hover:text-kp transition-colors">{{ $product->name }}</a>
                        </h2>
                        <p class="text-sm text-slate-300 leading-relaxed">{{ $product->short_description }}</p>
                    </div>
                </div>
                <div class="px-5 pb-5 pt-3 border-t border-steel/60 flex items-center justify-between">
                    <div>
                        @if($product->compare_at_price)
                            <span class="block text-xs text-mist line-through">Rp {{ number_format($product->compare_at_price, 0, ',', '.') }}</span>
                        @endif
                        <span class="font-display text-2xl font-bold text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('product.show', $product->slug) }}" class="kp-btn-primary !py-2 !px-3.5 !text-xs">Lihat &amp; Beli</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full kp-panel p-12 text-center space-y-3">
                <p class="text-slate-300">Tidak ada produk yang cocok dengan filter pencarian.</p>
                <a href="{{ route('catalog') }}" class="kp-btn-secondary !text-xs">Reset Filter</a>
            </div>
        @endforelse
    </div>

    <div>
        {{ $products->links() }}
    </div>
</div>
@endsection
