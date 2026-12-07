<?php

namespace Tests\Feature\Artworks;

use App\Models\Artwork;
use App\Models\ArtworkComment;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArtworkLikeAndCommentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Artwork $artwork;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $category = Category::create(['name' => 'Dakwah', 'slug' => 'dakwah']);
        $this->artwork = Artwork::create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'title' => 'Karya Masjid Agung',
            'slug' => 'karya-masjid-agung',
            'image_path' => 'artworks/masjid.jpg',
            'status' => 'approved',
        ]);
    }

    public function test_guest_can_like_artwork_without_login(): void
    {
        $likeResponse = $this->postJson(route('artworks.like', $this->artwork));
        $likeResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'liked' => true,
                'likes_count' => 1,
            ]);

        $this->assertDatabaseHas('artwork_likes', [
            'artwork_id' => $this->artwork->id,
            'user_id' => null,
        ]);
    }

    public function test_authenticated_user_can_like_and_unlike_artwork(): void
    {
        $this->actingAs($this->user)
            ->postJson(route('artworks.like', $this->artwork))
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'liked' => true,
                'likes_count' => 1,
            ]);

        $this->assertDatabaseHas('artwork_likes', [
            'artwork_id' => $this->artwork->id,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_guest_is_redirected_to_login_when_attempting_to_comment(): void
    {
        $this->post(route('artworks.comments.store', $this->artwork), [
            'body' => 'MasyaAllah bagus sekali',
        ])->assertRedirect(route('login'));

        $this->get(route('artworks.show', $this->artwork->slug))
            ->assertStatus(200)
            ->assertSee('Masuk untuk Berkomentar');
    }

    public function test_authenticated_user_can_post_and_delete_own_comment(): void
    {
        $this->actingAs($this->user)
            ->post(route('artworks.comments.store', $this->artwork), [
                'body' => 'Semoga menjadi amal jariyah!',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('artwork_comments', [
            'artwork_id' => $this->artwork->id,
            'user_id' => $this->user->id,
            'body' => 'Semoga menjadi amal jariyah!',
        ]);

        $comment = ArtworkComment::first();

        $otherUser = User::factory()->create();
        $this->actingAs($otherUser)
            ->delete(route('artworks.comments.destroy', $comment))
            ->assertStatus(403);

        $this->actingAs($this->user)
            ->delete(route('artworks.comments.destroy', $comment))
            ->assertRedirect();

        $this->assertDatabaseMissing('artwork_comments', ['id' => $comment->id]);
    }
}
