<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $inquiries = ContactInquiry::query()
            ->when(
                in_array($status, [
                    ContactInquiry::STATUS_NEW,
                    ContactInquiry::STATUS_REVIEWED,
                    ContactInquiry::STATUS_RESOLVED,
                ], true),
                fn ($q) => $q->where('status', $status)
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $newCount = ContactInquiry::where('status', ContactInquiry::STATUS_NEW)->count();

        return view('admin.inquiries.index', compact('inquiries', 'status', 'newCount'));
    }

    public function update(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,reviewed,resolved'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $inquiry->update($validated);

        return back()->with('success', "Inquiry from {$inquiry->name} updated.");
    }

    public function destroy(ContactInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return back()->with('success', 'Inquiry deleted.');
    }
}
