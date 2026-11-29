<?php

namespace Tests\Feature;

use App\Models\GuestReview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class GuestReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    private function reviewData(array $overrides = []): array
    {
        return array_merge([
            'submission_id' => (string) Str::uuid(),
            'name' => 'Aji',
            'body' => 'Pengalaman foto yang menyenangkan bersama teman.',
            'rating' => 5,
        ], $overrides);
    }

    public function test_home_renders_star_rating_form_and_empty_state(): void
    {
        $response = $this->get(route('home'))->assertOk();
        $response->assertSee('Cerita pertamamu berarti.');
        $response->assertSee('Tanpa login');
        $response->assertSee('Rating pengalamanmu');
        $response->assertSee('Pilih 1 – 5 bintang');

        for ($star = 1; $star <= 5; $star++) {
            $response->assertSee('data-star-value="' . $star . '"', false);
        }

        $this->getJson(route('reviews.index'))
            ->assertOk()
            ->assertJsonPath('summary.total', 0)
            ->assertJsonPath('summary.average', 0)
            ->assertJsonPath('summary.rating_percentage', 0);
    }

    public function test_create_and_read_review_with_star_rating_1_to_5(): void
    {
        $this->postJson(route('reviews.store'), $this->reviewData(['rating' => 5]))
            ->assertCreated()
            ->assertJsonPath('summary.total', 1)
            ->assertJsonPath('summary.five_star', 1)
            ->assertJsonPath('summary.average', 5)
            ->assertJsonPath('data.0.rating', 5)
            ->assertJsonPath('data.0.stars_text', '★★★★★');

        $review = GuestReview::firstOrFail();

        $this->getJson(route('reviews.show', $review))
            ->assertOk()
            ->assertJsonPath('data.id', $review->id)
            ->assertJsonPath('data.name', 'Aji')
            ->assertJsonPath('data.rating', 5);

        $this->getJson(route('reviews.index'))
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Aji')
            ->assertJsonPath('data.0.rating', 5);

        $this->assertDatabaseCount('guest_reviews', 1);
    }

    public function test_filter_and_summary_by_star_ratings_1_to_5(): void
    {
        GuestReview::create($this->reviewData(['name' => 'Rina', 'rating' => 5]));
        GuestReview::create($this->reviewData(['name' => 'Budi', 'rating' => 4]));
        GuestReview::create($this->reviewData(['name' => 'Citra', 'rating' => 3]));
        GuestReview::create($this->reviewData(['name' => 'Dodi', 'rating' => 1]));

        $this->getJson(route('reviews.index'))
            ->assertOk()
            ->assertJsonCount(4, 'data')
            ->assertJsonPath('summary.total', 4)
            ->assertJsonPath('summary.five_star', 1)
            ->assertJsonPath('summary.positive', 2)
            ->assertJsonPath('summary.negative', 2);

        $this->getJson(route('reviews.index', ['rating' => 4]))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Budi')
            ->assertJsonPath('data.0.rating', 4);

        $this->getJson(route('reviews.index', ['rating' => 1]))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Dodi')
            ->assertJsonPath('data.0.rating', 1);
    }

    public function test_public_cannot_update_or_delete_reviews(): void
    {
        $review = GuestReview::create($this->reviewData(['name' => 'Sari', 'rating' => 3]));

        // Route edit/hapus publik sudah tidak tersedia; moderasi hanya lewat dashboard admin.
        $this->putJson('/reviews/' . $review->id, $this->reviewData(['rating' => 5]))
            ->assertStatus(405);
        $this->deleteJson('/reviews/' . $review->id)->assertStatus(405);

        $this->assertDatabaseHas('guest_reviews', ['id' => $review->id, 'rating' => 3]);
    }

    public function test_home_does_not_render_edit_or_delete_controls(): void
    {
        GuestReview::create($this->reviewData());

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('data-review-edit', false)
            ->assertDontSee('data-review-delete', false)
            ->assertDontSee('Edit ulasanmu');

        $this->getJson(route('reviews.index'))
            ->assertOk()
            ->assertJsonMissingPath('data.0.update_url')
            ->assertJsonMissingPath('data.0.delete_url');
    }

    public function test_invalid_star_rating_outside_1_to_5_is_rejected(): void
    {
        $this->postJson(route('reviews.store'), $this->reviewData(['rating' => 0]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['rating']);

        $this->postJson(route('reviews.store'), $this->reviewData(['rating' => 6]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['rating']);

        $this->assertDatabaseCount('guest_reviews', 0);
    }

    public function test_no_javascript_create_redirects_properly(): void
    {
        $this->post(route('reviews.store'), $this->reviewData(['rating' => 4]))
            ->assertRedirect(route('home') . '#reviews')
            ->assertSessionHas('review_success');

        $this->assertDatabaseCount('guest_reviews', 1);
    }
}
