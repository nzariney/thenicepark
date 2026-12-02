<?php

namespace App\Http\Controllers;

use App\Models\Destination;

class DestinationController extends Controller
{
    /**
     * Display a listing of active destinations.
     */
    public function index()
    {
        $destinations = Destination::where('is_active', true)->paginate(9);

        return view('destinations.index', compact('destinations'));
    }

    /**
     * Show the detail of a destination.
     */
    public function show(Destination $destination)
    {
        abort_unless($destination->is_active, 404);

        return view('destinations.show', compact('destination'));
    }
}
