<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppRequestController extends Controller
{
    public function update(Request $request, AppRequest $appRequest)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
        ]);

        $target = $data['status'];
        $current = $appRequest->status;

        $allowed = $current === 'pending'
            ? ['approved', 'rejected']
            : ['pending'];

        if (!in_array($target, $allowed, true)) {
            return back()->with('error', 'Invalid status transition.');
        }

        $appRequest->update(['status' => $target]);

        return back()->with('success', 'Request updated.');
    }
}
