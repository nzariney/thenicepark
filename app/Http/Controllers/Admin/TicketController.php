<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::paginate(12);

        return view('admin.tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('admin.tickets.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price_normal' => 'required|numeric',
            'price_promo' => 'nullable|numeric',
            'is_active' => 'boolean',
            'photo_path' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo_path')) {
            $data['photo_path'] = $request->file('photo_path')
                ->store('tickets', 'public');
        }

        Ticket::create($data);

        return redirect()->route('admin.tickets.index')
            ->with('sweet_alert', [
                'title' => 'Berhasil',
                'text' => 'Ticket berhasil ditambahkan.',
                'icon' => 'success',
                'timer' => 3000,
            ]);
    }

    public function edit(Ticket $ticket)
    {
        return view('admin.tickets.edit', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price_normal' => 'required|numeric',
            'price_promo' => 'nullable|numeric',
            'is_active' => 'boolean',
            'photo_path' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo_path')) {
            $data['photo_path'] = $request->file('photo_path')
                ->store('tickets', 'public');
        }

        $ticket->update($data);

        return redirect()->route('admin.tickets.index')
            ->with('sweet_alert', [
                'title' => 'Berhasil',
                'text' => 'Ticket berhasil diubah.',
                'icon' => 'success',
                'timer' => 3000,
            ]);
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return back()->with('sweet_alert', [
            'title' => 'Dihapus',
            'text' => 'Ticket dihapus.',
            'icon' => 'success',
            'timer' => 3000,
        ]);
    }
}
