<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pharmacist;
use App\Models\StoreProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PharmacistController extends Controller
{
    public function index(): View
    {
        $pharmacists = Pharmacist::orderByDesc('is_primary')->orderBy('id')->get();

        return view('admin.pharmacists.index', compact('pharmacists'));
    }

    public function create(): View
    {
        return view('admin.pharmacists.form', [
            'pharmacist' => new Pharmacist(['is_active' => true, 'is_primary' => false]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePharmacist($request);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('pharmacists', 'public');
        }

        $validated['is_primary'] = $request->boolean('is_primary');
        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['is_primary']) {
            Pharmacist::query()->update(['is_primary' => false]);
        }

        Pharmacist::create($validated);
        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.pharmacists.index')
            ->with('success', 'Pharmacist profile added successfully.');
    }

    public function edit(Pharmacist $pharmacist): View
    {
        return view('admin.pharmacists.form', compact('pharmacist'));
    }

    public function update(Request $request, Pharmacist $pharmacist): RedirectResponse
    {
        $validated = $this->validatePharmacist($request);

        if ($request->boolean('remove_photo') && $pharmacist->photo_path) {
            if (! str_starts_with($pharmacist->photo_path, 'images/')) {
                Storage::disk('public')->delete($pharmacist->photo_path);
            }
            $validated['photo_path'] = null;
        }

        if ($request->hasFile('photo')) {
            if ($pharmacist->photo_path && ! str_starts_with($pharmacist->photo_path, 'images/')) {
                Storage::disk('public')->delete($pharmacist->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('pharmacists', 'public');
        }

        $validated['is_primary'] = $request->boolean('is_primary');
        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['is_primary']) {
            Pharmacist::where('id', '!=', $pharmacist->id)->update(['is_primary' => false]);
        }

        $pharmacist->update($validated);
        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.pharmacists.index')
            ->with('success', 'Pharmacist profile updated successfully.');
    }

    public function destroy(Pharmacist $pharmacist): RedirectResponse
    {
        if ($pharmacist->photo_path && ! str_starts_with($pharmacist->photo_path, 'images/')) {
            Storage::disk('public')->delete($pharmacist->photo_path);
        }

        $pharmacist->delete();
        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.pharmacists.index')
            ->with('success', 'Pharmacist profile deleted.');
    }

    private function validatePharmacist(Request $request): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'registration_number' => ['required', 'string', 'max:80'],
            'qualification' => ['required', 'string', 'max:150'],
            'designation' => ['nullable', 'string', 'max:120'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:70'],
            'pharmacy_association' => ['nullable', 'string', 'max:180'],
            'professional_profile' => ['nullable', 'string', 'max:3000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_primary' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
