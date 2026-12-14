<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public const PLATFORMS = ['Windows', 'Linux', 'Android', 'macOS'];

    public function create()
    {
        return view('admin.applications.form', [
            'application' => tap(new Application([
                'version' => '1.0.0',
                'platform' => 'Windows',
            ]), function ($app) { $app->status = 'published'; }),
            'categories' => Category::orderBy('name')->get(),
            'platforms' => self::PLATFORMS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data = $this->handleUploads($request, $data);

        $app = Application::create($data);
        $app->forceFill(['status' => 'published'])->save();

        return redirect()->route('admin.dashboard')
            ->with('success', 'App added.');
    }

    public function edit(Application $application)
    {
        return view('admin.applications.form', [
            'application' => $application,
            'categories' => Category::orderBy('name')->get(),
            'platforms' => self::PLATFORMS,
        ]);
    }

    public function update(Request $request, Application $application)
    {
        $data = $this->validated($request);

        if ($data['name'] !== $application->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $application->id);
        }

        $data = $this->handleUploads($request, $data, $application);

        $application->update($data);
        $application->forceFill(['status' => 'published'])->save();

        return redirect()->route('admin.dashboard')
            ->with('success', 'App updated.');
    }

    public function destroy(Application $application)
    {
        if ($application->cover_image) {
            Storage::disk('public')->delete($application->cover_image);
        }
        if ($application->file_path) {
            Storage::disk('local')->delete($application->file_path);
        }

        $application->delete();

        return back()->with('success', 'App deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'developer' => ['nullable', 'string', 'max:100'],
            'version' => ['required', 'string', 'max:20'],
            'platforms' => ['nullable', 'array', 'max:4'],
            'platforms.*' => [Rule::in(self::PLATFORMS)],
            'download_urls' => ['nullable', 'array', 'max:4'],
            'download_urls.*' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'whats_new' => ['nullable', 'string'],
            'features' => ['nullable', 'string'],
            'homepage' => ['nullable', 'url', 'max:255'],
            'source' => ['nullable', 'url', 'max:255'],
            'cover_image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml,image/gif,image/bmp', 'max:2048'],
            'screenshots' => ['nullable', 'array', 'max:5'],
            'screenshots.*' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml,image/gif,image/bmp', 'max:2048'],
        ]);

        $data['features'] = !empty($data['features'])
            ? array_values(array_filter(array_map('trim', explode(',', $data['features']))))
            : [];

        return $data;
    }

    private function handleUploads(Request $request, array $data, ?Application $app = null): array
    {
        unset($data['cover_image'], $data['app_file'], $data['platforms'], $data['download_urls'], $data['screenshots']);

        if ($request->hasFile('cover_image')) {
            if ($app?->cover_image) {
                Storage::disk('public')->delete($app->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        if ($request->hasFile('screenshots')) {
            if ($app && is_array($app->screenshots)) {
                foreach ($app->screenshots as $old) {
                    Storage::disk('public')->delete($old);
                }
            }
            $paths = [];
            foreach ($request->file('screenshots') as $file) {
                if ($file) $paths[] = $file->store('screenshots', 'public');
            }
            $data['screenshots'] = $paths;
        }

        $downloads = [];
        $platforms = $request->input('platforms', []);
        $urls = $request->input('download_urls', []);
        foreach ($platforms as $i => $platform) {
            $url = trim($urls[$i] ?? '');
            if ($platform && $url) {
                $downloads[] = ['platform' => $platform, 'url' => $url];
            }
        }
        $data['downloads'] = $downloads;
        $data['platform'] = $downloads[0]['platform'] ?? 'Windows';
        $data['status'] = 'published';

        return $data;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (Application::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}