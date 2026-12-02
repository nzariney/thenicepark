<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentAdminController extends Controller
{
    /**
     * Display a listing of Midtrans payment transactions.
     */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');

        $payments = Payment::with('order.user')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.payments.index', compact('payments', 'status'));
    }
}
