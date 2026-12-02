<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ETicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ETicketAdminController extends Controller
{
    public function index(): View
    {
        $eTickets = ETicket::with('order')->latest()->paginate(12);

        return view('admin.e-tickets.index', compact('eTickets'));
    }

    public function show(ETicket $eTicket): View
    {
        $eTicket->load('order.items.ticket', 'order.items.schoolPackage');

        return view('admin.e-tickets.show', compact('eTicket'));
    }

    /**
     * Validate and redeem a single-use E-Ticket token (booking_code).
     */
    public function validateToken(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:100'],
        ]);

        $token = strtoupper(trim($data['token']));
        $eTicket = ETicket::where('booking_code', $token)->first();

        if (! $eTicket) {
            return back()->with('sweet_alert', [
                'title' => 'Token Tidak Valid',
                'text' => "Token {$token} tidak ditemukan di sistem.",
                'icon' => 'error',
                'timer' => 4000,
            ]);
        }

        if ($eTicket->payment_status !== 'paid') {
            return back()->with('sweet_alert', [
                'title' => 'Belum Lunas',
                'text' => "Tiket {$token} belum berstatus lunas.",
                'icon' => 'warning',
                'timer' => 4000,
            ]);
        }

        if ($eTicket->usage_status === 'cancelled') {
            return back()->with('sweet_alert', [
                'title' => 'Tiket Dibatalkan',
                'text' => "Tiket {$token} sudah dibatalkan dan tidak berlaku.",
                'icon' => 'error',
                'timer' => 4000,
            ]);
        }

        $redeemed = DB::transaction(function () use ($eTicket): bool {
            return ETicket::whereKey($eTicket->id)
                ->where('usage_status', 'unused')
                ->update(['usage_status' => 'used']) > 0;
        });

        if (! $redeemed) {
            return back()->with('sweet_alert', [
                'title' => 'Token Sudah Digunakan!',
                'text' => "Token {$token} sudah pernah dipakai sebelumnya dan tidak dapat digunakan ulang.",
                'icon' => 'error',
                'timer' => 4500,
            ]);
        }

        return back()->with('sweet_alert', [
            'title' => 'Token Valid & Berhasil Dipakai!',
            'text' => "{$eTicket->customer_name} ({$eTicket->quantity} orang) berhasil check-in.",
            'icon' => 'success',
            'timer' => 4000,
        ]);
    }

    public function checkIn(ETicket $eTicket): RedirectResponse
    {
        if ($eTicket->payment_status !== 'paid') {
            return back()->with('sweet_alert', [
                'title' => 'Belum Lunas',
                'text' => "E-Ticket {$eTicket->booking_code} belum berstatus lunas.",
                'icon' => 'warning',
                'timer' => 4000,
            ]);
        }

        $redeemed = DB::transaction(function () use ($eTicket): bool {
            return ETicket::whereKey($eTicket->id)
                ->where('usage_status', 'unused')
                ->update(['usage_status' => 'used']) > 0;
        });

        if (! $redeemed) {
            return back()->with('sweet_alert', [
                'title' => 'Sudah Digunakan',
                'text' => "E-Ticket {$eTicket->booking_code} sudah pernah dipakai dan tidak dapat digunakan ulang.",
                'icon' => 'error',
                'timer' => 4000,
            ]);
        }

        return back()->with('sweet_alert', [
            'title' => 'Checked In',
            'text' => "E-Ticket {$eTicket->booking_code} berhasil divalidasi dan ditandai terpakai.",
            'icon' => 'success',
            'timer' => 3500,
        ]);
    }

    public function destroy(ETicket $eTicket): RedirectResponse
    {
        $eTicket->delete();

        return back()->with('sweet_alert', [
            'title' => 'Deleted',
            'text' => 'E-Ticket deleted.',
            'icon' => 'success',
            'timer' => 3000,
        ]);
    }
}
