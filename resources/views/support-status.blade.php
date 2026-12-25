@extends('layouts.app')

@section('title', 'Status Tiket {{ $ticket->ticket_code }} — KP Store')

@section('meta_noindex')
<meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
<div class="kp-container pt-10 pb-16 max-w-2xl">

    @if(session('success'))
        <div class="mb-6 bg-emerald-900/40 border border-emerald-500/40 text-emerald-300 rounded-lg px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-8">
        <span class="kp-badge bg-kp/15 text-kp border border-kp/30 text-xs">Support</span>
        <h1 class="text-2xl font-bold text-white mt-2">Status Tiket</h1>
        <p class="text-mist text-sm mt-1">Simpan URL halaman ini untuk melihat balasan admin.</p>
    </div>

    <div class="kp-panel p-6 space-y-5">
        {{-- Header tiket --}}
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-4 border-b border-steel/50">
            <div>
                <span class="font-mono text-kp font-bold text-sm">{{ $ticket->ticket_code }}</span>
                <h2 class="text-white font-semibold mt-1">{{ $ticket->subject }}</h2>
                <div class="text-xs text-mist mt-1 space-x-2">
                    <span>{{ $ticket->buyer_name }}</span>
                    @if($ticket->discord_tag)
                        <span>·</span>
                        <span class="text-indigo-400">{{ $ticket->discord_tag }}</span>
                    @endif
                    <span>·</span>
                    <span>{{ $ticket->created_at->diffForHumans() }}</span>
                </div>
            </div>
            <span class="kp-badge text-xs shrink-0
                {{ $ticket->status === 'open' ? 'bg-amber-500/20 text-amber-300 border-amber-500/30' : 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30' }}">
                {{ $ticket->status === 'open' ? '🟡 Terbuka' : '✅ Selesai' }}
            </span>
        </div>

        {{-- Pesan pembeli --}}
        <div>
            <div class="text-xs text-mist/70 uppercase tracking-wider mb-2">Pesan Kamu</div>
            <div class="bg-carbon/60 border border-steel/40 rounded-lg p-4 text-sm text-zinc-300 leading-relaxed whitespace-pre-wrap">{{ $ticket->message }}</div>
        </div>

        {{-- Balasan admin --}}
        @if($ticket->admin_reply)
        <div>
            <div class="text-xs text-kp/80 uppercase tracking-wider mb-2">Balasan Tim KP Store</div>
            <div class="bg-kp/5 border border-kp/20 rounded-lg p-4 text-sm text-zinc-200 leading-relaxed whitespace-pre-wrap">{{ $ticket->admin_reply }}</div>
            @if($ticket->resolved_at)
                <p class="text-xs text-mist mt-2">Diselesaikan {{ $ticket->resolved_at->diffForHumans() }}</p>
            @endif
        </div>
        @else
        <div class="bg-steel/10 border border-steel/30 rounded-lg p-4 text-sm text-mist text-center">
            Tiket sedang ditinjau. Tim kami biasanya merespons dalam 48 jam via halaman ini atau Discord.
        </div>
        @endif
    </div>

    <div class="mt-6 flex flex-wrap gap-3 text-sm">
        <a href="{{ route('support.index') }}" class="kp-btn-secondary !py-2 !px-4 !text-sm">
            Buka Tiket Baru
        </a>
        <a href="{{ route('home') }}" class="text-mist hover:text-white transition-colors self-center">← Beranda</a>
    </div>
</div>
@endsection
