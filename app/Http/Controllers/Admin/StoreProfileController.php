<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StoreProfileController extends Controller
{
    public function edit(): View
    {
        $profile = StoreProfile::current() ?? new StoreProfile();

        return view('admin.store-profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'owner_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'whatsapp_number' => ['nullable', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:150'],
            'address' => ['required', 'string', 'max:500'],
            'business_days' => ['required', 'string', 'max:100'],
            'opening_time' => ['required', 'string', 'max:30'],
            'closing_time' => ['required', 'string', 'max:30'],
            'about_intro' => ['nullable', 'string', 'max:2000'],
            'commitment_text' => ['nullable', 'string', 'max:2000'],
            'google_maps_embed_url' => ['nullable', 'string', 'max:1000'],
            'google_maps_directions_url' => ['nullable', 'url', 'max:1000'],
            'is_hospital_pharmacy' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $profile = StoreProfile::current() ?? new StoreProfile();

        if ($request->boolean('remove_logo') && $profile->logo_path) {
            if (! str_starts_with($profile->logo_path, 'images/')) {
                Storage::disk('public')->delete($profile->logo_path);
            }
            $profile->logo_path = null;
        }

        if ($request->hasFile('logo')) {
            if ($profile->logo_path && ! str_starts_with($profile->logo_path, 'images/')) {
                Storage::disk('public')->delete($profile->logo_path);
            }
            $profile->logo_path = $request->file('logo')->store('store/logos', 'public');
        }

        $profile->fill([
            'store_name' => $validated['store_name'],
            'tagline' => $validated['tagline'] ?? null,
            'owner_name' => $validated['owner_name'],
            'phone' => $validated['phone'],
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            'email' => $validated['email'],
            'address' => $validated['address'],
            'business_days' => $validated['business_days'],
            'opening_time' => $validated['opening_time'],
            'closing_time' => $validated['closing_time'],
            'about_intro' => $validated['about_intro'] ?? null,
            'commitment_text' => $validated['commitment_text'] ?? null,
            'google_maps_embed_url' => $validated['google_maps_embed_url'] ?? null,
            'google_maps_directions_url' => $validated['google_maps_directions_url'] ?? null,
            'is_hospital_pharmacy' => $request->boolean('is_hospital_pharmacy'),
            'last_website_updated_at' => now(),
        ]);

        $profile->save();

        return redirect()->route('admin.store-profile.edit')
            ->with('success', 'Store profile updated and synced with the public website.');
    }
}
