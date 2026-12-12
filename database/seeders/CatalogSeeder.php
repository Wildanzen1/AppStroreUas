<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Developer' => 'developer',
            'Productivity' => 'productivity',
            'Multimedia' => 'multimedia',
            'Graphics & Design' => 'graphics-design',
            'Security' => 'security',
        ];

        foreach ($categories as $name => $slug) {
            Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'is_active' => true]
            );
        }

        $apps = [
            ['TermiFlow', 'developer', 'A lightweight, fast terminal emulator with multi-tab support and custom themes for developers.', 'https://termiflow.dev', 'https://github.com/open-store/termiflow', 128000],
            ['PixelCraft', 'graphics-design', 'An open-source vector graphics and illustration editor, a lightweight alternative for UI design.', 'https://pixelcraft.design', 'https://github.com/open-store/pixelcraft', 96000],
            ['VeloPlayer', 'multimedia', 'A cross-platform audio and video player that supports almost every format, with no ads.', 'https://veloplayer.app', 'https://github.com/open-store/veloplayer', 210000],
            ['VaultPass', 'security', 'An end-to-end encrypted password manager with local and self-hosted cloud sync.', 'https://vaultpass.security', 'https://github.com/open-store/vaultpass', 84000],
            ['NoteNest', 'productivity', 'Markdown notes with backlinks, kanban boards, and sync across devices.', 'https://notenest.app', 'https://github.com/open-store/notenest', 62000],
            ['CloudSync', 'productivity', 'Two-way folder sync with version history and client-side encryption.', 'https://cloudsync.io', 'https://github.com/open-store/cloudsync', 140000],
            ['CodeKit', 'developer', 'A developer toolchain with automatic builds, linters, and live preview.', 'https://codekit.dev', 'https://github.com/open-store/codekit', 73000],
            ['Lumina', 'graphics-design', 'A color palette tool with WCAG contrast checks for accessible design.', 'https://lumina.design', 'https://github.com/open-store/lumina', 18000],
            ['SoundWave', 'multimedia', 'A lightweight audio editor for trimming, normalizing, and fast format conversion.', 'https://soundwave.audio', 'https://github.com/open-store/soundwave', 31000],
            ['PacketPro', 'developer', 'A network analyzer with live packet flow visualization and intuitive filters.', 'https://packetpro.net', 'https://github.com/open-store/packetpro', 9000],
        ];

        foreach ($apps as [$name, $categorySlug, $short, $homepage, $source, $downloads]) {
            $category = Category::where('slug', $categorySlug)->firstOrFail();
            $slug = strtolower(str_replace(' ', '-', $name));

            Application::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'developer' => 'Open Store Team',
                    'version' => '1.0.0',
                    'platform' => 'Windows',
                    'short_description' => $short,
                    'description' => $short . "\n\nThis app is open source and maintained by the community.",
                    'homepage' => $homepage,
                    'source' => $source,
                    'status' => 'published',
                    'downloads_count' => $downloads,
                ]
            );
        }
    }
}
