<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Models\DrugLicense;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\Pharmacist;
use App\Models\StoreProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $storeProfile = StoreProfile::current();
        $primaryPharmacist = Pharmacist::where('is_active', true)
            ->orderByDesc('is_primary')
            ->first();
        $drugLicenses = DrugLicense::where('is_active', true)->orderBy('id')->get();

        $featuredMedicines = Medicine::with('category')
            ->orderByDesc('last_updated_at')
            ->limit(6)
            ->get();

        $totalMedicines = Medicine::count();
        $availableMedicines = Medicine::where('availability_status', Medicine::STATUS_AVAILABLE)->count();
        $totalCategories = MedicineCategory::count();
        $latestStockUpdate = Medicine::max('last_updated_at');

        return view('public.home', compact(
            'storeProfile',
            'primaryPharmacist',
            'drugLicenses',
            'featuredMedicines',
            'totalMedicines',
            'availableMedicines',
            'totalCategories',
            'latestStockUpdate',
        ));
    }

    public function about(): View
    {
        $storeProfile = StoreProfile::current();
        $primaryPharmacist = Pharmacist::where('is_active', true)
            ->orderByDesc('is_primary')
            ->first();
        $licensesCount = DrugLicense::where('is_active', true)->count();
        $medicineCount = Medicine::count();
        $categoryCount = MedicineCategory::count();

        return view('public.about', compact(
            'storeProfile',
            'primaryPharmacist',
            'licensesCount',
            'medicineCount',
            'categoryCount',
        ));
    }

    public function drugLicense(): View
    {
        $storeProfile = StoreProfile::current();
        $drugLicenses = DrugLicense::where('is_active', true)->orderBy('id')->get();

        return view('public.drug-license', compact('storeProfile', 'drugLicenses'));
    }

    public function pharmacist(): View
    {
        $storeProfile = StoreProfile::current();
        $pharmacists = Pharmacist::where('is_active', true)
            ->orderByDesc('is_primary')
            ->orderBy('id')
            ->get();

        return view('public.pharmacist', compact('storeProfile', 'pharmacists'));
    }

    public function medicines(Request $request): View
    {
        $storeProfile = StoreProfile::current();
        $categories = MedicineCategory::orderBy('name')->get();

        $search = $request->string('search')->toString();
        $categoryId = $request->string('category')->toString();
        $availability = $request->string('availability')->toString();

        $medicines = Medicine::with('category')
            ->filter($search, $categoryId, $availability)
            ->orderBy('medicine_name')
            ->paginate(12)
            ->withQueryString();

        $totalMedicines = Medicine::count();
        $availableMedicines = Medicine::where('availability_status', Medicine::STATUS_AVAILABLE)->count();
        $outOfStockMedicines = Medicine::where('availability_status', Medicine::STATUS_OUT_OF_STOCK)->count();
        $latestStockUpdate = Medicine::max('last_updated_at');

        return view('public.medicines', compact(
            'storeProfile',
            'categories',
            'medicines',
            'search',
            'categoryId',
            'availability',
            'totalMedicines',
            'availableMedicines',
            'outOfStockMedicines',
            'latestStockUpdate',
        ));
    }

    public function contact(): View
    {
        $storeProfile = StoreProfile::current();
        $primaryPharmacist = Pharmacist::where('is_active', true)
            ->orderByDesc('is_primary')
            ->first();

        return view('public.contact', compact('storeProfile', 'primaryPharmacist'));
    }

    public function submitInquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactInquiry::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => ContactInquiry::STATUS_NEW,
        ]);

        return redirect()->route('contact')
            ->with('success', 'Your inquiry has been recorded in this demo portal. For immediate assistance, please call our store desk.');
    }
}
