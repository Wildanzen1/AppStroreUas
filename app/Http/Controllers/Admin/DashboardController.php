<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppFeatured;
use App\Models\AppRequest;
use App\Models\Application;
use App\Models\Category;
use App\Models\Download;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $applications = Application::with('category')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->get();

        return view('admin.dashboard', [
            'applications' => $applications,
            'totalUsers' => User::where('role', 'user')->count(),
            'totalApplications' => Application::count(),
            'publishedApplications' => Application::where('status', 'published')->count(),
            'draftApplications' => Application::where('status', 'draft')->count(),
            'totalCategories' => Category::count(),
            'totalDownloads' => Download::count(),
            'appRequests' => AppRequest::with('user')->latest()->get(),
            'featured' => AppFeatured::first(),
            'allApps' => Application::with('category')->latest()->get(),
        ]);
    }
}
