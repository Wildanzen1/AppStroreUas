<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $downloads = $user->downloads()
            ->with('application.category')
            ->latest()
            ->get();

        $appRequests = $user->appRequests()->latest()->get();

        return view('user.dashboard', compact('downloads', 'appRequests'));
    }
}
