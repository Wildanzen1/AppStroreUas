<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Application $application)
    {
        abort_unless($application->status === 'published', 404);

        $user = $request->user();

        abort_unless(
            $user->ownsApplication($application),
            403,
            'You must have access to this app to post a review.'
        );

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        Review::updateOrCreate(
            ['user_id' => $user->id, 'application_id' => $application->id],
            $data
        );

        return redirect()->route('applications.show', $application->slug)
            ->with('success', 'Your review has been saved.');
    }
}