<?php

namespace App\Http\Controllers;

use App\Models\ContactEnquiry;
use App\Models\PortfolioProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminEnquiryController extends Controller
{
    public function index(): View
    {
        $statusCounts = ContactEnquiry::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return view('admin.enquiries.index', [
            'enquiries' => ContactEnquiry::query()->latest()->paginate(20),
            'statusCounts' => [
                'new' => (int) ($statusCounts['new'] ?? 0),
                'in_progress' => (int) ($statusCounts['in_progress'] ?? 0),
                'follow_up' => (int) ($statusCounts['follow_up'] ?? 0),
                'closed' => (int) ($statusCounts['closed'] ?? 0),
            ],
            'dashboardCounts' => [
                'enquiries' => ContactEnquiry::query()->count(),
                'projects' => PortfolioProject::query()->count(),
                'published_projects' => PortfolioProject::query()->where('is_published', true)->count(),
            ],
            'administrators' => \App\Models\User::query()->where('is_admin', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, ContactEnquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,in_progress,follow_up,closed'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'follow_up_at' => ['nullable', 'date'],
            'internal_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $enquiry->update($validated);

        return back()->with('success', 'Enquiry workflow updated.');
    }
}
