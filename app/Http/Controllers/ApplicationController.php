<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with('category')
            ->where('status', 'published');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' .
                $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filter === 'free') {
            $query->where('is_free', true);
        }

        if ($request->filter === 'premium') {
            $query->where('is_free', false);
        }

        $applications = $query->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('applications.index', compact(
            'applications',
            'categories'
        ));
    }

    public function show(Application $application)
{
    abort_unless($application->status === 'published', 404);

    $application->load('category', 'reviews.user');

    $user = auth()->user();
    $owned = false;
    $pending = null;
    $myReview = null;

    if ($user && $user->role === 'user') {
        $owned = $user->ownsApplication($application);

        if (! $application->is_free) {
            $pending = $user->purchases()
                ->where('application_id', $application->id)
                ->where('status', 'pending')
                ->latest()
                ->first();
        }

        $myReview = $application->reviews->firstWhere('user_id', $user->id);
    }

    return view('applications.show', compact(
        'application', 'owned', 'pending', 'myReview'
    ));
}
}
