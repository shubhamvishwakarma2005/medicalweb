<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MedicineCategory;
use App\Models\StoreProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:medicine_categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        MedicineCategory::create([
            'name' => trim($validated['name']),
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.medicines.index')
            ->with('success', "Category \"{$validated['name']}\" created.");
    }

    public function update(Request $request, MedicineCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:medicine_categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $category->update([
            'name' => trim($validated['name']),
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.medicines.index')
            ->with('success', "Category \"{$category->name}\" updated.");
    }

    public function destroy(MedicineCategory $category): RedirectResponse
    {
        if ($category->medicines()->exists()) {
            return redirect()->route('admin.medicines.index')
                ->with('error', "Cannot delete category \"{$category->name}\" while medicines are assigned to it.");
        }

        $name = $category->name;
        $category->delete();
        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.medicines.index')
            ->with('success', "Category \"{$name}\" deleted.");
    }
}
