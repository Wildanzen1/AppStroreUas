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

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        Review::updateOrCreate(
            ['user_id' => $user->id, 'application_id' => $application->id],
            $data
        );

        return redirect()->to(route('applications.show', $application->slug) . '#reviews')
            ->with('success', 'Your review has been saved.');
    }

    public function destroy(Request $request, Application $application, Review $review)
    {
        abort_unless($review->application_id === $application->id, 404);

        $user = $request->user();
        abort_unless($review->user_id === $user->id || $user->isAdmin(), 403);

        $review->delete();

        if ($request->input('from') === 'dashboard') {
            return redirect()->route('user.dashboard')
                ->with('success', 'Review has been deleted.');
        }

        return redirect()->to(route('applications.show', $application->slug) . '#reviews')
            ->with('success', 'Review has been deleted.');
    }
}
