@extends('layouts.admin')

@section('title', 'Edit Voucher – '.$voucher->code)
@section('page_title', 'Edit Voucher – '.$voucher->code)

@section('content')
    <div class="max-w-xl bg-white rounded-3xl shadow-md border border-primary-green/10 p-7">
        <form method="POST" action="{{ route('admin.vouchers.update', $voucher) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <x-input-label for="code" value="Voucher Code" />
                <x-text-input id="code" name="code" type="text" :value="old('code', $voucher->code)" required />
                <x-input-error :messages="$errors->get('code')" class="mt-1" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="type" value="Discount Type" />
                    <select id="type" name="type" class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3">
                        <option value="fixed" @selected(old('type', $voucher->type) === 'fixed')>Fixed Amount (Rp)</option>
                        <option value="percentage" @selected(old('type', $voucher->type) === 'percentage')>Percentage (%)</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="value" value="Value" />
                    <x-text-input id="value" name="value" type="number" step="0.01" :value="old('value', $voucher->value)" required />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="max_discount" value="Max Discount (Rp, Optional)" />
                    <x-text-input id="max_discount" name="max_discount" type="number" step="0.01" :value="old('max_discount', $voucher->max_discount)" />
                </div>
                <div>
                    <x-input-label for="min_transaction" value="Min. Transaction (Rp, Optional)" />
                    <x-text-input id="min_transaction" name="min_transaction" type="number" step="0.01" :value="old('min_transaction', $voucher->min_transaction)" />
                </div>
            </div>

            <div>
                <x-input-label for="expires_at" value="Expiry Date (Optional)" />
                <x-text-input id="expires_at" name="expires_at" type="date" :value="old('expires_at', $voucher->expires_at?->toDateString())" />
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold text-dark-text">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $voucher->is_active)) class="rounded border-gray-300 text-primary-green focus:ring-primary-green" />
                <span>Active</span>
            </label>

            <div class="pt-3 flex items-center gap-3">
                <x-primary-button>Update Voucher</x-primary-button>
                <a href="{{ route('admin.vouchers.index') }}" class="px-5 py-2.5 rounded-full bg-cream-bg text-primary-green text-sm font-bold">Cancel</a>
            </div>
        </form>
    </div>
@endsection
