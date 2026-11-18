<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Application;
use App\Models\Category;
use App\Models\Purchase;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();

        $totalApplications = Application::count();

        $publishedApplications = Application::where(
            'status',
            'published'
        )->count();

        $totalCategories = Category::count();

        $totalTransactions = Purchase::count();

        $pendingTransactions = Purchase::where(
            'status',
            'pending'
        )->count();

        $totalRevenue = Purchase::where(
            'status',
            'paid'
        )->sum('gross_amount');

        $recentPurchases = Purchase::with([
            'user',
            'application'
        ])
        ->latest()
        ->take(8)
        ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalApplications',
            'publishedApplications',
            'totalCategories',
            'totalTransactions',
            'pendingTransactions',
            'totalRevenue',
            'recentPurchases'
        ));
    }
}
