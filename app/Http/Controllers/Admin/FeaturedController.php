<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppFeatured;
use Illuminate\Http\Request;

class FeaturedController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'popular' => ['nullable', 'array'],
            'popular.*' => ['integer', 'exists:applications,id'],
            'updated' => ['nullable', 'array'],
            'updated.*' => ['integer', 'exists:applications,id'],
            'recent' => ['nullable', 'array'],
            'recent.*' => ['integer', 'exists:applications,id'],
        ]);

        AppFeatured::firstOrNew([])->fill([
            'popular' => array_values($data['popular'] ?? []),
            'updated' => array_values($data['updated'] ?? []),
            'recent' => array_values($data['recent'] ?? []),
        ])->save();

        return back()->with('success', 'Featured apps updated.');
    }
}
