@extends('layouts.admin')

@section('title', 'Edit Ticket – '.$ticket->name)
@section('page_title', 'Edit Ticket')

@section('content')
    <div class="max-w-xl bg-white rounded-3xl shadow-md border border-primary-green/10 p-7">
        <form action="{{ route('admin.tickets.update', $ticket) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <x-input-label for="name" value="Ticket Name" />
                <x-text-input id="name" name="name" type="text" :value="old('name', $ticket->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="description" value="Description" />
                <textarea id="description" name="description" rows="3" class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3">{{ old('description', $ticket->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="price_normal" value="Normal Price (Rp)" />
                    <x-text-input id="price_normal" name="price_normal" type="number" step="0.01" :value="old('price_normal', $ticket->price_normal)" required />
                </div>
                <div>
                    <x-input-label for="price_promo" value="Promo Price (Optional)" />
                    <x-text-input id="price_promo" name="price_promo" type="number" step="0.01" :value="old('price_promo', $ticket->price_promo)" />
                </div>
            </div>

            <div>
                <x-input-label for="photo_path" value="Cover Photo (Optional)" />
                <input id="photo_path" name="photo_path" type="file" class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-cream-bg file:text-primary-green hover:file:bg-secondary-yellow" />
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold text-dark-text">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $ticket->is_active)) class="rounded border-gray-300 text-primary-green focus:ring-primary-green" />
                <span>Active</span>
            </label>

            <div class="pt-3 flex items-center gap-3">
                <x-primary-button>Update Ticket</x-primary-button>
                <a href="{{ route('admin.tickets.index') }}" class="px-5 py-2.5 rounded-full bg-cream-bg text-primary-green text-sm font-bold">Cancel</a>
            </div>
        </form>
    </div>
@endsection
