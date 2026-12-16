<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function __invoke(Request $request, Application $application)
    {
        abort_unless($application->status === 'published', 404);

        $requestedPlatform = trim((string) $request->query('platform', ''));
        $externalUrl = $this->resolveExternalDownloadUrl($application, $requestedPlatform);

        if ($externalUrl !== null) {
            $this->recordDownload($request, $application);

            return redirect()->away($externalUrl);
        }

        return back()->with('error', 'The app download link is not available yet.');
    }

    private function resolveExternalDownloadUrl(Application $application, string $platform): ?string
    {
        $entries = is_array($application->downloads) ? $application->downloads : [];
        if (empty($entries)) {
            return null;
        }

        $selected = null;
        if ($platform !== '') {
            foreach ($entries as $entry) {
                if (strcasecmp((string) ($entry['platform'] ?? ''), $platform) === 0) {
                    $selected = $entry;
                    break;
                }
            }
        }

        $selected ??= $entries[0] ?? null;
        $url = trim((string) ($selected['url'] ?? ''));

        if ($url !== '' && preg_match('#^https?://#i', $url)) {
            return $url;
        }

        return null;
    }

    private function recordDownload(Request $request, Application $application): void
    {
        if ($request->user()) {
            Download::firstOrCreate([
                'user_id' => $request->user()->id,
                'application_id' => $application->id,
            ]);
        }

        $application->increment('downloads_count');
    }
}
