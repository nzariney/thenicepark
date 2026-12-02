<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function index()
    {
        $orders = Order::paginate(12);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|string',
            // add other fields as needed
        ]);

        $order->update($data);

        return redirect()->route('admin.orders.index')
            ->with('sweet_alert', [
                'title' => 'Berhasil',
                'text' => 'Order berhasil diubah.',
                'icon' => 'success',
                'timer' => 3000,
            ]);
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return back()->with('sweet_alert', [
            'title' => 'Dihapus',
            'text' => 'Order dihapus.',
            'icon' => 'success',
            'timer' => 3000,
        ]);
    }
}
