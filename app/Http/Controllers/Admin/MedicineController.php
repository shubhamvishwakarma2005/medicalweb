<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\StockUpdate;
use App\Models\StoreProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $categories = MedicineCategory::orderBy('name')->get();
        $search = $request->string('search')->toString();
        $categoryId = $request->string('category_id')->toString();
        $availability = $request->string('availability_status')->toString();

        $medicines = Medicine::with('category')
            ->filter($search, $categoryId, $availability)
            ->orderByDesc('last_updated_at')
            ->orderBy('medicine_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.medicines.index', compact(
            'medicines',
            'categories',
            'search',
            'categoryId',
            'availability',
        ));
    }

    public function create(): View
    {
        $categories = MedicineCategory::orderBy('name')->get();
        $storeProfile = StoreProfile::current();

        return view('admin.medicines.form', [
            'medicine' => new Medicine(['availability_status' => Medicine::STATUS_AVAILABLE]),
            'categories' => $categories,
            'storeProfile' => $storeProfile,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMedicine($request);
        $categoryId = $this->resolveCategoryId($validated);

        $medicine = Medicine::create([
            'category_id' => $categoryId,
            'medicine_name' => $validated['medicine_name'],
            'generic_name' => $validated['generic_name'],
            'manufacturer' => $validated['manufacturer'],
            'pack_size' => $validated['pack_size'] ?? null,
            'price' => $validated['price'],
            'stock_quantity' => $validated['stock_quantity'] ?? null,
            'availability_status' => $validated['availability_status'],
            'ptr' => $validated['ptr'] ?? null,
            'ptc' => $validated['ptc'] ?? null,
            'last_updated_at' => now(),
        ]);

        StockUpdate::create([
            'medicine_id' => $medicine->id,
            'medicine_name_snapshot' => $medicine->medicine_name,
            'action' => 'added',
            'previous_status' => null,
            'new_status' => $medicine->availability_status,
            'previous_quantity' => null,
            'new_quantity' => $medicine->stock_quantity,
            'notes' => 'New medicine added to catalog.',
            'updated_by' => $request->user()->id,
        ]);

        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.medicines.index')
            ->with('success', "Medicine \"{$medicine->medicine_name}\" added to inventory.");
    }

    public function edit(Medicine $medicine): View
    {
        $categories = MedicineCategory::orderBy('name')->get();
        $storeProfile = StoreProfile::current();

        return view('admin.medicines.form', compact('medicine', 'categories', 'storeProfile'));
    }

    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $this->validateMedicine($request);
        $categoryId = $this->resolveCategoryId($validated);

        $prevStatus = $medicine->availability_status;
        $prevQuantity = $medicine->stock_quantity;

        $medicine->update([
            'category_id' => $categoryId,
            'medicine_name' => $validated['medicine_name'],
            'generic_name' => $validated['generic_name'],
            'manufacturer' => $validated['manufacturer'],
            'pack_size' => $validated['pack_size'] ?? null,
            'price' => $validated['price'],
            'stock_quantity' => $validated['stock_quantity'] ?? null,
            'availability_status' => $validated['availability_status'],
            'ptr' => $validated['ptr'] ?? null,
            'ptc' => $validated['ptc'] ?? null,
            'last_updated_at' => now(),
        ]);

        StockUpdate::create([
            'medicine_id' => $medicine->id,
            'medicine_name_snapshot' => $medicine->medicine_name,
            'action' => $prevStatus !== $medicine->availability_status ? 'status_updated' : 'edited',
            'previous_status' => $prevStatus,
            'new_status' => $medicine->availability_status,
            'previous_quantity' => $prevQuantity,
            'new_quantity' => $medicine->stock_quantity,
            'notes' => 'Medicine record updated via Admin Catalog.',
            'updated_by' => $request->user()->id,
        ]);

        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.medicines.index')
            ->with('success', "Medicine \"{$medicine->medicine_name}\" updated successfully.");
    }

    public function destroy(Request $request, Medicine $medicine): RedirectResponse
    {
        $name = $medicine->medicine_name;
        $prevStatus = $medicine->availability_status;
        $prevQuantity = $medicine->stock_quantity;

        StockUpdate::create([
            'medicine_id' => null,
            'medicine_name_snapshot' => $name,
            'action' => 'deleted',
            'previous_status' => $prevStatus,
            'new_status' => null,
            'previous_quantity' => $prevQuantity,
            'new_quantity' => null,
            'notes' => 'Medicine removed from catalog.',
            'updated_by' => $request->user()->id,
        ]);

        $medicine->delete();
        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.medicines.index')
            ->with('success', "Medicine \"{$name}\" removed from inventory.");
    }

    public function exportCsv(): StreamedResponse
    {
        $medicines = Medicine::with('category')->orderBy('medicine_name')->get();

        return response()->streamDownload(function () use ($medicines): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'medicine_name',
                'generic_name',
                'category',
                'manufacturer',
                'pack_size',
                'price',
                'stock_quantity',
                'availability_status',
                'ptr',
                'ptc',
            ]);

            foreach ($medicines as $med) {
                fputcsv($handle, [
                    $med->medicine_name,
                    $med->generic_name,
                    $med->category->name ?? 'General',
                    $med->manufacturer,
                    $med->pack_size,
                    $med->price,
                    $med->stock_quantity,
                    $med->availability_status,
                    $med->ptr,
                    $med->ptc,
                ]);
            }

            fclose($handle);
        }, 'citycare-medicines-demo-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function downloadCsvTemplate(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'medicine_name',
                'generic_name',
                'category',
                'manufacturer',
                'pack_size',
                'price',
                'stock_quantity',
                'availability_status',
                'ptr',
                'ptc',
            ]);
            fputcsv($handle, [
                'Sample Paracetamol 500mg',
                'Paracetamol IP 500 mg',
                'Analgesics & Antipyretics',
                'Sample Pharma Ltd',
                'Strip of 10 Tablets',
                '22.50',
                '60',
                'available',
                '16.00',
                '18.00',
            ]);
            fclose($handle);
        }, 'citycare-medicines-template.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');

        if (! $handle) {
            return back()->with('error', 'Unable to read the uploaded CSV file.');
        }

        $header = fgetcsv($handle);
        if (! $header || ! in_array('medicine_name', $header, true)) {
            fclose($handle);

            return back()->with('error', 'Invalid CSV header. Please download and use the sample CSV template.');
        }

        $header = array_map('trim', $header);
        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($header)) {
                continue;
            }

            $data = array_combine($header, $row);
            $name = trim((string) ($data['medicine_name'] ?? ''));
            $generic = trim((string) ($data['generic_name'] ?? ''));
            $manufacturer = trim((string) ($data['manufacturer'] ?? ''));

            if ($name === '' || $generic === '' || $manufacturer === '') {
                continue;
            }

            $categoryName = trim((string) ($data['category'] ?? 'General')) ?: 'General';
            $category = MedicineCategory::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName]
            );

            $status = trim((string) ($data['availability_status'] ?? '')) === Medicine::STATUS_OUT_OF_STOCK
                ? Medicine::STATUS_OUT_OF_STOCK
                : Medicine::STATUS_AVAILABLE;

            $medicine = Medicine::updateOrCreate(
                ['medicine_name' => $name],
                [
                    'category_id' => $category->id,
                    'generic_name' => $generic,
                    'manufacturer' => $manufacturer,
                    'pack_size' => trim((string) ($data['pack_size'] ?? '')) ?: null,
                    'price' => is_numeric($data['price'] ?? null) ? (float) $data['price'] : 0,
                    'stock_quantity' => is_numeric($data['stock_quantity'] ?? null) ? (int) $data['stock_quantity'] : null,
                    'availability_status' => $status,
                    'ptr' => is_numeric($data['ptr'] ?? null) ? (float) $data['ptr'] : null,
                    'ptc' => is_numeric($data['ptc'] ?? null) ? (float) $data['ptc'] : null,
                    'last_updated_at' => now(),
                ]
            );

            StockUpdate::create([
                'medicine_id' => $medicine->id,
                'medicine_name_snapshot' => $medicine->medicine_name,
                'action' => 'csv_imported',
                'previous_status' => null,
                'new_status' => $medicine->availability_status,
                'previous_quantity' => null,
                'new_quantity' => $medicine->stock_quantity,
                'notes' => 'Imported via bulk CSV upload.',
                'updated_by' => $request->user()->id,
            ]);

            $imported++;
        }

        fclose($handle);
        StoreProfile::touchWebsiteUpdated();

        return redirect()->route('admin.medicines.index')
            ->with('success', "Bulk CSV import finished: {$imported} medicine record(s) processed.");
    }

    private function validateMedicine(Request $request): array
    {
        return $request->validate([
            'medicine_name' => ['required', 'string', 'max:160'],
            'generic_name' => ['required', 'string', 'max:200'],
            'category_id' => ['nullable', 'exists:medicine_categories,id', 'required_without:new_category_name'],
            'new_category_name' => ['nullable', 'string', 'max:100'],
            'manufacturer' => ['required', 'string', 'max:150'],
            'pack_size' => ['nullable', 'string', 'max:80'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'stock_quantity' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'availability_status' => ['required', 'in:' . Medicine::STATUS_AVAILABLE . ',' . Medicine::STATUS_OUT_OF_STOCK],
            'ptr' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'ptc' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
        ]);
    }

    private function resolveCategoryId(array $validated): int
    {
        if (! empty($validated['new_category_name'])) {
            $name = trim($validated['new_category_name']);
            $category = MedicineCategory::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );

            return $category->id;
        }

        return (int) $validated['category_id'];
    }
}
