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

        $sort = $request->get('sort', 'popular');

        if ($sort === 'updated') {
            $query->orderByDesc('updated_at');
        } elseif ($sort === 'recent') {
            $query->orderByDesc('created_at');
        } else {
            $query->orderByDesc('downloads_count');
        }

        $applications = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('applications.index', compact(
            'applications',
            'categories'
        ));
    }

    public function search(Request $request)
    {
        $apps = Application::with(['category', 'reviews'])
            ->where('status', 'published')
            ->orderBy('name')
            ->get()
            ->map(function ($app) {
                return [
                    'id' => $app->id,
                    'slug' => $app->slug,
                    'name' => $app->name,
                    'category' => $app->category->name ?? 'Other',
                    'short' => $app->short_description,
                    'rating' => round($app->reviews->avg('rating') ?: 0, 1),
                    'platform' => $app->platform,
                    'tone' => $this->tone($app->category->name ?? ''),
                    'icon' => $app->cover_image ? asset('storage/'.$app->cover_image) : null,
                ];
            });

        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('applications.search', compact('apps', 'categories'));
    }

    // Saran untuk dropdown pencarian di navbar (hanya berdasarkan judul).
    public function suggest(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        if ($q === '') {
            return response()->json([]);
        }

        $apps = Application::with('category')
            ->where('status', 'published')
            ->where('name', 'like', "%{$q}%")
            ->orderByRaw('name like ? desc', ["{$q}%"]) // yang diawali kata kunci duluan
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(fn ($app) => [
                'name' => $app->name,
                'category' => $app->category->name ?? 'Other',
                'short' => $app->short_description,
                'tone' => $this->tone($app->category->name ?? ''),
                'icon' => $app->cover_image ? asset('storage/'.$app->cover_image) : null,
                'url' => route('applications.show', $app->slug),
            ]);

        return response()->json($apps);
    }

    private function tone(string $category): string
    {
        return match ($category) {
            'Developer' => 'teal',
            'Productivity' => 'violet',
            'Multimedia' => 'rose',
            'Graphics & Design' => 'amber',
            'Security' => 'green',
            default => 'blue',
        };
    }

    public function show(Application $application)
{
    abort_unless($application->status === 'published', 404);

    $application->load('category', 'reviews.user');

    $user = auth()->user();
    $owned = false;
    $myReview = null;

    if ($user && $user->role === 'user') {
        $owned = $user->ownsApplication($application);
        $myReview = $application->reviews->firstWhere('user_id', $user->id);
    }

    $related = Application::where('status', 'published')
        ->where('category_id', $application->category_id)
        ->whereKeyNot($application->id)
        ->latest()
        ->take(4)
        ->get();

    if ($related->isEmpty()) {
        $related = Application::where('status', 'published')
            ->whereKeyNot($application->id)
            ->latest()
            ->take(4)
            ->get();
    }

    return view('applications.show', compact(
        'application', 'owned', 'myReview', 'related'
    ));
}
}
