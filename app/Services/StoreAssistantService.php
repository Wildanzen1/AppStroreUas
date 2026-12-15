<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class StoreAssistantService
{
    /**
     * Peta sinonim lintas bahasa (Indonesia & Inggris) agar pencarian lokal
     * memahami maksud pengguna meskipun kata kunci tidak persis sama dengan database.
     *
     * @var array<string, array<int, string>>
     */
    private const SYNONYM_MAP = [
        // Developer & coding
        'coding' => ['developer', 'code', 'terminal', 'build', 'linter', 'toolchain'],
        'ngoding' => ['developer', 'code', 'terminal', 'build', 'linter', 'toolchain'],
        'kode' => ['developer', 'code', 'terminal', 'linter'],
        'pemrograman' => ['developer', 'code', 'terminal', 'toolchain'],
        'programmer' => ['developer', 'code', 'terminal', 'toolchain'],
        'dev' => ['developer', 'code', 'terminal', 'toolchain'],
        'cli' => ['terminal', 'developer', 'shell'],
        'shell' => ['terminal', 'developer'],
        'jaringan' => ['network', 'packet', 'analyzer', 'developer'],
        'internet' => ['network', 'packet', 'cloud', 'sync'],
        'wifi' => ['network', 'packet'],

        // Graphics & design
        'desain' => ['design', 'graphics', 'vector', 'illustration', 'ui', 'color', 'palette'],
        'grafis' => ['graphics', 'design', 'vector', 'illustration'],
        'gambar' => ['graphics', 'vector', 'illustration', 'design'],
        'foto' => ['graphics', 'design', 'illustration', 'vector'],
        'vektor' => ['vector', 'graphics', 'illustration', 'design'],
        'warna' => ['color', 'palette', 'contrast', 'design'],
        'palet' => ['palette', 'color', 'design'],
        'ilustrasi' => ['illustration', 'vector', 'graphics', 'design'],
        'ui' => ['ui', 'design', 'graphics', 'color'],

        // Multimedia
        'musik' => ['audio', 'music', 'player', 'multimedia', 'sound'],
        'lagu' => ['audio', 'player', 'multimedia', 'sound'],
        'suara' => ['audio', 'sound', 'multimedia', 'editor'],
        'audio' => ['audio', 'sound', 'multimedia', 'player'],
        'video' => ['video', 'player', 'multimedia', 'media'],
        'film' => ['video', 'player', 'multimedia'],
        'nonton' => ['video', 'player', 'multimedia'],
        'pemutar' => ['player', 'video', 'audio', 'multimedia'],
        'media' => ['multimedia', 'video', 'audio', 'player'],
        'rekam' => ['audio', 'sound', 'multimedia'],

        // Security
        'keamanan' => ['security', 'password', 'encrypted', 'vault'],
        'aman' => ['security', 'encrypted', 'password'],
        'sandi' => ['password', 'security', 'vault', 'encrypted'],
        'password' => ['password', 'security', 'vault', 'encrypted'],
        'enkripsi' => ['encrypted', 'encryption', 'security'],
        'privasi' => ['security', 'encrypted', 'password'],

        // Productivity
        'produktivitas' => ['productivity', 'notes', 'sync', 'kanban', 'markdown'],
        'produktif' => ['productivity', 'notes', 'sync', 'kanban'],
        'catatan' => ['notes', 'markdown', 'kanban', 'productivity'],
        'catat' => ['notes', 'markdown', 'productivity'],
        'tulis' => ['notes', 'markdown', 'productivity'],
        'tugas' => ['kanban', 'notes', 'productivity'],
        'kerja' => ['productivity', 'notes', 'sync', 'kanban'],
        'sinkron' => ['sync', 'cloud', 'folder', 'backup', 'productivity'],
        'sinkronisasi' => ['sync', 'cloud', 'folder', 'backup'],
        'backup' => ['sync', 'cloud', 'folder', 'version'],
        'cadangan' => ['sync', 'cloud', 'folder', 'backup'],
        'dokumen' => ['notes', 'markdown', 'folder', 'sync'],
        'file' => ['folder', 'sync', 'cloud'],
        'edit' => ['editor', 'design', 'audio', 'vector', 'graphics'],
        'editing' => ['editor', 'design', 'audio', 'vector', 'graphics'],
    ];

    /**
     * Kata umum yang diabaikan saat menghitung skor pencarian.
     *
     * @var array<int, string>
     */
    private const STOP_WORDS = [
        'yang', 'dan', 'di', 'ke', 'dari', 'untuk', 'buat', 'dengan', 'atau', 'ini', 'itu',
        'ada', 'apa', 'apakah', 'bisa', 'tolong', 'cari', 'carikan', 'rekomendasi',
        'rekomendasikan', 'saran', 'sarankan', 'aplikasi', 'app', 'apps', 'dong', 'sih',
        'ya', 'yah', 'nih', 'kak', 'min', 'bot', 'ai', 'saya', 'aku', 'mau', 'ingin',
        'butuh', 'punya', 'bagus', 'cocok', 'paling', 'the', 'and', 'for', 'with', 'that',
        'this', 'from', 'are', 'you', 'can', 'please', 'find', 'recommend', 'recommendation',
        'suggest', 'show', 'give', 'need', 'want', 'looking', 'good', 'best', 'about', 'what',
        'which', 'any', 'have', 'some', 'application', 'applications', 'software', 'tool', 'tools',
    ];

    /**
     * Proses pesan pengguna dan kembalikan jawaban terstruktur berbasis database.
     *
     * @return array{
     *     reply: string,
     *     apps: array<int, array<string, mixed>>,
     *     links: array<int, array{label: string, url: string}>,
     *     suggestions: array<int, string>
     * }
     */
    public function respond(string $message, ?string $currentAppSlug = null, ?User $user = null): array
    {
        $cleanMessage = trim($message);
        $lower = Str::lower($cleanMessage);
        $lang = $this->detectLanguage($lower);

        $apps = Application::with(['category', 'reviews'])
            ->where('status', 'published')
            ->get()
            ->each(function (Application $app): void {
                $avg = $app->reviews->avg('rating');
                $app->setAttribute('computed_rating', $avg ? round((float) $avg, 1) : 0.0);
                $app->setAttribute('computed_reviews_count', $app->reviews->count());
            });

        $categories = Category::where('is_active', true)
            ->withCount(['applications' => fn ($q) => $q->where('status', 'published')])
            ->orderBy('name')
            ->get();

        // 1. Cek konteks halaman detail aplikasi saat ini
        if ($currentAppSlug) {
            $currentApp = $apps->firstWhere('slug', $currentAppSlug);
            if ($currentApp && $this->isAskingAboutCurrentApp($lower)) {
                return $this->replyAboutCurrentApp($currentApp, $apps, $lower, $lang, $user);
            }
        }

        // 2. Cek apakah pengguna menyebut satu atau lebih nama aplikasi secara spesifik
        $mentionedApps = $this->findMentionedApps($lower, $apps);
        if ($mentionedApps->count() >= 2 && $this->isComparisonQuery($lower)) {
            return $this->replyComparison($mentionedApps->take(2)->values(), $lang);
        }
        if ($mentionedApps->count() === 1 && ! $this->isHowToFaqOnly($lower)) {
            return $this->replyAboutSpecificApp($mentionedApps->first(), $apps, $lang);
        }

        // 3. Sapaan / perkenalan / menu bantuan
        if ($this->isGreetingOrHelp($lower)) {
            return $this->replyGreeting($apps, $categories, $lang);
        }

        // 4. Pertanyaan FAQ / cara pakai Open Store
        if ($this->isRequestAppIntent($lower)) {
            return $this->replyRequestAppGuide($lang, $user);
        }
        if ($this->isReviewGuideIntent($lower)) {
            return $this->replyReviewGuide($lang, $user);
        }
        if ($this->isDownloadGuideIntent($lower)) {
            return $this->replyDownloadGuide($lang, $user);
        }
        if ($this->isAccountGuideIntent($lower)) {
            return $this->replyAccountGuide($lang, $user);
        }

        // 5. Statistik / daftar seluruh kategori / katalog
        if ($this->isStatsIntent($lower)) {
            return $this->replyCatalogStats($apps, $categories, $lang);
        }
        if ($this->isCategoryListIntent($lower)) {
            return $this->replyCategoryList($categories, $lang);
        }

        // 6. Filter kategori spesifik (berdasarkan nama/slug kategori atau sinonim langsung)
        $matchedCategory = $this->matchCategory($lower, $categories);
        if ($matchedCategory && ! $this->hasRankingIntent($lower)) {
            return $this->replyByCategory($matchedCategory, $apps, $lang);
        }

        // 7. Ranking: rating tertinggi, terpopuler, terbaru, atau terupdate
        if ($this->isTopRatedIntent($lower)) {
            return $this->replyTopRated($apps, $matchedCategory, $lang);
        }
        if ($this->isPopularIntent($lower)) {
            return $this->replyPopular($apps, $matchedCategory, $lang);
        }
        if ($this->isNewestIntent($lower)) {
            return $this->replyNewest($apps, $matchedCategory, $lang);
        }
        if ($this->isUpdatedIntent($lower)) {
            return $this->replyUpdated($apps, $matchedCategory, $lang);
        }

        // 8. Filter berdasarkan platform (Windows, Linux, macOS, Android, dll.)
        $platformMatch = $this->matchPlatform($lower, $apps);
        if ($platformMatch !== null) {
            return $this->replyByPlatform($platformMatch, $apps, $lang);
        }

        // 9. Mesin pencarian & rekomendasi pintar (scoring multi-kolom + sinonim)
        $scored = $this->scoreApplications($lower, $apps);
        if ($scored->isNotEmpty()) {
            return $this->replySearchResults($cleanMessage, $scored->take(4)->values(), $lang);
        }

        // 10. Fallback ramah dengan rekomendasi populer + opsi Request App
        return $this->replyFallback($cleanMessage, $apps, $lang, $user);
    }

    private function detectLanguage(string $lower): string
    {
        $idHints = [
            'apa', 'apakah', 'bagaimana', 'gimana', 'cari', 'carikan', 'rekomendasi',
            'terpopuler', 'populer', 'terbaru', 'kategori', 'aplikasi', 'unduh', 'cara',
            'ulasan', 'minta', 'halo', 'hai', 'selamat', 'tolong', 'bantu', 'bantuan',
            'untuk', 'buat', 'bisa', 'ada', 'dengan', 'tidak', 'gratis', 'keamanan',
            'desain', 'catatan', 'musik', 'sandi', 'bandingkan', 'berapa', 'daftar',
            'fitur', 'versi', 'masuk', 'akun', 'usul', 'usulkan', 'saya', 'aku',
        ];

        $enHints = [
            'what', 'how', 'find', 'recommend', 'popular', 'newest', 'recent', 'latest',
            'category', 'categories', 'apps', 'download', 'review', 'reviews', 'request',
            'hello', 'hi', 'hey', 'help', 'best', 'top', 'show', 'list', 'looking',
            'need', 'compare', 'this', 'feature', 'features', 'version', 'free', 'sign',
        ];

        $tokens = $this->tokenize($lower);
        $idScore = count(array_intersect($tokens, $idHints));
        $enScore = count(array_intersect($tokens, $enHints));

        return $enScore > $idScore ? 'en' : 'id';
    }

    /**
     * @return array<int, string>
     */
    private function tokenize(string $text): array
    {
        $parts = preg_split('/[^a-z0-9]+/u', Str::lower($text), -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_unique($parts ?: []));
    }

    private function isAskingAboutCurrentApp(string $lower): bool
    {
        return (bool) preg_match(
            '/\b(aplikasi ini|app ini|this app|ini bagus|fiturnya|ratingnya|ulasannya|versinya|developernya|platformnya|aman gak|aman tidak|worth it|detailnya|kelebihan|deskripsi)\b/u',
            $lower
        );
    }

    private function isComparisonQuery(string $lower): bool
    {
        return (bool) preg_match('/\b(vs|versus|banding|bandingkan|beda|perbedaan|compare|comparison|or|atau)\b/u', $lower);
    }

    private function isHowToFaqOnly(string $lower): bool
    {
        return (bool) preg_match('/\b(cara daftar|cara login|how to sign|how to register|cara request|how to request)\b/u', $lower);
    }

    private function isGreetingOrHelp(string $lower): bool
    {
        $trimmed = trim(preg_replace('/[!?.]+$/', '', $lower));
        if (in_array($trimmed, ['hi', 'hai', 'halo', 'hello', 'hey', 'p', 'ping', 'help', 'bantuan', 'menu', 'mulai', 'start'], true)) {
            return true;
        }

        return (bool) preg_match(
            '/^(halo|hai|hello|hi|hey|selamat pagi|selamat siang|selamat sore|selamat malam|assalamualaikum)\b|\b(kamu bisa apa|bisa bantu apa|what can you do|fitur asisten|bantuan)\b/u',
            $lower
        );
    }

    private function isRequestAppIntent(string $lower): bool
    {
        return (bool) preg_match(
            '/\b(request|minta aplikasi|usul|usulkan|ajukan|tambah aplikasi|app tidak ada|aplikasi belum ada|suggest an app)\b/u',
            $lower
        );
    }

    private function isReviewGuideIntent(string $lower): bool
    {
        return (bool) preg_match(
            '/\b(cara review|cara ulas|tulis review|beri rating|kasih bintang|kasih rating|how to review|leave a review|post a review)\b/u',
            $lower
        );
    }

    private function isDownloadGuideIntent(string $lower): bool
    {
        return (bool) preg_match(
            '/\b(cara download|cara unduh|cara install|cara instal|how to download|how to install|apakah gratis|is it free|gratis)\b/u',
            $lower
        );
    }

    private function isAccountGuideIntent(string $lower): bool
    {
        return (bool) preg_match(
            '/\b(cara login|cara masuk|cara daftar|cara register|buat akun|sign in|sign up|create account|dashboard saya|my dashboard)\b/u',
            $lower
        );
    }

    private function isStatsIntent(string $lower): bool
    {
        return (bool) preg_match(
            '/\b(berapa aplikasi|berapa banyak aplikasi|total aplikasi|jumlah aplikasi|statistik|how many apps|total apps)\b/u',
            $lower
        );
    }

    private function isCategoryListIntent(string $lower): bool
    {
        return (bool) preg_match(
            '/\b(daftar kategori|list kategori|semua kategori|kategori apa|ada kategori|categories|list categories|all categories|semua aplikasi|all apps)\b/u',
            $lower
        );
    }

    private function hasRankingIntent(string $lower): bool
    {
        return $this->isTopRatedIntent($lower)
            || $this->isPopularIntent($lower)
            || $this->isNewestIntent($lower)
            || $this->isUpdatedIntent($lower);
    }

    private function isTopRatedIntent(string $lower): bool
    {
        return (bool) preg_match(
            '/\b(rating tertinggi|top rated|best rated|highest rated|bintang tertinggi|ulasan terbaik|paling bagus)\b/u',
            $lower
        );
    }

    private function isPopularIntent(string $lower): bool
    {
        return (bool) preg_match(
            '/\b(populer|terpopuler|popular|trending|terbanyak|paling banyak|favorit|favorite|top apps|top app|paling laris)\b/u',
            $lower
        );
    }

    private function isNewestIntent(string $lower): bool
    {
        return (bool) preg_match(
            '/\b(terbaru|paling baru|baru dirilis|newest|recent|recently added|latest)\b/u',
            $lower
        );
    }

    private function isUpdatedIntent(string $lower): bool
    {
        return (bool) preg_match(
            '/\b(terupdate|baru diupdate|diperbarui|updated|recently updated)\b/u',
            $lower
        );
    }

    private function findMentionedApps(string $lower, Collection $apps): Collection
    {
        return $apps->filter(function (Application $app) use ($lower): bool {
            $name = Str::lower($app->name);
            $slug = Str::lower($app->slug);

            if (mb_strlen($name) >= 3 && Str::contains($lower, $name)) {
                return true;
            }

            if (mb_strlen($slug) >= 3 && Str::contains($lower, $slug)) {
                return true;
            }

            return false;
        })->values();
    }

    private function matchCategory(string $lower, Collection $categories): ?Category
    {
        foreach ($categories as $category) {
            $catName = Str::lower($category->name);
            $catSlug = Str::lower($category->slug);

            if (Str::contains($lower, $catName) || Str::contains($lower, $catSlug)) {
                return $category;
            }
        }

        $categoryAliases = [
            'developer' => ['developer', 'coding', 'ngoding', 'pemrograman', 'programmer'],
            'productivity' => ['productivity', 'produktivitas', 'produktif'],
            'multimedia' => ['multimedia', 'musik', 'video', 'audio'],
            'graphics-design' => ['graphics', 'grafis', 'desain', 'design', 'ilustrasi', 'vektor'],
            'security' => ['security', 'keamanan', 'password', 'sandi', 'enkripsi'],
        ];

        $tokens = $this->tokenize($lower);
        foreach ($categoryAliases as $slug => $aliases) {
            if (! empty(array_intersect($tokens, $aliases))) {
                $found = $categories->firstWhere('slug', $slug);
                if ($found) {
                    return $found;
                }
            }
        }

        return null;
    }

    private function matchPlatform(string $lower, Collection $apps): ?string
    {
        $platforms = $apps->pluck('platform')
            ->filter()
            ->unique()
            ->values();

        foreach ($platforms as $platform) {
            $pLower = Str::lower((string) $platform);
            if ($pLower !== '' && preg_match('/\b' . preg_quote($pLower, '/') . '\b/u', $lower)) {
                return (string) $platform;
            }
        }

        $commonPlatforms = ['windows', 'linux', 'macos', 'mac', 'android', 'ios', 'web'];
        foreach ($commonPlatforms as $candidate) {
            if (preg_match('/\b' . preg_quote($candidate, '/') . '\b/u', $lower)) {
                return ucfirst($candidate === 'macos' ? 'macOS' : ($candidate === 'ios' ? 'iOS' : $candidate));
            }
        }

        return null;
    }

    private function scoreApplications(string $lower, Collection $apps): Collection
    {
        $rawTokens = $this->tokenize($lower);
        $meaningfulTokens = array_values(array_diff($rawTokens, self::STOP_WORDS));

        if (empty($meaningfulTokens)) {
            return collect();
        }

        $expandedTokens = $meaningfulTokens;
        foreach ($meaningfulTokens as $token) {
            if (isset(self::SYNONYM_MAP[$token])) {
                $expandedTokens = array_merge($expandedTokens, self::SYNONYM_MAP[$token]);
            }
        }
        $expandedTokens = array_values(array_unique($expandedTokens));

        return $apps->map(function (Application $app) use ($meaningfulTokens, $expandedTokens): array {
            $score = 0;
            $name = Str::lower($app->name);
            $category = Str::lower($app->category->name ?? '');
            $short = Str::lower((string) $app->short_description);
            $desc = Str::lower((string) $app->description);
            $dev = Str::lower((string) $app->developer);
            $platform = Str::lower((string) $app->platform);

            foreach ($meaningfulTokens as $token) {
                if (mb_strlen($token) < 2) {
                    continue;
                }
                if (Str::contains($name, $token)) {
                    $score += 12;
                }
                if (Str::contains($category, $token)) {
                    $score += 8;
                }
                if (Str::contains($short, $token)) {
                    $score += 6;
                }
                if (Str::contains($desc, $token)) {
                    $score += 3;
                }
                if (Str::contains($dev, $token) || Str::contains($platform, $token)) {
                    $score += 4;
                }
            }

            $synonymOnly = array_diff($expandedTokens, $meaningfulTokens);
            foreach ($synonymOnly as $token) {
                if (Str::contains($name, $token)) {
                    $score += 6;
                }
                if (Str::contains($category, $token)) {
                    $score += 5;
                }
                if (Str::contains($short, $token)) {
                    $score += 4;
                }
                if (Str::contains($desc, $token)) {
                    $score += 2;
                }
            }

            return [
                'app' => $app,
                'score' => $score,
            ];
        })
            ->filter(fn (array $item) => $item['score'] > 0)
            ->sortByDesc(fn (array $item) => [$item['score'], $item['app']->downloads_count])
            ->pluck('app')
            ->values();
    }

    private function replyGreeting(Collection $apps, Collection $categories, string $lang): array
    {
        $appCount = $apps->count();
        $catCount = $categories->count();

        if ($lang === 'en') {
            $reply = "Hi! I'm the **Open Store Assistant**.\n"
                . "Currently we have **{$appCount} published apps** across **{$catCount} categories**.\n\n"
                . "Ask me to recommend apps by need or category, compare apps, check ratings, or guide you on downloading & requesting new apps!";

            return [
                'reply' => $reply,
                'apps' => [],
                'links' => [],
                'suggestions' => [
                    'Most popular apps',
                    'Show all categories',
                    'Recommend a design app',
                    'How to download apps?',
                ],
            ];
        }

        $reply = "Halo! Saya **Asisten Open Store**.\n"
            . "Saat ini tersedia **{$appCount} aplikasi** dalam **{$catCount} kategori** open-source.\n\n"
            . "Kamu bisa minta rekomendasi aplikasi sesuai kebutuhan, cek aplikasi populer, bandingkan dua aplikasi, atau tanya cara unduh & request aplikasi!";

        return [
            'reply' => $reply,
            'apps' => [],
            'links' => [],
            'suggestions' => [
                'Aplikasi paling populer',
                'Daftar semua kategori',
                'Rekomendasi aplikasi desain',
                'Cara download aplikasi',
            ],
        ];
    }

    private function replyAboutCurrentApp(Application $app, Collection $apps, string $lower, string $lang, ?User $user): array
    {
        $ratingText = $this->formatRating($app, $lang);
        $categoryName = $app->category->name ?? 'Other';

        if (preg_match('/\b(download|unduh|install|instal)\b/u', $lower)) {
            if ($lang === 'en') {
                $reply = $user
                    ? "You can download **{$app->name}** (v{$app->version} for {$app->platform}) directly using the Download button on this page."
                    : "To download **{$app->name}** (v{$app->version}), please sign in or create a free account first, then click the Download button on this page.";
            } else {
                $reply = $user
                    ? "Kamu bisa langsung mengunduh **{$app->name}** (v{$app->version} untuk {$app->platform}) lewat tombol Download di halaman ini."
                    : "Untuk mengunduh **{$app->name}** (v{$app->version}), silakan login atau daftar akun gratis terlebih dahulu, lalu klik tombol Download di halaman ini.";
            }

            return [
                'reply' => $reply,
                'apps' => [$this->formatAppCard($app)],
                'links' => $user ? [] : [
                    ['label' => $lang === 'en' ? 'Sign in' : 'Masuk / Login', 'url' => route('login')],
                    ['label' => $lang === 'en' ? 'Sign up' : 'Daftar Akun', 'url' => route('register')],
                ],
                'suggestions' => $lang === 'en'
                    ? ['Apps similar to ' . $app->name, 'How to leave a review?']
                    : ['Aplikasi mirip ' . $app->name, 'Cara memberi ulasan'],
            ];
        }

        $related = $apps
            ->where('category_id', $app->category_id)
            ->where('id', '!=', $app->id)
            ->sortByDesc('downloads_count')
            ->take(2)
            ->values();

        if ($lang === 'en') {
            $reply = "Here is a summary of **{$app->name}**:\n"
                . "• Category: **{$categoryName}** | Platform: **{$app->platform}**\n"
                . "• Developer: **{$app->developer}** | Version: **v{$app->version}**\n"
                . "• Downloads: **" . number_format($app->downloads_count) . "** | Rating: **{$ratingText}**\n\n"
                . $app->short_description;
        } else {
            $reply = "Berikut ringkasan **{$app->name}**:\n"
                . "• Kategori: **{$categoryName}** | Platform: **{$app->platform}**\n"
                . "• Developer: **{$app->developer}** | Versi: **v{$app->version}**\n"
                . "• Unduhan: **" . number_format($app->downloads_count) . "** | Rating: **{$ratingText}**\n\n"
                . $app->short_description;
        }

        return [
            'reply' => $reply,
            'apps' => $related->isNotEmpty()
                ? $related->map(fn (Application $a) => $this->formatAppCard($a))->all()
                : [$this->formatAppCard($app)],
            'links' => array_values(array_filter([
                $app->homepage ? ['label' => 'Homepage', 'url' => $app->homepage] : null,
                $app->source ? ['label' => 'Source Code', 'url' => $app->source] : null,
            ])),
            'suggestions' => $lang === 'en'
                ? ['Most popular in ' . $categoryName, 'How to download this app?']
                : ['Terpopuler di kategori ' . $categoryName, 'Cara download aplikasi ini'],
        ];
    }

    private function replyAboutSpecificApp(Application $app, Collection $apps, string $lang): array
    {
        $ratingText = $this->formatRating($app, $lang);
        $categoryName = $app->category->name ?? 'Other';

        if ($lang === 'en') {
            $reply = "**{$app->name}** is in the **{$categoryName}** category by **{$app->developer}** (v{$app->version}, {$app->platform}).\n"
                . "Downloads: **" . number_format($app->downloads_count) . "** • Rating: **{$ratingText}**\n\n"
                . $app->short_description;
        } else {
            $reply = "**{$app->name}** termasuk kategori **{$categoryName}** buatan **{$app->developer}** (v{$app->version}, {$app->platform}).\n"
                . "Unduhan: **" . number_format($app->downloads_count) . "** • Rating: **{$ratingText}**\n\n"
                . $app->short_description;
        }

        $otherInCategory = $apps
            ->where('category_id', $app->category_id)
            ->where('id', '!=', $app->id)
            ->sortByDesc('downloads_count')
            ->first();

        $suggestions = $lang === 'en'
            ? array_values(array_filter([
                $otherInCategory ? "Compare {$app->name} vs {$otherInCategory->name}" : null,
                "More {$categoryName} apps",
                'How to download apps?',
            ]))
            : array_values(array_filter([
                $otherInCategory ? "Bandingkan {$app->name} vs {$otherInCategory->name}" : null,
                "Aplikasi kategori {$categoryName}",
                'Cara download aplikasi',
            ]));

        return [
            'reply' => $reply,
            'apps' => [$this->formatAppCard($app)],
            'links' => [],
            'suggestions' => $suggestions,
        ];
    }

    private function replyComparison(Collection $pair, string $lang): array
    {
        /** @var Application $a */
        $a = $pair[0];
        /** @var Application $b */
        $b = $pair[1];

        $catA = $a->category->name ?? 'Other';
        $catB = $b->category->name ?? 'Other';

        if ($lang === 'en') {
            $reply = "Comparison between **{$a->name}** and **{$b->name}**:\n\n"
                . "• **{$a->name}** ({$catA}, {$a->platform}, v{$a->version})\n"
                . "  Downloads: " . number_format($a->downloads_count) . " • Rating: " . $this->formatRating($a, $lang) . "\n"
                . "  {$a->short_description}\n\n"
                . "• **{$b->name}** ({$catB}, {$b->platform}, v{$b->version})\n"
                . "  Downloads: " . number_format($b->downloads_count) . " • Rating: " . $this->formatRating($b, $lang) . "\n"
                . "  {$b->short_description}";
        } else {
            $reply = "Perbandingan **{$a->name}** vs **{$b->name}**:\n\n"
                . "• **{$a->name}** ({$catA}, {$a->platform}, v{$a->version})\n"
                . "  Unduhan: " . number_format($a->downloads_count) . " • Rating: " . $this->formatRating($a, $lang) . "\n"
                . "  {$a->short_description}\n\n"
                . "• **{$b->name}** ({$catB}, {$b->platform}, v{$b->version})\n"
                . "  Unduhan: " . number_format($b->downloads_count) . " • Rating: " . $this->formatRating($b, $lang) . "\n"
                . "  {$b->short_description}";
        }

        return [
            'reply' => $reply,
            'apps' => [$this->formatAppCard($a), $this->formatAppCard($b)],
            'links' => [],
            'suggestions' => $lang === 'en'
                ? ['Most popular apps', 'Show all categories']
                : ['Aplikasi paling populer', 'Daftar semua kategori'],
        ];
    }

    private function replyCatalogStats(Collection $apps, Collection $categories, string $lang): array
    {
        $totalDownloads = $apps->sum('downloads_count');
        $topApp = $apps->sortByDesc('downloads_count')->first();

        if ($lang === 'en') {
            $reply = "Open Store currently hosts **{$apps->count()} published apps** across **{$categories->count()} active categories**, with **"
                . number_format($totalDownloads) . " total downloads**."
                . ($topApp ? "\nMost popular app right now: **{$topApp->name}**." : '');
        } else {
            $reply = "Saat ini Open Store memiliki **{$apps->count()} aplikasi aktif** di **{$categories->count()} kategori**, dengan total **"
                . number_format($totalDownloads) . " unduhan**."
                . ($topApp ? "\nAplikasi terpopuler saat ini adalah **{$topApp->name}**." : '');
        }

        return [
            'reply' => $reply,
            'apps' => $topApp ? [$this->formatAppCard($topApp)] : [],
            'links' => [
                ['label' => $lang === 'en' ? 'Explore all apps' : 'Jelajahi semua aplikasi', 'url' => route('applications.index')],
            ],
            'suggestions' => $lang === 'en'
                ? ['Show all categories', 'Most popular apps', 'Newest apps']
                : ['Daftar semua kategori', 'Aplikasi paling populer', 'Aplikasi terbaru'],
        ];
    }

    private function replyCategoryList(Collection $categories, string $lang): array
    {
        if ($categories->isEmpty()) {
            return [
                'reply' => $lang === 'en' ? 'No active categories found yet.' : 'Belum ada kategori aktif saat ini.',
                'apps' => [],
                'links' => [],
                'suggestions' => [],
            ];
        }

        $lines = $categories->map(fn (Category $c) => "• **{$c->name}** ({$c->applications_count} " . ($lang === 'en' ? 'apps' : 'aplikasi') . ')');
        $header = $lang === 'en'
            ? "Here are all available categories on Open Store:\n"
            : "Berikut kategori aplikasi yang tersedia di Open Store:\n";

        $suggestions = $categories->take(3)->map(
            fn (Category $c) => $lang === 'en' ? "Show {$c->name} apps" : "Aplikasi kategori {$c->name}"
        )->all();

        return [
            'reply' => $header . $lines->implode("\n"),
            'apps' => [],
            'links' => [
                ['label' => $lang === 'en' ? 'Open advanced search' : 'Buka halaman pencarian', 'url' => route('search')],
            ],
            'suggestions' => $suggestions,
        ];
    }

    private function replyByCategory(Category $category, Collection $apps, string $lang): array
    {
        $matched = $apps
            ->where('category_id', $category->id)
            ->sortByDesc('downloads_count')
            ->values();

        if ($matched->isEmpty()) {
            $reply = $lang === 'en'
                ? "There are no published apps in **{$category->name}** yet."
                : "Belum ada aplikasi di kategori **{$category->name}** saat ini.";

            return [
                'reply' => $reply,
                'apps' => [],
                'links' => [],
                'suggestions' => $lang === 'en'
                    ? ['Show all categories', 'Most popular apps']
                    : ['Daftar semua kategori', 'Aplikasi paling populer'],
            ];
        }

        $reply = $lang === 'en'
            ? "Found **{$matched->count()}** apps in **{$category->name}** (sorted by popularity):"
            : "Ditemukan **{$matched->count()}** aplikasi di kategori **{$category->name}** (diurutkan berdasarkan popularitas):";

        return [
            'reply' => $reply,
            'apps' => $matched->take(4)->map(fn (Application $a) => $this->formatAppCard($a))->all(),
            'links' => [
                [
                    'label' => $lang === 'en' ? "View all {$category->name}" : "Lihat semua {$category->name}",
                    'url' => route('applications.index', ['category' => $category->slug]),
                ],
            ],
            'suggestions' => $lang === 'en'
                ? ['Most popular apps', 'Newest apps', 'Show all categories']
                : ['Aplikasi paling populer', 'Aplikasi terbaru', 'Daftar semua kategori'],
        ];
    }

    private function replyPopular(Collection $apps, ?Category $category, string $lang): array
    {
        $filtered = $category ? $apps->where('category_id', $category->id) : $apps;
        $top = $filtered->sortByDesc('downloads_count')->take(4)->values();

        $scope = $category ? " di kategori **{$category->name}**" : '';
        $scopeEn = $category ? " in **{$category->name}**" : '';

        $reply = $lang === 'en'
            ? "Here are the most popular apps{$scopeEn} based on download count:"
            : "Berikut aplikasi paling populer{$scope} berdasarkan jumlah unduhan:";

        return [
            'reply' => $reply,
            'apps' => $top->map(fn (Application $a) => $this->formatAppCard($a))->all(),
            'links' => [
                ['label' => $lang === 'en' ? 'Browse popular' : 'Lihat semua populer', 'url' => route('applications.index', ['sort' => 'popular'])],
            ],
            'suggestions' => $lang === 'en'
                ? ['Top rated apps', 'Newest apps', 'Show all categories']
                : ['Aplikasi rating tertinggi', 'Aplikasi terbaru', 'Daftar semua kategori'],
        ];
    }

    private function replyTopRated(Collection $apps, ?Category $category, string $lang): array
    {
        $filtered = $category ? $apps->where('category_id', $category->id) : $apps;
        $top = $filtered
            ->sortByDesc(fn (Application $a) => [(float) $a->getAttribute('computed_rating'), $a->downloads_count])
            ->take(4)
            ->values();

        $hasReviews = $top->contains(fn (Application $a) => (int) $a->getAttribute('computed_reviews_count') > 0);

        if ($lang === 'en') {
            $reply = $hasReviews
                ? 'Here are the highest-rated apps on Open Store:'
                : 'No user reviews have been submitted yet — here are the top popular apps instead:';
        } else {
            $reply = $hasReviews
                ? 'Berikut aplikasi dengan rating tertinggi di Open Store:'
                : 'Belum ada ulasan rating dari pengguna, jadi ini daftar aplikasi paling populer saat ini:';
        }

        return [
            'reply' => $reply,
            'apps' => $top->map(fn (Application $a) => $this->formatAppCard($a))->all(),
            'links' => [],
            'suggestions' => $lang === 'en'
                ? ['How to leave a review?', 'Most popular apps']
                : ['Cara memberi ulasan', 'Aplikasi paling populer'],
        ];
    }

    private function replyNewest(Collection $apps, ?Category $category, string $lang): array
    {
        $filtered = $category ? $apps->where('category_id', $category->id) : $apps;
        $newest = $filtered->sortByDesc('created_at')->take(4)->values();

        $reply = $lang === 'en'
            ? 'Here are the most recently added apps on Open Store:'
            : 'Berikut aplikasi yang paling baru ditambahkan di Open Store:';

        return [
            'reply' => $reply,
            'apps' => $newest->map(fn (Application $a) => $this->formatAppCard($a))->all(),
            'links' => [
                ['label' => $lang === 'en' ? 'View recently added' : 'Lihat semua terbaru', 'url' => route('applications.index', ['sort' => 'recent'])],
            ],
            'suggestions' => $lang === 'en'
                ? ['Most popular apps', 'Recently updated apps']
                : ['Aplikasi paling populer', 'Aplikasi baru diupdate'],
        ];
    }

    private function replyUpdated(Collection $apps, ?Category $category, string $lang): array
    {
        $filtered = $category ? $apps->where('category_id', $category->id) : $apps;
        $updated = $filtered->sortByDesc('updated_at')->take(4)->values();

        $reply = $lang === 'en'
            ? 'Here are the most recently updated apps on Open Store:'
            : 'Berikut aplikasi yang paling baru diperbarui di Open Store:';

        return [
            'reply' => $reply,
            'apps' => $updated->map(fn (Application $a) => $this->formatAppCard($a))->all(),
            'links' => [
                ['label' => $lang === 'en' ? 'View updated apps' : 'Lihat semua update', 'url' => route('applications.index', ['sort' => 'updated'])],
            ],
            'suggestions' => $lang === 'en'
                ? ['Most popular apps', 'Show all categories']
                : ['Aplikasi paling populer', 'Daftar semua kategori'],
        ];
    }

    private function replyByPlatform(string $platform, Collection $apps, string $lang): array
    {
        $matched = $apps
            ->filter(fn (Application $a) => Str::contains(Str::lower((string) $a->platform), Str::lower($platform)))
            ->sortByDesc('downloads_count')
            ->values();

        if ($matched->isEmpty()) {
            $available = $apps->pluck('platform')->filter()->unique()->implode(', ');
            $reply = $lang === 'en'
                ? "No apps specifically listed for **{$platform}** yet. Available platforms in our catalog: **{$available}**."
                : "Belum ada aplikasi untuk platform **{$platform}**. Platform yang tersedia saat ini: **{$available}**.";

            return [
                'reply' => $reply,
                'apps' => [],
                'links' => [],
                'suggestions' => $lang === 'en'
                    ? ['Most popular apps', 'How to request an app?']
                    : ['Aplikasi paling populer', 'Cara request aplikasi'],
            ];
        }

        $reply = $lang === 'en'
            ? "Found **{$matched->count()}** apps available for **{$platform}**:"
            : "Tersedia **{$matched->count()}** aplikasi untuk platform **{$platform}**:";

        return [
            'reply' => $reply,
            'apps' => $matched->take(4)->map(fn (Application $a) => $this->formatAppCard($a))->all(),
            'links' => [],
            'suggestions' => $lang === 'en'
                ? ['Show all categories', 'Most popular apps']
                : ['Daftar semua kategori', 'Aplikasi paling populer'],
        ];
    }

    private function replyDownloadGuide(string $lang, ?User $user): array
    {
        if ($lang === 'en') {
            $reply = "All apps on Open Store are **free & open-source**. To download an app:\n"
                . "1. Sign in with a user account (or register for free).\n"
                . "2. Open the app detail page you want.\n"
                . "3. Click the **Download** button — your downloaded apps are also saved in **My Dashboard**.";
        } else {
            $reply = "Semua aplikasi di Open Store **gratis & open-source**. Cara mengunduh:\n"
                . "1. Masuk menggunakan akun pengguna (atau daftar gratis jika belum punya).\n"
                . "2. Buka halaman detail aplikasi yang diinginkan.\n"
                . "3. Klik tombol **Download** — riwayat unduhan akan tersimpan di **My Dashboard**.";
        }

        $links = $user
            ? [['label' => $lang === 'en' ? 'Go to My Dashboard' : 'Buka Dashboard Saya', 'url' => route('dashboard')]]
            : [
                ['label' => $lang === 'en' ? 'Sign in' : 'Masuk / Login', 'url' => route('login')],
                ['label' => $lang === 'en' ? 'Sign up' : 'Daftar Akun', 'url' => route('register')],
            ];

        return [
            'reply' => $reply,
            'apps' => [],
            'links' => $links,
            'suggestions' => $lang === 'en'
                ? ['Most popular apps', 'How to leave a review?', 'How to request an app?']
                : ['Aplikasi paling populer', 'Cara memberi ulasan', 'Cara request aplikasi'],
        ];
    }

    private function replyReviewGuide(string $lang, ?User $user): array
    {
        if ($lang === 'en') {
            $reply = "To post a rating & review:\n"
                . "1. Sign in to your user account.\n"
                . "2. Open the app page and make sure you have downloaded/access to the app.\n"
                . "3. Scroll to the **Reviews** section, pick 1–5 stars, write your comment, and submit.";
        } else {
            $reply = "Cara memberi rating & ulasan aplikasi:\n"
                . "1. Login ke akun pengguna kamu.\n"
                . "2. Buka halaman detail aplikasi yang sudah kamu miliki/unduh.\n"
                . "3. Gulir ke bagian **Reviews**, pilih bintang 1–5, tulis komentar, lalu kirim.";
        }

        return [
            'reply' => $reply,
            'apps' => [],
            'links' => $user
                ? [['label' => $lang === 'en' ? 'Explore apps' : 'Jelajahi aplikasi', 'url' => route('applications.index')]]
                : [['label' => $lang === 'en' ? 'Sign in' : 'Masuk / Login', 'url' => route('login')]],
            'suggestions' => $lang === 'en'
                ? ['Top rated apps', 'How to download apps?']
                : ['Aplikasi rating tertinggi', 'Cara download aplikasi'],
        ];
    }

    private function replyRequestAppGuide(string $lang, ?User $user): array
    {
        if ($lang === 'en') {
            $reply = "Can't find an app you need? You can submit an **App Request**!\n"
                . "1. Sign in to your user account.\n"
                . "2. Open **My Dashboard** and scroll to the **Request an app** form.\n"
                . "3. Enter the app name & short details, then click **Send request**.";
        } else {
            $reply = "Aplikasi yang kamu cari belum ada? Kamu bisa mengajukan **Request Aplikasi**!\n"
                . "1. Login menggunakan akun pengguna.\n"
                . "2. Buka halaman **My Dashboard** lalu cari bagian **Request an app**.\n"
                . "3. Isi nama aplikasi & detail singkatnya, lalu klik **Send request**.";
        }

        $links = $user && $user->role === 'user'
            ? [['label' => $lang === 'en' ? 'Open Request Form' : 'Buka Form Request', 'url' => route('user.dashboard')]]
            : [['label' => $lang === 'en' ? 'Sign in to Request' : 'Login untuk Request', 'url' => route('login')]];

        return [
            'reply' => $reply,
            'apps' => [],
            'links' => $links,
            'suggestions' => $lang === 'en'
                ? ['Show all categories', 'Most popular apps']
                : ['Daftar semua kategori', 'Aplikasi paling populer'],
        ];
    }

    private function replyAccountGuide(string $lang, ?User $user): array
    {
        if ($user) {
            $reply = $lang === 'en'
                ? "You are currently signed in as **{$user->name}**. You can view your downloads and app requests from your dashboard."
                : "Saat ini kamu sudah masuk sebagai **{$user->name}**. Kamu bisa melihat riwayat unduhan dan request aplikasi di Dashboard.";

            return [
                'reply' => $reply,
                'apps' => [],
                'links' => [
                    ['label' => $lang === 'en' ? 'Go to Dashboard' : 'Buka Dashboard', 'url' => route('dashboard')],
                ],
                'suggestions' => $lang === 'en'
                    ? ['Most popular apps', 'How to request an app?']
                    : ['Aplikasi paling populer', 'Cara request aplikasi'],
            ];
        }

        $reply = $lang === 'en'
            ? 'Use **Sign in** if you already have an account, or **Sign up** to create a free account so you can download apps, post reviews, and request new apps.'
            : 'Klik **Sign in** jika sudah punya akun, atau **Sign up** untuk daftar gratis agar bisa mengunduh aplikasi, menulis ulasan, dan request aplikasi baru.';

        return [
            'reply' => $reply,
            'apps' => [],
            'links' => [
                ['label' => 'Sign in', 'url' => route('login')],
                ['label' => 'Sign up', 'url' => route('register')],
            ],
            'suggestions' => $lang === 'en'
                ? ['Most popular apps', 'Show all categories']
                : ['Aplikasi paling populer', 'Daftar semua kategori'],
        ];
    }

    private function replySearchResults(string $query, Collection $matches, string $lang): array
    {
        $count = $matches->count();
        $reply = $lang === 'en'
            ? "Here are the best matching apps for \"**{$query}**\" ({$count} found):"
            : "Berikut rekomendasi aplikasi yang paling cocok untuk \"**{$query}**\" ({$count} ditemukan):";

        return [
            'reply' => $reply,
            'apps' => $matches->map(fn (Application $a) => $this->formatAppCard($a))->all(),
            'links' => [
                ['label' => $lang === 'en' ? 'Open full search' : 'Cari lebih lanjut', 'url' => route('search', ['q' => $query])],
            ],
            'suggestions' => $lang === 'en'
                ? ['Most popular apps', 'Show all categories', 'How to request an app?']
                : ['Aplikasi paling populer', 'Daftar semua kategori', 'Cara request aplikasi'],
        ];
    }

    private function replyFallback(string $query, Collection $apps, string $lang, ?User $user): array
    {
        $popular = $apps->sortByDesc('downloads_count')->take(3)->values();

        if ($lang === 'en') {
            $reply = "I couldn't find an exact match for \"**{$query}**\" in our catalog yet.\n"
                . "Try asking with a category or feature (e.g. *design*, *password*, *video player*, *terminal*), or submit an **App Request**!\n\n"
                . "Meanwhile, here are some popular apps:";
        } else {
            $reply = "Saya belum menemukan aplikasi yang persis cocok untuk \"**{$query}**\" di katalog saat ini.\n"
                . "Coba sebutkan kategori atau kebutuhan (misal: *desain*, *password*, *pemutar video*, *catatan*, *terminal*), atau ajukan **Request Aplikasi**!\n\n"
                . "Sementara itu, ini beberapa aplikasi populer:";
        }

        $links = [
            ['label' => $lang === 'en' ? 'Search catalog' : 'Buka Pencarian', 'url' => route('search', ['q' => $query])],
        ];
        if ($user && $user->role === 'user') {
            $links[] = ['label' => $lang === 'en' ? 'Request an app' : 'Request Aplikasi', 'url' => route('user.dashboard')];
        }

        return [
            'reply' => $reply,
            'apps' => $popular->map(fn (Application $a) => $this->formatAppCard($a))->all(),
            'links' => $links,
            'suggestions' => $lang === 'en'
                ? ['Show all categories', 'Recommend a security app', 'How to request an app?']
                : ['Daftar semua kategori', 'Rekomendasi aplikasi keamanan', 'Cara request aplikasi'],
        ];
    }

    private function formatRating(Application $app, string $lang): string
    {
        $count = (int) $app->getAttribute('computed_reviews_count');
        $rating = (float) $app->getAttribute('computed_rating');

        if ($count === 0) {
            return $lang === 'en' ? 'No reviews yet' : 'Belum ada ulasan';
        }

        return number_format($rating, 1) . "/5 ({$count} " . ($lang === 'en' ? 'reviews' : 'ulasan') . ')';
    }

    /**
     * @return array<string, mixed>
     */
    private function formatAppCard(Application $app): array
    {
        $categoryName = $app->category->name ?? 'Other';

        return [
            'name' => $app->name,
            'slug' => $app->slug,
            'url' => route('applications.show', $app->slug),
            'category' => $categoryName,
            'platform' => $app->platform,
            'version' => $app->version,
            'downloads' => $app->downloads_count,
            'rating' => (float) $app->getAttribute('computed_rating'),
            'short_description' => $app->short_description,
            'icon' => $app->cover_image ? asset('storage/' . $app->cover_image) : null,
            'tone' => match ($categoryName) {
                'Developer' => 'teal',
                'Productivity' => 'violet',
                'Multimedia' => 'rose',
                'Graphics & Design' => 'amber',
                'Security' => 'green',
                default => 'blue',
            },
        ];
    }
}
