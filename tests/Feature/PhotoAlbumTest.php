<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PhotoAlbumTest extends TestCase
{
    use RefreshDatabase;

    public function test_photo_album_page_returns_a_successful_response(): void
    {
        $album = Photo::factory()->create(['folder' => 'test-album']);

        $response = $this->get('/photo/test-album');

        $response->assertStatus(200)
                 ->assertSee($album->getLocalizedName());
    }

    public function test_photo_album_page_returns_404_for_unknown_album(): void
    {
        $response = $this->get('/photo/non-existent-album');

        $response->assertStatus(404);
    }
}
