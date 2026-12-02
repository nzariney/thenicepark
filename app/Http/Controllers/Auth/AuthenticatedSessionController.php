<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        if ($request->user()?->is_admin) {
            return redirect()->route('admin.dashboard')->with('sweet_alert', [
                'title' => 'Welcome Back!',
                'text' => 'Logged in to Admin Console.',
                'icon' => 'success',
                'timer' => 3000,
            ]);
        }

        return redirect()->intended(route('dashboard', absolute: false))->with('sweet_alert', [
            'title' => 'Welcome Back!',
            'text' => 'You are now logged in.',
            'icon' => 'success',
            'timer' => 3000,
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')->with('sweet_alert', [
            'title' => 'Logged Out',
            'text' => 'You have been signed out safely.',
            'icon' => 'info',
            'timer' => 3000,
        ]);
    }
}
