<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalPurchases = $user->purchases()
            ->where('status', 'paid')
            ->count();

        $pendingPurchases = $user->purchases()
            ->where('status', 'pending')
            ->count();

        $recentPurchases = $user->purchases()
            ->with('application')
            ->latest()
            ->take(5)
            ->get();

        // Aplikasi yang dimiliki: semua yang gratis + yang sudah dibayar
        $ownedQuery = Application::where('status', 'published')
            ->where(function ($query) use ($user) {
                $query->where('is_free', true)
                    ->orWhereHas('purchases', function ($purchase) use ($user) {
                        $purchase->where('user_id', $user->id)
                            ->where('status', 'paid');
                    });
            });

        $totalOwnedApplications = (clone $ownedQuery)->count();

        $ownedApplications = (clone $ownedQuery)
            ->with('category')
            ->latest()
            ->take(6)
            ->get();

        return view('user.dashboard', compact(
            'totalOwnedApplications',
            'totalPurchases',
            'pendingPurchases',
            'recentPurchases',
            'ownedApplications'
        ));
    }
}