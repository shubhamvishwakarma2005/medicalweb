<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DrugLicense;
use App\Models\StoreProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DrugLicenseController extends Controller
{
    public function index(): View
    {
        $licenses = DrugLicense::orderByDesc('is_active')->orderBy('id')->get();

        return view('admin.licenses.index', compact('licenses'));
    }

    public function create(): View
    {
        $storeProfile = StoreProfile::current();

        return view('admin.licenses.form', [
            'license' => new DrugLicense([
                'pharmacy_name' => $storeProfile?->store_name ?? 'CityCare Medical Store',
                'license_holder_name' => $storeProfile?->owner_name ?? 'Rajesh Kumar',
                'store_address' => $storeProfile?->address ?? 'Gomti Nagar, Lucknow, Uttar Pradesh, India',
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLicense($request);

        if ($request->hasFile('document')) {
            $validated['document_path'] = $request->file('document')->store('licenses', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        DrugLicense::create($validated);
        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.licenses.index')
            ->with('success', 'Drug license record added successfully.');
    }

    public function edit(DrugLicense $license): View
    {
        return view('admin.licenses.form', compact('license'));
    }

    public function update(Request $request, DrugLicense $license): RedirectResponse
    {
        $validated = $this->validateLicense($request);

        if ($request->boolean('remove_document') && $license->document_path) {
            Storage::disk('public')->delete($license->document_path);
            $validated['document_path'] = null;
        }

        if ($request->hasFile('document')) {
            if ($license->document_path) {
                Storage::disk('public')->delete($license->document_path);
            }
            $validated['document_path'] = $request->file('document')->store('licenses', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $license->update($validated);
        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.licenses.index')
            ->with('success', 'Drug license record updated successfully.');
    }

    public function destroy(DrugLicense $license): RedirectResponse
    {
        if ($license->document_path) {
            Storage::disk('public')->delete($license->document_path);
        }

        $license->delete();
        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.licenses.index')
            ->with('success', 'Drug license record deleted.');
    }

    private function validateLicense(Request $request): array
    {
        return $request->validate([
            'pharmacy_name' => ['required', 'string', 'max:150'],
            'license_holder_name' => ['required', 'string', 'max:120'],
            'license_number' => ['required', 'string', 'max:100'],
            'license_type' => ['required', 'string', 'max:120'],
            'store_address' => ['required', 'string', 'max:500'],
            'issuing_authority' => ['nullable', 'string', 'max:180'],
            'issue_date' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
