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
                <input type="password" id="password" name="password" required
                    class="w-full rounded-btn bg-carbon border border-steel px-3.5 py-2.5 text-sm text-white focus:border-kp focus:outline-none">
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
