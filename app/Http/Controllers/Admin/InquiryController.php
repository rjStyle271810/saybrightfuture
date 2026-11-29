<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $selectedForm = $request->query('form');
        $showFormsList = !$request->hasAny(['form', 'status', 'search', 'page', 'per_page']);

        $allInquiries = Inquiry::withoutTrashed()->get(['id', 'form_name', 'service', 'status', 'created_at']);
        $grouped = $allInquiries->groupBy(fn ($item) => filled($item->form_name) ? trim($item->form_name) : 'Contact Form');

        $defaultForms = collect(['Contact Form', 'Get In Touch Form', 'Service Inquiry Form']);
        $allFormNames = $defaultForms->merge($grouped->keys())->unique()->values();

        $forms = $allFormNames
            ->map(function ($formName) use ($grouped) {
                $items = $grouped->get($formName, collect());
                return [
                    'name' => $formName,
                    'total' => $items->count(),
                    'new_count' => $items->where('status', 'new')->count(),
                    'latest_at' => $items->max('created_at'),
                ];
            })
            ->sortByDesc('latest_at')
            ->values();

        $baseQuery = Inquiry::query();
        if (filled($selectedForm) && $selectedForm !== 'all') {
            if ($selectedForm === 'Contact Form') {
                $baseQuery->where(function ($q) {
                    $q->where('form_name', 'Contact Form')
                      ->orWhereNull('form_name')
                      ->orWhere('form_name', '');
                });
            } else {
                $baseQuery->where('form_name', $selectedForm);
            }
        }

        $counts = [
            'all' => (clone $baseQuery)->withoutTrashed()->count(),
            'new' => (clone $baseQuery)->withoutTrashed()->where('status', 'new')->count(),
            'in_progress' => (clone $baseQuery)->withoutTrashed()->where('status', 'in_progress')->count(),
            'contacted' => (clone $baseQuery)->withoutTrashed()->where('status', 'contacted')->count(),
            'closed' => (clone $baseQuery)->withoutTrashed()->where('status', 'closed')->count(),
            'trash' => (clone $baseQuery)->onlyTrashed()->count(),
        ];

        $query = clone $baseQuery;

        if ($status === 'trash') {
            $query->onlyTrashed()->latest();
        } elseif ($status !== 'all' && in_array($status, ['new', 'in_progress', 'contacted', 'closed'])) {
            $query->withoutTrashed()->where('status', $status)->latest();
        } else {
            $query->withoutTrashed()->latest();
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->filled('per_page')) {
            session(['admin_per_page.inquiries' => max(5, min(100, (int) $request->query('per_page')))]);
        }
        $perPage = (int) session('admin_per_page.inquiries', 15);
        $inquiries = $query->paginate($perPage)->withQueryString();

        return view('admin.inquiries.index', compact('inquiries', 'counts', 'status', 'forms', 'selectedForm', 'showFormsList', 'perPage'));
    }

    public function show(Inquiry $inquiry)
    {
        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function updateStatus(Request $request, Inquiry $inquiry)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,contacted,closed',
            'admin_notes' => 'nullable|string',
        ]);

        $inquiry->update($validated);
        return back()->with('success', 'Inquiry status updated successfully.');
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete(); // Soft delete
        return redirect()->route('admin.inquiries.index')->with('success', 'Inquiry moved to Trash.');
    }

    public function restore($id)
    {
        $inquiry = Inquiry::onlyTrashed()->findOrFail($id);
        $inquiry->restore();
        return redirect()->route('admin.inquiries.index', ['status' => 'trash'])->with('success', 'Inquiry restored successfully.');
    }

    public function forceDelete($id)
    {
        $inquiry = Inquiry::onlyTrashed()->findOrFail($id);
        $inquiry->forceDelete(); // Permanently remove from database
        return redirect()->route('admin.inquiries.index', ['status' => 'trash'])->with('success', 'Inquiry permanently removed from database.');
    }

    public function emptyTrash()
    {
        $trashed = Inquiry::onlyTrashed()->get();
        foreach ($trashed as $inquiry) {
            $inquiry->forceDelete();
        }
        return redirect()->route('admin.inquiries.index')->with('success', 'Inquiries trash emptied successfully.');
    }

    public function exportCsv(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="sayo-bright-future-inquiries-' . date('Y-m-d') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Date', 'Name', 'Email', 'Phone', 'Service', 'Status', 'Message']);

            Inquiry::latest()->chunk(100, function ($inquiries) use ($handle) {
                foreach ($inquiries as $i) {
                    fputcsv($handle, [
                        $i->id,
                        $i->created_at->format('Y-m-d H:i:s'),
                        $i->name,
                        $i->email,
                        $i->phone,
                        $i->service,
                        $i->status,
                        $i->message,
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
