<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\StockUpdate;
use App\Models\StoreProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockUpdateController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $availability = $request->string('availability_status')->toString();

        $medicines = Medicine::with('category')
            ->filter($search, null, $availability)
            ->orderBy('availability_status')
            ->orderBy('medicine_name')
            ->paginate(10, ['*'], 'med_page')
            ->withQueryString();

        $stockLogs = StockUpdate::with(['medicine', 'user'])
            ->latest()
            ->paginate(12, ['*'], 'log_page')
            ->withQueryString();

        return view('admin.stock-updates.index', compact('medicines', 'stockLogs', 'search', 'availability'));
    }

    public function updateStock(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $request->validate([
            'availability_status' => ['required', 'in:' . Medicine::STATUS_AVAILABLE . ',' . Medicine::STATUS_OUT_OF_STOCK],
            'stock_quantity' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $prevStatus = $medicine->availability_status;
        $prevQuantity = $medicine->stock_quantity;

        $medicine->update([
            'availability_status' => $validated['availability_status'],
            'stock_quantity' => $validated['stock_quantity'] ?? $medicine->stock_quantity,
            'last_updated_at' => now(),
        ]);

        StockUpdate::create([
            'medicine_id' => $medicine->id,
            'medicine_name_snapshot' => $medicine->medicine_name,
            'action' => $prevStatus !== $medicine->availability_status ? 'status_updated' : 'stock_updated',
            'previous_status' => $prevStatus,
            'new_status' => $medicine->availability_status,
            'previous_quantity' => $prevQuantity,
            'new_quantity' => $medicine->stock_quantity,
            'notes' => $validated['notes'] ?: 'Quick stock status update.',
            'updated_by' => $request->user()->id,
        ]);

        StoreProfile::touchWebsiteUpdated();

        return back()->with('success', "Stock updated for \"{$medicine->medicine_name}\".");
    }
}
