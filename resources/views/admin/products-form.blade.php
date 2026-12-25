@extends('layouts.app')

@php
    $isEdit = $product->exists;
    $featuresList = is_string($product->features) ? json_decode($product->features, true) : ($product->features ?? []);
    $requirementsList = is_string($product->requirements) ? json_decode($product->requirements, true) : ($product->requirements ?? []);
@endphp

@section('title', ($isEdit ? 'Edit Produk' : 'Tambah Produk') . ' — KP Store Admin')

@section('content')
<div class="kp-container pt-10 max-w-4xl space-y-6">
    <div class="flex items-center justify-between border-b border-steel pb-5">
        <div>
            <span class="kp-badge bg-kp/15 text-kp border border-kp/30">Admin Produk</span>
            <h1 class="text-3xl font-bold text-white mt-1">{{ $isEdit ? 'Edit Produk: ' . $product->name : 'Tambah Produk Baru' }}</h1>
        </div>
        <a href="{{ route('admin.products') }}" class="kp-btn-secondary !py-2 !px-4 !text-xs">&larr; Kembali</a>
    </div>

    <form method="POST"
          action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
          enctype="multipart/form-data"
          class="kp-panel p-6 sm:p-8 space-y-6">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Nama Produk *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
            </div>
            <div>
                <label for="category_id" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Kategori *</label>
                <select id="category_id" name="category_id" required
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((int) old('category_id', $product->category_id) === $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label for="slug" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Slug URL (Opsional)</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="otomatis-dari-nama"
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white placeholder:text-mist/60 focus:border-kp focus:outline-none">
            </div>
            <div>
                <label for="price" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Harga (Rp) *</label>
                <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" required
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
            </div>
            <div>
                <label for="compare_at_price" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Harga Coret (Opsional)</label>
                <input type="number" id="compare_at_price" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" min="0"
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label for="version" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Versi *</label>
                <input type="text" id="version" name="version" value="{{ old('version', $product->version) }}" required
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
            </div>
            <div>
                <label for="compatibility" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Kompatibilitas *</label>
                <input type="text" id="compatibility" name="compatibility" value="{{ old('compatibility', $product->compatibility) }}" required
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
            </div>
            <div>
                <label for="file_size" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Ukuran File *</label>
                <input type="text" id="file_size" name="file_size" value="{{ old('file_size', $product->file_size) }}" required
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
            </div>
        </div>

        <div>
            <label for="short_description" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Deskripsi Singkat (Maks. 300 karakter) *</label>
            <input type="text" id="short_description" name="short_description" maxlength="300" value="{{ old('short_description', $product->short_description) }}" required
                class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
        </div>

        <div>
            <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Deskripsi Lengkap *</label>
            <textarea id="description" name="description" rows="4" required
                class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="features_text" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Fitur Utama (1 baris = 1 poin)</label>
                <textarea id="features_text" name="features_text" rows="4" placeholder="Color grading bersih&#10;Optimasi FPS"
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white placeholder:text-mist/60 focus:border-kp focus:outline-none">{{ old('features_text', implode("\n", is_array($featuresList) ? $featuresList : [])) }}</textarea>
            </div>
            <div>
                <label for="requirements_text" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Persyaratan (1 baris = 1 poin)</label>
                <textarea id="requirements_text" name="requirements_text" rows="4" placeholder="FiveM Client stable&#10;Backup folder mods"
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white placeholder:text-mist/60 focus:border-kp focus:outline-none">{{ old('requirements_text', implode("\n", is_array($requirementsList) ? $requirementsList : [])) }}</textarea>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 border-t border-steel pt-5">
            <div>
                <label for="thumbnail" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Foto Produk (JPG/PNG/WebP, maks. 4MB)</label>
                @if($product->thumbnail_path)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $product->thumbnail_path) }}" alt="{{ $product->name }}" class="h-24 w-40 object-cover rounded border border-steel">
                    </div>
                @endif
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                    class="w-full text-xs text-mist file:mr-3 file:rounded-btn file:border-0 file:bg-graphite file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-steel">
            </div>
            <div>
                <label for="download_file" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">File Produk ZIP (Opsional, maks. 100MB)</label>
                @if($product->download_file_path)
                    <div class="mb-2 text-xs text-emerald-400">File saat ini: {{ $product->download_file_path }}</div>
                @endif
                <input type="file" id="download_file" name="download_file" accept=".zip,.rar,.7z"
                    class="w-full text-xs text-mist file:mr-3 file:rounded-btn file:border-0 file:bg-graphite file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-steel">
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-6 pt-2">
            <label class="flex items-center gap-2 text-sm text-slate-200">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="rounded border-steel bg-carbon text-kp focus:ring-kp">
                <span>Tampilkan di Katalog (Aktif)</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-200">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="rounded border-steel bg-carbon text-kp focus:ring-kp">
                <span>Jadikan Paket Unggulan</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit" class="kp-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Produk Baru' }}</button>
        </div>
    </form>
</div>
@endsection
