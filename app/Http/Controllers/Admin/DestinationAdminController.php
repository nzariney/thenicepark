<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationAdminController extends Controller
{
    public function index()
    {
        $destinations = Destination::paginate(12);

        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        return view('admin.destinations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo_path' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('photo_path')) {
            $data['photo_path'] = $request->file('photo_path')->store('destinations', 'public');
        }

        Destination::create($data);

        return redirect()->route('admin.destinations.index')
            ->with('sweet_alert', [
                'title' => 'Berhasil',
                'text' => 'Destination berhasil ditambahkan.',
                'icon' => 'success',
                'timer' => 3000,
            ]);
    }

    public function edit(Destination $destination)
    {
        return view('admin.destinations.edit', compact('destination'));
    }

    public function update(Request $request, Destination $destination)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo_path' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('photo_path')) {
            $data['photo_path'] = $request->file('photo_path')->store('destinations', 'public');
        }

        $destination->update($data);

        return redirect()->route('admin.destinations.index')
            ->with('sweet_alert', [
                'title' => 'Berhasil',
                'text' => 'Destination berhasil diubah.',
                'icon' => 'success',
                'timer' => 3000,
            ]);
    }

    public function destroy(Destination $destination)
    {
        $destination->delete();

        return back()->with('sweet_alert', [
            'title' => 'Dihapus',
            'text' => 'Destination dihapus.',
            'icon' => 'success',
            'timer' => 3000,
        ]);
    }
}
