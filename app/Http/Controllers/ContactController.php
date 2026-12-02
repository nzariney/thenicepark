<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Handle an incoming contact inquiry submission.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'topic' => ['required', 'string', 'max:80'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        Log::info('Park contact inquiry received.', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'topic' => $validated['topic'],
        ]);

        return back()
            ->with('contact_success', 'Thank you, '.$validated['name'].'! Your message has been received. Our team will get back to you shortly.')
            ->withFragment('contact');
    }
}
