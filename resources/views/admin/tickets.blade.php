@extends('layouts.app')

@section('title', 'Tiket Support — Admin KP Store')

@section('content')
<div class="kp-container pt-10 space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-steel pb-5">
        <div>
            <span class="kp-badge bg-kp/15 text-kp border border-kp/30">Admin Panel</span>
            <h1 class="text-3xl font-bold text-white mt-1">Tiket Support</h1>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="kp-btn-secondary !py-2 !px-4 !text-xs">← Dashboard</a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-900/40 border border-emerald-500/40 text-emerald-300 rounded-lg px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse($tickets as $ticket)
        <div class="kp-panel p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div>
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="font-mono text-sm text-kp font-bold">{{ $ticket->ticket_code }}</span>
                        <span class="kp-badge text-xs
                            {{ $ticket->status === 'open' ? 'bg-amber-500/20 text-amber-300 border-amber-500/30' : 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30' }}">
                            {{ $ticket->status === 'open' ? 'Terbuka' : 'Selesai' }}
                        </span>
                        <span class="text-xs text-mist">{{ $ticket->category }}</span>
                    </div>
                    <h3 class="text-white font-semibold mt-1">{{ $ticket->subject }}</h3>
                    <div class="text-xs text-mist mt-1">
                        {{ $ticket->buyer_name }}
                        @if($ticket->discord_tag) · <span class="text-indigo-400">{{ $ticket->discord_tag }}</span>@endif
                        @if($ticket->email) · {{ $ticket->email }}@endif
                        · {{ $ticket->created_at->diffForHumans() }}
                    </div>
                </div>
                @if($ticket->status === 'open')
                <form action="{{ route('admin.tickets.close', $ticket) }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="kp-btn-secondary !py-1 !px-3 !text-xs">Tutup Tiket</button>
                </form>
                @endif
            </div>

            <div class="bg-carbon/60 border border-steel/40 rounded-lg p-4 text-sm text-mist leading-relaxed">
                <div class="text-xs text-mist/60 uppercase tracking-wider mb-2">Pesan Pembeli</div>
                {{-- Render sebagai teks biasa, TIDAK gunakan {!! !!} --}}
                {{ $ticket->message }}
            </div>

            @if($ticket->admin_reply)
            <div class="bg-kp/5 border border-kp/20 rounded-lg p-4 text-sm text-zinc-300 leading-relaxed">
                <div class="text-xs text-kp/80 uppercase tracking-wider mb-2">Balasan Admin</div>
                {{ $ticket->admin_reply }}
            </div>
            @endif

            @if($ticket->status === 'open')
            <form action="{{ route('admin.tickets.reply', $ticket) }}" method="POST" class="space-y-3">
                @csrf
                <textarea
                    name="admin_reply"
                    rows="3"
                    placeholder="Tulis balasan..."
                    class="w-full bg-carbon border border-steel rounded-lg px-4 py-3 text-sm text-white placeholder-mist/50 focus:outline-none focus:border-kp/60 resize-none"
                    maxlength="3000"
                    required
                >{{ old('admin_reply', $ticket->admin_reply) }}</textarea>
                @error('admin_reply')
                    <p class="text-xs text-red-400">{{ $message }}</p>
                @enderror
                <button type="submit" class="kp-btn-primary !py-2 !px-5 !text-sm">Simpan Balasan</button>
            </form>
            @endif
        </div>
        @empty
        <div class="kp-panel p-10 text-center text-mist">
            Belum ada tiket support.
        </div>
        @endforelse
    </div>

    <div>{{ $tickets->links() }}</div>
</div>
@endsection
