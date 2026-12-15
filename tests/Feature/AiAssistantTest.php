<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiAssistantTest extends TestCase
{
    use RefreshDatabase;

    private function seedSampleCatalog(): void
    {
        $dev = Category::create(['name' => 'Developer', 'slug' => 'developer', 'is_active' => true]);
        $design = Category::create(['name' => 'Graphics & Design', 'slug' => 'graphics-design', 'is_active' => true]);
        $security = Category::create(['name' => 'Security', 'slug' => 'security', 'is_active' => true]);

        Application::create([
            'category_id' => $dev->id,
            'name' => 'TermiFlow',
            'slug' => 'termiflow',
            'developer' => 'Open Store Team',
            'version' => '1.2.0',
            'platform' => 'Windows',
            'short_description' => 'Fast terminal emulator with multi-tab support for developers.',
            'description' => 'Fast terminal emulator with multi-tab support.',
            'status' => 'published',
            'downloads_count' => 128000,
        ]);

        Application::create([
            'category_id' => $dev->id,
            'name' => 'CodeKit',
            'slug' => 'codekit',
            'developer' => 'Open Store Team',
            'version' => '2.0.0',
            'platform' => 'Windows',
            'short_description' => 'Developer toolchain with automatic builds and linters.',
            'description' => 'Developer toolchain.',
            'status' => 'published',
            'downloads_count' => 73000,
        ]);

        Application::create([
            'category_id' => $design->id,
            'name' => 'PixelCraft',
            'slug' => 'pixelcraft',
            'developer' => 'Open Store Team',
            'version' => '1.0.0',
            'platform' => 'Windows',
            'short_description' => 'Open-source vector graphics and illustration editor.',
            'description' => 'Vector graphics editor.',
            'status' => 'published',
            'downloads_count' => 96000,
        ]);

        Application::create([
            'category_id' => $security->id,
            'name' => 'VaultPass',
            'slug' => 'vaultpass',
            'developer' => 'Open Store Team',
            'version' => '1.1.0',
            'platform' => 'Windows',
            'short_description' => 'End-to-end encrypted password manager.',
            'description' => 'Encrypted password manager.',
            'status' => 'published',
            'downloads_count' => 210000,
        ]);

        Application::create([
            'category_id' => $dev->id,
            'name' => 'HiddenDraft',
            'slug' => 'hidden-draft',
            'developer' => 'Open Store Team',
            'version' => '0.1.0',
            'platform' => 'Windows',
            'short_description' => 'Unpublished draft app.',
            'description' => 'Should never appear.',
            'status' => 'draft',
            'downloads_count' => 999999,
        ]);
    }

    public function test_widget_renders_on_store_pages_for_guests(): void
    {
        $this->seedSampleCatalog();

        $this->get(route('applications.index'))
            ->assertOk()
            ->assertSee('id="os-chat-root"', false)
            ->assertSee(route('assistant.chat'), false);

        $this->get(route('applications.show', 'termiflow'))
            ->assertOk()
            ->assertSee('data-current-app="termiflow"', false);
    }

    public function test_chat_validates_required_message(): void
    {
        $this->postJson(route('assistant.chat'), ['message' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['message']);
    }

    public function test_popular_intent_returns_published_apps_sorted_by_downloads(): void
    {
        $this->seedSampleCatalog();

        $response = $this->postJson(route('assistant.chat'), [
            'message' => 'Aplikasi paling populer',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['reply', 'apps', 'links', 'suggestions'])
            ->assertJsonPath('apps.0.slug', 'vaultpass')
            ->assertJsonPath('apps.1.slug', 'termiflow');

        $slugs = collect($response->json('apps'))->pluck('slug')->all();
        $this->assertNotContains('hidden-draft', $slugs);
    }

    public function test_synonym_search_understands_indonesian_needs(): void
    {
        $this->seedSampleCatalog();

        $this->postJson(route('assistant.chat'), [
            'message' => 'cari aplikasi buat simpan sandi yang aman',
        ])
            ->assertOk()
            ->assertJsonPath('apps.0.slug', 'vaultpass');

        $this->postJson(route('assistant.chat'), [
            'message' => 'rekomendasi untuk desain vektor',
        ])
            ->assertOk()
            ->assertJsonPath('apps.0.slug', 'pixelcraft');
    }

    public function test_comparison_and_current_app_context(): void
    {
        $this->seedSampleCatalog();

        $this->postJson(route('assistant.chat'), [
            'message' => 'Bandingkan TermiFlow vs CodeKit',
        ])
            ->assertOk()
            ->assertJsonCount(2, 'apps');

        $this->postJson(route('assistant.chat'), [
            'message' => 'Ringkas aplikasi ini',
            'current_app' => 'termiflow',
        ])
            ->assertOk()
            ->assertJsonFragment(['slug' => 'codekit']);
    }

    public function test_english_categories_and_authenticated_request_guide(): void
    {
        $this->seedSampleCatalog();

        $this->postJson(route('assistant.chat'), [
            'message' => 'Show all categories',
        ])
            ->assertOk()
            ->assertSeeText('Developer')
            ->assertSeeText('Security');

        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->postJson(route('assistant.chat'), [
                'message' => 'Cara request aplikasi baru',
            ])
            ->assertOk()
            ->assertJsonPath('links.0.url', route('user.dashboard'));
    }

    public function test_fallback_returns_helpful_popular_suggestions(): void
    {
        $this->seedSampleCatalog();

        $this->postJson(route('assistant.chat'), [
            'message' => 'xyzzyqwerty12345',
        ])
            ->assertOk()
            ->assertJsonPath('apps.0.slug', 'vaultpass');
    }

    public function test_trusted_proxy_headers_generate_https_urls_for_public_tunnel(): void
    {
        $this->seedSampleCatalog();

        $this->withServerVariables([
            'HTTP_HOST' => 'demo-store.trycloudflare.com',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_HOST' => 'demo-store.trycloudflare.com',
            'HTTP_X_FORWARDED_PORT' => '443',
        ])
            ->get('/applications')
            ->assertOk()
            ->assertSee('https://demo-store.trycloudflare.com/css/styles.css', false)
            ->assertSee('https://demo-store.trycloudflare.com/assistant/chat', false);
    }
}
