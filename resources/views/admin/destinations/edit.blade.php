@extends('layouts.admin')

@section('title', 'Edit Destination – '.$destination->name)
@section('page_title', 'Edit Destination')

@section('content')
    <div class="max-w-xl bg-white rounded-3xl shadow-md border border-primary-green/10 p-7">
        <form action="{{ route('admin.destinations.update', $destination) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <x-input-label for="name" value="Destination Name" />
                <x-text-input id="name" name="name" type="text" :value="old('name', $destination->name)" required />
            </div>

            <div>
                <x-input-label for="description" value="Description" />
                <textarea id="description" name="description" rows="4" class="w-full rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3">{{ old('description', $destination->description) }}</textarea>
            </div>

            <div>
                <x-input-label for="photo_path" value="Photo (Optional)" />
                <input id="photo_path" name="photo_path" type="file" class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-cream-bg file:text-primary-green hover:file:bg-secondary-yellow" />
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold text-dark-text">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $destination->is_active)) class="rounded border-gray-300 text-primary-green focus:ring-primary-green" />
                <span>Active</span>
            </label>

            <div class="pt-3 flex items-center gap-3">
                <x-primary-button>Update Destination</x-primary-button>
                <a href="{{ route('admin.destinations.index') }}" class="px-5 py-2.5 rounded-full bg-cream-bg text-primary-green text-sm font-bold">Cancel</a>
            </div>
        </form>
    </div>
@endsection
