<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplianceCheck;
use App\Models\DrugLicense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplianceController extends Controller
{
    public function index(): View
    {
        $checks = ComplianceCheck::with('updatedByUser')
            ->orderByRaw("CASE status WHEN 'attention_needed' THEN 1 WHEN 'pending' THEN 2 ELSE 3 END")
            ->orderBy('next_review_date')
            ->get();

        $licenses = DrugLicense::where('is_active', true)->orderBy('valid_until')->get();
        $expiringLicenses = $licenses->filter(function (DrugLicense $license) {
            return $license->valid_until && $license->valid_until->lte(now()->addDays(90));
        });

        $compliantCount = $checks->where('status', ComplianceCheck::STATUS_COMPLIANT)->count();
        $attentionCount = $checks->where('status', ComplianceCheck::STATUS_ATTENTION)->count();
        $pendingCount = $checks->where('status', ComplianceCheck::STATUS_PENDING)->count();

        return view('admin.compliance.index', compact(
            'checks',
            'licenses',
            'expiringLicenses',
            'compliantCount',
            'attentionCount',
            'pendingCount',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'status' => ['required', 'in:compliant,attention_needed,pending'],
            'last_checked_at' => ['nullable', 'date'],
            'next_review_date' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['updated_by'] = $request->user()->id;
        ComplianceCheck::create($validated);

        return redirect()->route('admin.compliance.index')
            ->with('success', 'Compliance checklist item added.');
    }

    public function update(Request $request, ComplianceCheck $compliance): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:compliant,attention_needed,pending'],
            'last_checked_at' => ['nullable', 'date'],
            'next_review_date' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['updated_by'] = $request->user()->id;
        if (empty($validated['last_checked_at'])) {
            $validated['last_checked_at'] = now()->toDateString();
        }

        $compliance->update($validated);

        return redirect()->route('admin.compliance.index')
            ->with('success', "Checklist item \"{$compliance->title}\" updated.");
    }

    public function destroy(ComplianceCheck $compliance): RedirectResponse
    {
        $compliance->delete();

        return redirect()->route('admin.compliance.index')
            ->with('success', 'Compliance checklist item removed.');
    }
}
