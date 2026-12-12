<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppRequest;
use App\Models\Application;
use App\Models\Category;
use App\Models\Download;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::where('role', 'user')->count(),
            'totalApplications' => Application::count(),
            'publishedApplications' => Application::where('status', 'published')->count(),
            'totalCategories' => Category::count(),
            'totalDownloads' => Download::count(),
            'appRequests' => AppRequest::with('user')->latest()->get(),
        ]);
    }
}
