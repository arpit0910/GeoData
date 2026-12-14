<?php

namespace Tests\Feature;

use App\Models\MarketNews;
use App\Models\User;
use App\Services\MarketNewsThumbnailService;
use App\Services\ThumbnailTextDetector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketNewsThumbnailUploadTest extends TestCase
{
    use RefreshDatabase;

    private function story(): MarketNews
    {
        return MarketNews::create(['title' => 'A market story', 'summary' => 'Published article content.',
            'editorial_status' => 'published', 'is_published' => true]);
    }

    public function test_admin_can_upload_and_replace_a_thumbnail_without_ocr_or_changing_publication(): void
    {
        Storage::fake('public');
        $news = $this->story();
        $this->mock(ThumbnailTextDetector::class)->shouldReceive('isAvailable')->andReturn(false);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('admin.market-news.show', $news))->assertOk()
            ->assertSee('Upload thumbnail')->assertSee('multipart/form-data');
        $this->post(route('admin.market-news.thumbnail', $news), ['thumbnail' => UploadedFile::fake()->image('news.jpg', 400, 240)])
            ->assertSessionHas('success');
        $news->refresh();
        $firstPath = $news->thumbnailPath();
        Storage::disk('public')->assertExists($firstPath);
        $this->assertTrue($news->thumbnail_is_custom);
        $this->assertSame('clear', $news->thumbnail_check);
        $this->assertTrue($news->is_published);
        $this->assertSame('published', $news->editorial_status);
        $this->get($news->thumbnail)->assertOk();
        $this->getJson('/api/v1/market/news')->assertOk()->assertJsonPath('data.0.thumbnail', $news->thumbnail);

        $this->post(route('admin.market-news.thumbnail', $news), ['thumbnail' => UploadedFile::fake()->image('replacement.png', 400, 240)])
            ->assertSessionHas('success');
        $news->refresh();
        $this->assertNotSame($firstPath, $news->thumbnailPath());
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($news->thumbnailPath());
        app(MarketNewsThumbnailService::class)->prepare($news, 'https://provider.test/new-image.png');
        $this->assertFalse($news->isDirty('thumbnail'));
        $this->assertSame('clear', $news->thumbnail_check);
    }

    public function test_invalid_uploads_leave_the_existing_thumbnail_unchanged(): void
    {
        Storage::fake('public');
        $news = $this->story();
        $news->forceFill(['thumbnail' => 'news-thumbnails/previous.png'])->save();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach ([UploadedFile::fake()->create('not-image.txt', 1, 'text/plain'), UploadedFile::fake()->image('large.png')->size(6000)] as $file) {
            $this->post(route('admin.market-news.thumbnail', $news), ['thumbnail' => $file])->assertSessionHasErrors('thumbnail');
        }
        $this->assertSame('news-thumbnails/previous.png', $news->fresh()->thumbnailPath());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_detected_upstox_text_is_rejected_without_replacing_the_image(): void
    {
        Storage::fake('public');
        $news = $this->story();
        $ocr = $this->mock(ThumbnailTextDetector::class);
        $ocr->shouldReceive('isAvailable')->once()->andReturn(true);
        $ocr->shouldReceive('containsUpstox')->once()->andReturn(true);
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post(route('admin.market-news.thumbnail', $news), ['thumbnail' => UploadedFile::fake()->image('branded.jpg')])
            ->assertSessionHasErrors('thumbnail');
        $this->assertNull($news->fresh()->thumbnailPath());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_uploads_require_an_admin(): void
    {
        $news = $this->story();
        $this->post(route('admin.market-news.thumbnail', $news))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->post(route('admin.market-news.thumbnail', $news))->assertRedirect('/');
    }

    public function test_an_ocr_runtime_failure_does_not_discard_an_editor_selected_image(): void
    {
        Storage::fake('public');
        $news = $this->story();
        $ocr = $this->mock(ThumbnailTextDetector::class);
        $ocr->shouldReceive('isAvailable')->once()->andReturn(true);
        $ocr->shouldReceive('containsUpstox')->once()->andThrow(new \RuntimeException('OCR unavailable'));
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post(route('admin.market-news.thumbnail', $news), ['thumbnail' => UploadedFile::fake()->image('editor.jpg')])
            ->assertSessionHas('success');
        Storage::disk('public')->assertExists($news->fresh()->thumbnailPath());
        $this->assertTrue($news->fresh()->is_published);
    }
}
