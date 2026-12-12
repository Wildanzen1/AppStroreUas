<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DownloadController extends Controller
{
    public function __invoke(Request $request, Application $application)
    {
        abort_unless($application->status === 'published', 404);
        abort_unless(
            $request->user()->ownsApplication($application),
            403,
            'You do not have access to this app.'
        );

        if (! $application->file_path || ! Storage::disk('local')->exists($application->file_path)) {
            return back()->with('error', 'The app file is not available yet.');
        }

        Download::firstOrCreate([
            'user_id' => $request->user()->id,
            'application_id' => $application->id,
        ]);

        $application->increment('downloads_count');

        $ext = pathinfo($application->file_path, PATHINFO_EXTENSION);
        $filename = Str::slug($application->name) . '-v' . $application->version . ($ext ? ".{$ext}" : '');

        return Storage::disk('local')->download($application->file_path, $filename);
    }
}