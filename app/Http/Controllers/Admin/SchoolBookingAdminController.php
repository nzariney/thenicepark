<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class SchoolBookingAdminController extends Controller
{
    /**
     * Display school package applications / bookings.
     */
    public function index(): View
    {
        $bookings = Order::with(['user', 'payment', 'items.schoolPackage'])
            ->whereHas('items', fn ($q) => $q->whereNotNull('school_package_id'))
            ->latest()
            ->paginate(12);

        return view('admin.school-bookings.index', compact('bookings'));
    }
}
