@extends('layouts.admin')

@section('title', 'Edit Order – '.$order->booking_code)
@section('page_title', 'Update Order Status')

@section('content')
    <div class="max-w-xl bg-white rounded-3xl shadow-md border border-primary-green/10 p-7">
        <h3 class="text-xl font-extrabold text-primary-green mb-4">{{ $order->booking_code }}</h3>
        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <x-input-label for="status" value="Order Status" />
                <select id="status" name="status" class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3">
                    @foreach (['pending', 'paid', 'cancelled', 'refunded'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-3">
                <x-primary-button>Save Changes</x-primary-button>
                <a href="{{ route('admin.orders.index') }}" class="px-5 py-2.5 rounded-full bg-cream-bg text-primary-green text-sm font-bold">Cancel</a>
            </div>
        </form>
    </div>
@endsection
