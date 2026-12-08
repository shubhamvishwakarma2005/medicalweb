<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DrugLicense;
use App\Models\Pharmacist;
use App\Models\StoreProfile;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class QrCodeController extends Controller
{
    public function __construct(private readonly QrCodeService $qrCodeService)
    {
    }

    public function index(Request $request): View
    {
        $storeProfile = StoreProfile::current();
        $primaryLicense = DrugLicense::where('is_active', true)->orderBy('id')->first();
        $primaryPharmacist = Pharmacist::where('is_active', true)->orderByDesc('is_primary')->first();
        $presets = $this->getPresets($storeProfile);

        $selectedPreset = $request->string('preset', 'medicines')->toString();
        $customUrl = trim($request->string('custom_url')->toString());

        $targetLabel = $presets[$selectedPreset]['label'] ?? 'Medicine Availability Catalog';
        $targetUrl = $presets[$selectedPreset]['url'] ?? route('medicines');

        if ($selectedPreset === 'custom' && $customUrl !== '') {
            $request->validate([
                'custom_url' => ['url', 'max:500'],
            ]);
            $targetUrl = $customUrl;
            $targetLabel = trim($request->string('custom_label')->toString()) ?: 'Custom Store Link';
        }

        $qrSvg = $this->qrCodeService->renderSvg($targetUrl);

        return view('admin.qr-code.index', compact(
            'storeProfile',
            'primaryLicense',
            'primaryPharmacist',
            'presets',
            'selectedPreset',
            'customUrl',
            'targetLabel',
            'targetUrl',
            'qrSvg',
        ));
    }

    public function download(Request $request): Response
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:500'],
            'format' => ['required', 'in:svg,png'],
            'label' => ['nullable', 'string', 'max:100'],
        ]);

        $slug = Str::slug($validated['label'] ?? 'citycare-qr') ?: 'citycare-qr';

        if ($validated['format'] === 'svg') {
            $svg = $this->qrCodeService->renderSvg($validated['url'], 10);

            return response($svg, 200, [
                'Content-Type' => 'image/svg+xml',
                'Content-Disposition' => "attachment; filename=\"{$slug}.svg\"",
            ]);
        }

        $png = $this->qrCodeService->renderPngBinary($validated['url'], 12);

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => "attachment; filename=\"{$slug}.png\"",
        ]);
    }

    private function getPresets(?StoreProfile $storeProfile): array
    {
        return [
            'home' => [
                'label' => 'Store Homepage',
                'description' => 'Direct link to CityCare Medical Store overview',
                'url' => route('home'),
            ],
            'medicines' => [
                'label' => 'Medicine Availability Catalog',
                'description' => 'Scan at counter to browse demo medicine stock & prices',
                'url' => route('medicines'),
            ],
            'drug_license' => [
                'label' => 'Drug License & Compliance Info',
                'description' => 'Display in-store for quick license inspection details',
                'url' => route('drug-license'),
            ],
            'pharmacist' => [
                'label' => 'Registered Pharmacist Profile',
                'description' => 'View pharmacist credentials and registration',
                'url' => route('pharmacist'),
            ],
            'contact' => [
                'label' => 'Contact & Store Directions',
                'description' => 'Quick phone, WhatsApp, and store hours page',
                'url' => route('contact'),
            ],
            'maps' => [
                'label' => 'Google Maps Location',
                'description' => 'Direct store location pin for navigation',
                'url' => $storeProfile?->google_maps_directions_url ?: route('contact'),
            ],
        ];
    }
}
