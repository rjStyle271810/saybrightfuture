<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Service;
use App\Models\User;
use App\Models\Faq;
use App\Models\AcfFieldGroup;

class DashboardController extends Controller
{
    public function index()
    {
        $metrics = [
            'inquiries_count' => Inquiry::count(),
            'new_inquiries' => Inquiry::where('status', 'new')->count(),
            'pages_count' => Page::count(),
            'services_count' => Service::count(),
            'faqs_count' => Faq::count(),
            'users_count' => User::count(),
            'acf_groups_count' => AcfFieldGroup::where('is_active', true)->count(),
        ];

        $recentInquiries = Inquiry::latest()->take(6)->get();
        $now = now();
        $weeks = collect(range(7, 0))->map(fn ($offset) => $now->copy()->startOfWeek()->subWeeks($offset));
        $dailyInquiries = Inquiry::query()
            ->whereBetween('created_at', [$weeks->first(), $now])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'day');

        $inquiryActivity = $weeks->map(fn ($week) => [
            'label' => $week->format('M j'),
            'total' => collect(range(0, 6))->sum(
                fn ($day) => $dailyInquiries->get($week->copy()->addDays($day)->toDateString(), 0)
            ),
        ]);
        $acfGroups = AcfFieldGroup::withCount('fields')->orderBy('sort_order', 'asc')->take(5)->get();

        return view('admin.dashboard', compact('metrics', 'recentInquiries', 'inquiryActivity', 'acfGroups'));
    }
}
