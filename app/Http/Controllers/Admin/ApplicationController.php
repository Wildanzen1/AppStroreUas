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
    public const PLATFORMS = ['Windows', 'macOS', 'Linux', 'Android', 'iOS', 'Web'];

    public function index(Request $request)
    {
        $applications = Application::with('category')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.applications.index', compact('applications'));
    }

    public function create()
    {
        return view('admin.applications.form', [
            'application' => new Application([
                'version' => '1.0.0',
                'platform' => 'Windows',
                'status' => 'draft',
                'price' => 0,
            ]),
            'categories' => Category::orderBy('name')->get(),
            'platforms' => self::PLATFORMS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data = $this->handleUploads($request, $data);

        Application::create($data);

        return redirect()->route('admin.applications.index')
            ->with('success', 'Aplikasi berhasil ditambahkan.');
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

        return redirect()->route('admin.applications.index')
            ->with('success', 'Aplikasi berhasil diperbarui.');
    }

    public function destroy(Application $application)
    {
        if ($application->purchases()->exists()) {
            return back()->with('error', 'Aplikasi sudah punya transaksi. Ubah status ke Draft saja.');
        }

        if ($application->cover_image) {
            Storage::disk('public')->delete($application->cover_image);
        }
        if ($application->file_path) {
            Storage::disk('local')->delete($application->file_path);
        }

        $application->delete();

        return back()->with('success', 'Aplikasi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'developer' => ['nullable', 'string', 'max:100'],
            'version' => ['required', 'string', 'max:20'],
            'platform' => ['required', Rule::in(self::PLATFORMS)],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'cover_image' => ['nullable', 'image', 'max:2048'],
            'app_file' => ['nullable', 'file', 'max:512000'],
        ]);

        $data['is_free'] = $request->boolean('is_free');
        $data['price'] = $data['is_free'] ? 0 : (int) ($data['price'] ?? 0);

        if (! $data['is_free'] && $data['price'] < 1) {
            back()->withInput()->withErrors(['price' => 'Harga wajib diisi untuk aplikasi premium.'])
                ->throwResponse();
        }

        return $data;
    }

    private function handleUploads(Request $request, array $data, ?Application $app = null): array
    {
        unset($data['cover_image'], $data['app_file']);

        if ($request->hasFile('cover_image')) {
            if ($app?->cover_image) {
                Storage::disk('public')->delete($app->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        if ($request->hasFile('app_file')) {
            if ($app?->file_path) {
                Storage::disk('local')->delete($app->file_path);
            }
            $data['file_path'] = $request->file('app_file')->store('apps', 'local');
        }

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