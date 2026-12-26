<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KP Store — Produk & Layanan FiveM')</title>
    <meta name="description" content="@yield('meta_description', 'Marketplace resmi mod grafik, citizen pack, MLO, dan layanan optimasi FiveM terpercaya.')">
    @yield('meta_noindex')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-carbon text-slate-100">
    <header class="sticky top-0 z-40 border-b border-steel bg-carbon/95 backdrop-blur">
        <div class="kp-container flex h-16 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-btn bg-kp text-carbon font-display font-bold text-lg tracking-wider">KP</span>
                <div class="leading-none">
                    <span class="font-display text-lg font-bold tracking-wider text-white group-hover:text-kp transition-colors">KP STORE</span>
                    <span class="block text-[11px] text-mist tracking-widest uppercase">FiveM Assets</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-kp' : 'text-slate-300 hover:text-white' }} transition-colors">Beranda</a>
                <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog', 'product.show') ? 'text-kp' : 'text-slate-300 hover:text-white' }} transition-colors">Katalog</a>
                <a href="{{ route('support.index') }}" class="{{ request()->routeIs('support.*') ? 'text-kp' : 'text-slate-300 hover:text-white' }} transition-colors">Support</a>
                @auth
                    @if(auth()->user()->is_admin && Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'text-kp' : 'text-slate-300 hover:text-white' }} transition-colors">Admin Panel</a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="kp-btn-secondary !py-2 !px-3.5 !text-xs">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold uppercase tracking-wider text-mist hover:text-white transition-colors">Admin</a>
                @endauth
                <a href="{{ route('catalog') }}" class="kp-btn-primary !py-2 !px-4 !text-xs">Lihat Paket</a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success') || session('error') || $errors->any())
            <div class="kp-container pt-6">
                @if(session('success'))
                    <div class="rounded-card border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="rounded-card border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="rounded-card border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-steel bg-asphalt mt-16">
        <div class="kp-container py-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded bg-kp text-carbon font-display font-bold text-sm">KP</span>
                    <span class="font-display text-base font-bold tracking-wider text-white">KP STORE</span>
                </div>
                <p class="mt-2 text-xs text-mist max-w-md">
                    Penyedia mod grafik, citizen pack, MLO, dan optimasi server FiveM. Unduhan dilindungi token sekali pakai berdurasi 15 menit.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-6 text-xs text-mist">
                <a href="{{ route('catalog') }}" class="hover:text-white transition-colors">Katalog Produk</a>
                <a href="{{ route('support.index') }}" class="hover:text-white transition-colors">Buka Tiket Support</a>
                <span>&copy; {{ date('Y') }} KP Store.</span>
            </div>
        </div>
    </footer>
</body>
</html>
