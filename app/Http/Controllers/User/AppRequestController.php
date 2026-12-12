<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AppRequestController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $request->user()->appRequests()->create([
            'name' => $data['name'],
            'details' => $data['details'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Request submitted.');
    }
}
