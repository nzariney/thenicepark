<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    /**
     * Display a listing of active tickets with search and price sorting.
     */
    public function index(Request $request): View
    {
        $query = Ticket::where('is_active', true);

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        match ($request->query('sort')) {
            'price_asc' => $query->orderByRaw('COALESCE(price_promo, price_normal) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(price_promo, price_normal) DESC'),
            default => $query->latest(),
        };

        $tickets = $query->paginate(12);

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the detail of a ticket.
     */
    public function show(Ticket $ticket): View
    {
        abort_if(! $ticket->is_active, 404);

        return view('tickets.show', compact('ticket'));
    }
}
