<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private function createPublishedApp(): Application
    {
        $category = Category::create([
            'name' => 'Productivity',
            'slug' => 'productivity',
            'is_active' => true,
        ]);

        return Application::create([
            'category_id' => $category->id,
            'name' => 'Refine Core',
            'slug' => 'refine-core',
            'developer' => 'revine dev',
            'version' => '1.0.0',
            'platform' => 'Windows',
            'short_description' => 'Framework',
            'description' => 'Framework app',
            'status' => 'published',
        ]);
    }

    public function test_authenticated_user_can_post_and_update_review(): void
    {
        $app = $this->createPublishedApp();
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->post(route('applications.review', $app->slug), [
                'rating' => 5,
                'comment' => 'Sangat membantu dan ringan!',
            ])
            ->assertRedirect(route('applications.show', $app->slug) . '#reviews');

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'application_id' => $app->id,
            'rating' => 5,
            'comment' => 'Sangat membantu dan ringan!',
        ]);

        // Update review yang sama
        $this->actingAs($user)
            ->post(route('applications.review', $app->slug), [
                'rating' => 4,
                'comment' => 'Update ulasan setelah dipakai.',
            ])
            ->assertRedirect(route('applications.show', $app->slug) . '#reviews');

        $this->assertSame(1, Review::where('user_id', $user->id)->where('application_id', $app->id)->count());
        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'application_id' => $app->id,
            'rating' => 4,
        ]);
    }

    public function test_authenticated_admin_can_also_post_review(): void
    {
        $app = $this->createPublishedApp();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('applications.review', $app->slug), [
                'rating' => 5,
                'comment' => 'Review dari akun admin berhasil.',
            ])
            ->assertRedirect(route('applications.show', $app->slug) . '#reviews');

        $this->assertDatabaseHas('reviews', [
            'user_id' => $admin->id,
            'application_id' => $app->id,
            'rating' => 5,
        ]);
    }

    public function test_get_review_url_redirects_cleanly_to_app_reviews_section(): void
    {
        $app = $this->createPublishedApp();
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/applications/' . $app->slug . '/review')
            ->assertRedirect(route('applications.show', $app->slug) . '#reviews');
    }

    public function test_guest_posting_review_is_redirected_to_login(): void
    {
        $app = $this->createPublishedApp();

        $this->post(route('applications.review', $app->slug), [
            'rating' => 5,
            'comment' => 'Harusnya redirect ke login.',
        ])->assertRedirect(route('login'));
    }

    public function test_owner_and_admin_can_delete_review_but_other_user_cannot(): void
    {
        $app = $this->createPublishedApp();
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $review = Review::create([
            'user_id' => $owner->id,
            'application_id' => $app->id,
            'rating' => 5,
            'comment' => 'Ulasan awal dari owner.',
        ]);

        // User lain tidak boleh menghapus ulasan milik orang lain
        $this->actingAs($otherUser)
            ->delete(route('applications.review.destroy', [$app->slug, $review->id]))
            ->assertForbidden();

        // Owner boleh menghapus ulasannya sendiri
        $this->actingAs($owner)
            ->delete(route('applications.review.destroy', [$app->slug, $review->id]))
            ->assertRedirect(route('applications.show', $app->slug) . '#reviews');

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);

        // Admin boleh menghapus ulasan siapa saja
        $review2 = Review::create([
            'user_id' => $owner->id,
            'application_id' => $app->id,
            'rating' => 1,
            'comment' => 'Spam comment.',
        ]);

        $this->actingAs($admin)
            ->delete(route('applications.review.destroy', [$app->slug, $review2->id]))
            ->assertRedirect(route('applications.show', $app->slug) . '#reviews');

        $this->assertDatabaseMissing('reviews', ['id' => $review2->id]);
    }

    public function test_external_download_tracks_count_and_redirects_away(): void
    {
        $app = $this->createPublishedApp();
        $app->update([
            'downloads' => [
                ['platform' => 'Windows', 'url' => 'https://example.com/refine-win.exe'],
                ['platform' => 'Linux', 'url' => 'https://example.com/refine-linux.AppImage'],
            ],
        ]);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('applications.download', ['application' => $app->slug, 'platform' => 'Linux']))
            ->assertRedirect('https://example.com/refine-linux.AppImage');

        $this->assertSame(1, $app->fresh()->downloads_count);
        $this->assertDatabaseHas('downloads', [
            'user_id' => $user->id,
            'application_id' => $app->id,
        ]);
    }

    public function test_guest_can_download_without_login_and_increments_downloads_count(): void
    {
        $app = $this->createPublishedApp();
        $app->update([
            'downloads' => [
                ['platform' => 'Windows', 'url' => 'https://example.com/refine-win.exe'],
            ],
        ]);

        $this->get(route('applications.download', ['application' => $app->slug, 'platform' => 'Windows']))
            ->assertRedirect('https://example.com/refine-win.exe');

        $this->assertSame(1, $app->fresh()->downloads_count);
        $this->assertDatabaseCount('downloads', 0);
    }

    public function test_user_dashboard_displays_rating_history_and_allows_deletion(): void
    {
        $app = $this->createPublishedApp();
        $user = User::factory()->create(['role' => 'user']);

        $review = Review::create([
            'user_id' => $user->id,
            'application_id' => $app->id,
            'rating' => 5,
            'comment' => 'Keren banget aplikasinya!',
        ]);

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSeeText('My rating history')
            ->assertSeeText($app->name)
            ->assertSeeText('Keren banget aplikasinya!')
            ->assertSeeText('5.0/5');

        $this->actingAs($user)
            ->delete(route('applications.review.destroy', [$app->slug, $review->id]), [
                'from' => 'dashboard',
            ])
            ->assertRedirect(route('user.dashboard'));

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }
}
