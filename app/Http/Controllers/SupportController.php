<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SupportController extends Controller
{
    public function index(): View
    {
        return view('support');
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot
        if ($request->filled('website')) {
            return redirect()->route('support.index');
        }

        $data = $request->validate([
            'buyer_name'  => ['required', 'string', 'max:120'],
            'discord_tag' => ['required', 'string', 'max:80'],
            'email'       => ['nullable', 'email', 'max:150'],
            'category'    => ['required', 'string', 'max:80'],
            'subject'     => ['required', 'string', 'max:150'],
            'message'     => ['required', 'string', 'max:2000'],
            'website'     => ['prohibited'],  // honeypot
        ]);

        // Kode tiket: TKT- + ULID (tidak bisa ditebak, tidak bisa dienumerasi)
        $data['ticket_code'] = 'TKT-'.strtoupper(Str::ulid());
        $ticket = SupportTicket::create($data);

        return redirect()->route('support.show', $ticket->ticket_code)
            ->with('success', "Tiket {$ticket->ticket_code} berhasil dibuat. Simpan kode ini untuk melihat balasan.");
    }

    /**
     * Halaman status tiket untuk pembeli — lihat pesan dan balasan admin.
     * Semua output dirender {{ }} bukan {!! !!}.
     */
    public function show(string $ticketCode): View
    {
        $ticket = SupportTicket::where('ticket_code', $ticketCode)->firstOrFail();

        return view('support-status', compact('ticket'));
    }
}
