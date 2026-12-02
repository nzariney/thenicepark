<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserAdminController extends Controller
{
    /**
     * Display registered users and administrators.
     */
    public function index(): View
    {
        $users = User::withCount('orders')->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }
}
