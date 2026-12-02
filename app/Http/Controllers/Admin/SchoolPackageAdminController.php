<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolPackageAdminController extends Controller
{
    public function index(): View
    {
        $packages = SchoolPackage::latest()->paginate(12);

        return view('admin.school-packages.index', compact('packages'));
    }

    public function create(): View
    {
        return view('admin.school-packages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price_per_participant' => ['required', 'numeric', 'min:0'],
            'min_participants' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['min_participants'] = $data['min_participants'] ?? 1;
        $data['is_active'] = $request->boolean('is_active');

        SchoolPackage::create($data);

        return redirect()->route('admin.school-packages.index')
            ->with('sweet_alert', [
                'title' => 'Success',
                'text' => 'School package created successfully.',
                'icon' => 'success',
                'timer' => 3000,
            ]);
    }

    public function edit(SchoolPackage $schoolPackage): View
    {
        return view('admin.school-packages.edit', compact('schoolPackage'));
    }

    public function update(Request $request, SchoolPackage $schoolPackage): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price_per_participant' => ['required', 'numeric', 'min:0'],
            'min_participants' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['min_participants'] = $data['min_participants'] ?? $schoolPackage->min_participants;
        $data['is_active'] = $request->boolean('is_active');

        $schoolPackage->update($data);

        return redirect()->route('admin.school-packages.index')
            ->with('sweet_alert', [
                'title' => 'Success',
                'text' => 'School package updated successfully.',
                'icon' => 'success',
                'timer' => 3000,
            ]);
    }

    public function destroy(SchoolPackage $schoolPackage): RedirectResponse
    {
        $schoolPackage->delete();

        return back()->with('sweet_alert', [
            'title' => 'Deleted',
            'text' => 'School package deleted.',
            'icon' => 'success',
            'timer' => 3000,
        ]);
    }
}
