@extends('layouts.app')

@section('title', 'Kelola Produk — KP Store Admin')

@section('content')
<div class="kp-container pt-10 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-steel pb-5">
        <div>
            <h1 class="text-3xl font-bold text-white">Daftar Produk</h1>
            <p class="text-xs text-mist mt-1">Tambah, ubah foto &amp; keterangan, aktifkan, atau hapus produk KP Store.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="kp-btn-secondary !py-2 !px-4 !text-xs">&larr; Dashboard</a>
            <a href="{{ route('admin.products.create') }}" class="kp-btn-primary !py-2 !px-4 !text-xs">+ Tambah Produk</a>
        </div>
    </div>

    <div class="kp-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-graphite text-xs uppercase text-mist">
                    <tr>
                        <th class="px-5 py-3">Produk</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Harga</th>
                        <th class="px-5 py-3">Versi</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-steel/70">
                    @forelse($products as $product)
                        <tr class="hover:bg-graphite/40">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-16 rounded bg-graphite border border-steel overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($product->thumbnail_path)
                                            <img src="{{ asset('storage/' . $product->thumbnail_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                        @else
                                            <span class="text-[10px] text-mist">No Img</span>
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('product.show', $product->slug) }}" class="font-semibold text-white hover:text-kp">{{ $product->name }}</a>
                                        @if($product->is_featured)
                                            <span class="ml-1.5 kp-badge bg-kp/15 text-kp !text-[10px]">Unggulan</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-mist">{{ $product->category?->name }}</td>
                            <td class="px-5 py-4 text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-mist">{{ $product->version }}</td>
                            <td class="px-5 py-4">
                                @if($product->is_active)
                                    <span class="kp-badge bg-emerald-500/15 text-emerald-400">Aktif</span>
                                @else
                                    <span class="kp-badge bg-red-500/15 text-red-300">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="kp-btn-secondary !py-1.5 !px-3 !text-xs">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.toggle', $product) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="kp-btn-secondary !py-1.5 !px-3 !text-xs">
                                            {{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk ini secara permanen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="kp-btn-secondary !py-1.5 !px-3 !text-xs !border-red-500/40 !text-red-300 hover:!bg-red-500/20">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-mist">Belum ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $products->links() }}</div>
</div>
@endsection
