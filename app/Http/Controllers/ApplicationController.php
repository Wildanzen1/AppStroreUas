<?php

namespace App\Http\Controllers;

use App\Models\AppFeatured;
use App\Models\Application;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ApplicationController extends Controller
{
    public function index()
    {
        $all = Application::with('category')
            ->where('status', 'published')
            ->get();

        $featured = AppFeatured::first();

        if ($featured) {
            $pick = function ($ids) use ($all) {
                return collect($ids ?: [])
                    ->map(function ($id) use ($all) { return $all->firstWhere('id', $id); })
                    ->filter()
                    ->values();
            };
            $popular = $pick($featured->popular);
            $updated = $pick($featured->updated);
            $recent = $pick($featured->recent);
        } else {
            $popular = $all->sortByDesc('downloads_count')->take(4)->values();
            $updated = $all->sortByDesc('updated_at')->take(4)->values();
            $recent = $all->sortByDesc('created_at')->take(4)->values();
        }

        return view('applications.index', compact('all', 'popular', 'updated', 'recent'));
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
        $platforms = ['Windows', 'Linux', 'Android', 'macOS'];

        return view('applications.search', compact('apps', 'categories', 'platforms'));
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
    $myReview = null;

    if ($user && $user->role === 'user') {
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

    $stars = null;
    if ($application->source && preg_match('~github\.com/([^/]+)/([^/?#]+)~', $application->source, $m)) {
        $stars = Cache::remember('github_stars_' . $application->id, now()->addHour(), function () use ($m) {
            try {
                $response = Http::withHeaders(['User-Agent' => 'OpenStore'])
                    ->timeout(5)
                    ->get('https://api.github.com/repos/' . $m[1] . '/' . rtrim($m[2], '.git'));

                return $response->successful() ? $response->json('stargazers_count') : null;
            } catch (\Throwable $e) {
                return null;
            }
        });
    }

    return view('applications.show', compact(
        'application', 'myReview', 'related', 'stars'
    ));
}
}
