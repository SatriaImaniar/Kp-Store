@extends('layouts.app')

@section('title', 'Login Admin — KP Store')

@section('content')
<div class="kp-container pt-14 max-w-md">
    <div class="kp-panel p-6 sm:p-8 space-y-6">
        <div>
            <span class="kp-badge bg-kp/15 text-kp border border-kp/30">Akses Terbatas</span>
            <h1 class="text-3xl font-bold text-white mt-2">Login Admin</h1>
            <p class="text-xs text-mist mt-1">Masuk untuk mengelola pesanan, token unduhan, dan katalog produk.</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-mist mb-1.5">Password</label>
                <div class="flex items-center rounded-btn bg-carbon border border-steel focus-within:border-kp overflow-hidden" style="display:flex;align-items:center;">
                    <input type="password" id="password" name="password" required
                        class="w-full min-w-0 flex-1 bg-transparent px-3.5 py-2.5 text-sm text-white focus:outline-none" style="flex:1 1 0%;min-width:0;">
                    <button type="button" data-toggle-password="password" aria-label="Tampilkan sandi" aria-pressed="false"
                        class="shrink-0 px-3 py-2 text-mist hover:text-white transition-colors" style="flex-shrink:0;display:inline-flex;align-items:center;justify-content:center;">
                        <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-300">
                <input type="checkbox" name="remember" class="rounded border-steel bg-carbon text-kp focus:ring-kp">
                <span>Ingat sesi saya</span>
            </label>

            <button type="submit" class="kp-btn-primary w-full">Masuk ke Panel</button>
        </form>
    </div>
</div>
@endsection
