@extends('layouts.admin')

@section('title', 'Edit School Package – '.$schoolPackage->name)
@section('page_title', 'Edit School Package')

@section('content')
    <div class="max-w-xl bg-white rounded-3xl shadow-md border border-primary-green/10 p-7">
        <form action="{{ route('admin.school-packages.update', $schoolPackage) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <x-input-label for="name" value="Package Name" />
                <x-text-input id="name" name="name" type="text" :value="old('name', $schoolPackage->name)" required />
            </div>

            <div>
                <x-input-label for="description" value="Description" />
                <textarea id="description" name="description" rows="4" class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3">{{ old('description', $schoolPackage->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="price_per_participant" value="Price / Student (Rp)" />
                    <x-text-input id="price_per_participant" name="price_per_participant" type="number" step="0.01" :value="old('price_per_participant', $schoolPackage->price_per_participant)" required />
                </div>
                <div>
                    <x-input-label for="min_participants" value="Min. Students" />
                    <x-text-input id="min_participants" name="min_participants" type="number" min="1" :value="old('min_participants', $schoolPackage->min_participants)" />
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold text-dark-text">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $schoolPackage->is_active)) class="rounded border-gray-300 text-primary-green focus:ring-primary-green" />
                <span>Active</span>
            </label>

            <div class="pt-3 flex items-center gap-3">
                <x-primary-button>Update Package</x-primary-button>
                <a href="{{ route('admin.school-packages.index') }}" class="px-5 py-2.5 rounded-full bg-cream-bg text-primary-green text-sm font-bold">Cancel</a>
            </div>
        </form>
    </div>
@endsection
