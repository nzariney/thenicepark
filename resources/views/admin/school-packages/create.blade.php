@extends('layouts.admin')

@section('title', 'Create School Package – The Nice Park Admin')
@section('page_title', 'Create School Package')

@section('content')
    <div class="max-w-xl bg-white rounded-3xl shadow-md border border-primary-green/10 p-7">
        <form action="{{ route('admin.school-packages.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <x-input-label for="name" value="Package Name" />
                <x-text-input id="name" name="name" type="text" :value="old('name')" required />
            </div>

            <div>
                <x-input-label for="description" value="Description" />
                <textarea id="description" name="description" rows="4" class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="price_per_participant" value="Price / Student (Rp)" />
                    <x-text-input id="price_per_participant" name="price_per_participant" type="number" step="0.01" :value="old('price_per_participant')" required />
                </div>
                <div>
                    <x-input-label for="min_participants" value="Min. Students" />
                    <x-text-input id="min_participants" name="min_participants" type="number" min="1" :value="old('min_participants', 20)" />
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold text-dark-text">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-primary-green focus:ring-primary-green" />
                <span>Active</span>
            </label>

            <div class="pt-3 flex items-center gap-3">
                <x-primary-button>Save Package</x-primary-button>
                <a href="{{ route('admin.school-packages.index') }}" class="px-5 py-2.5 rounded-full bg-cream-bg text-primary-green text-sm font-bold">Cancel</a>
            </div>
        </form>
    </div>
@endsection
