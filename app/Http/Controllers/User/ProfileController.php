<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'username' => ['required', 'string', 'min:2', 'max:40'],
        ]);

        $user->update(['name' => $data['username']]);

        return back()->with('success', 'Profile updated.');
    }
}
