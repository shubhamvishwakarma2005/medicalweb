<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplianceCheck;
use App\Models\ContactInquiry;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\StockUpdate;
use App\Models\StoreProfile;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $storeProfile = StoreProfile::current();

        $totalMedicines = Medicine::count();
        $availableMedicines = Medicine::where('availability_status', Medicine::STATUS_AVAILABLE)->count();
        $outOfStockMedicines = Medicine::where('availability_status', Medicine::STATUS_OUT_OF_STOCK)->count();
        $totalCategories = MedicineCategory::count();
        $newInquiriesCount = ContactInquiry::where('status', ContactInquiry::STATUS_NEW)->count();
        $complianceAttentionCount = ComplianceCheck::where('status', '!=', ComplianceCheck::STATUS_COMPLIANT)->count();

        $recentStockUpdates = StockUpdate::with(['medicine', 'user'])
            ->latest()
            ->limit(8)
            ->get();

        $recentMedicines = Medicine::with('category')
            ->latest()
            ->limit(6)
            ->get();

        $lastWebsiteUpdate = $storeProfile?->last_website_updated_at ?? Medicine::max('last_updated_at');

        $categoryStats = MedicineCategory::query()
            ->withCount([
                'medicines',
                'medicines as available_count' => fn ($q) => $q->where('availability_status', Medicine::STATUS_AVAILABLE),
                'medicines as out_of_stock_count' => fn ($q) => $q->where('availability_status', Medicine::STATUS_OUT_OF_STOCK),
            ])
            ->orderByDesc('medicines_count')
            ->get();

        return view('admin.dashboard', compact(
            'storeProfile',
            'totalMedicines',
            'availableMedicines',
            'outOfStockMedicines',
            'totalCategories',
            'newInquiriesCount',
            'complianceAttentionCount',
            'recentStockUpdates',
            'recentMedicines',
            'lastWebsiteUpdate',
            'categoryStats',
        ));
    }

    public function preview(): View
    {
        return view('admin.preview');
    }
}
