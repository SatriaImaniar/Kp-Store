@extends('layouts.app')

@section('title', 'Audit Log — Admin KP Store')

@section('content')
<div class="kp-container pt-10 space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-steel pb-5">
        <div>
            <span class="kp-badge bg-kp/15 text-kp border border-kp/30">Admin Panel</span>
            <h1 class="text-3xl font-bold text-white mt-1">Audit Log</h1>
            <p class="text-mist text-sm mt-1">Riwayat seluruh aksi admin: approve, hapus, ubah harga, reply tiket.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="kp-btn-secondary !py-2 !px-4 !text-xs">← Dashboard</a>
    </div>

    <div class="kp-panel overflow-hidden">
        <table class="w-full text-sm">
            <thead class="border-b border-steel/60">
                <tr class="text-left text-xs text-mist uppercase tracking-wider">
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Admin</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Target</th>
                    <th class="px-4 py-3">IP</th>
                    <th class="px-4 py-3">Konteks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-steel/30">
                @forelse($logs as $log)
                <tr class="hover:bg-steel/10 transition-colors">
                    <td class="px-4 py-3 font-mono text-xs text-mist whitespace-nowrap">
                        {{ $log->created_at->format('d/m/y H:i') }}
                    </td>
                    <td class="px-4 py-3 text-white text-xs">{{ $log->user?->name ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <span class="kp-badge text-xs
                            @if(str_starts_with($log->action, 'approve')) bg-emerald-500/20 text-emerald-300 border-emerald-500/30
                            @elseif(str_starts_with($log->action, 'delete')) bg-red-500/20 text-red-300 border-red-500/30
                            @else bg-steel/40 text-zinc-300 border-steel/60
                            @endif">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-mist font-mono">
                        {{ $log->target_type }} #{{ $log->target_id }}
                    </td>
                    <td class="px-4 py-3 text-xs text-mist font-mono">{{ $log->ip }}</td>
                    <td class="px-4 py-3 text-xs text-mist max-w-xs truncate font-mono">
                        @if($log->context)
                            {{ json_encode($log->context, JSON_UNESCAPED_UNICODE) }}
                        @else
                            —
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-mist">Belum ada entri audit log.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $logs->links() }}</div>
</div>
@endsection
