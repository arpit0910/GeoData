<?php

namespace Tests\Feature;

use App\Models\MarketNews;
use App\Models\User;
use App\Services\ThumbnailTextDetector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\ExecutableFinder;
use Tests\TestCase;

class MarketNewsThumbnailCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_blocks_branded_pixels_and_continues_with_the_rest_of_the_feed(): void
    {
        Storage::fake('public');
        config([
            'market_data.upstox.access_token' => 'test-token',
            'market_data.upstox.news_url' => 'https://provider.test/news',
        ]);
        $isin = 'INE002A01018';
        DB::table('equities')->insert([
            'isin' => $isin, 'company_name' => 'Example', 'series' => 'EQ',
            'is_active' => true, 'upstox_nse_instrument_key' => 'NSE_EQ|'.$isin,
        ]);
        $items = [];
        foreach (['branded', 'clean', 'no-image', 'unavailable'] as $story) {
            $items[] = [
                'heading' => "Headline {$story}", 'summary' => 'Upstox supplied this report.',
                'article_link' => "https://provider.test/article/{$story}",
                'thumbnail' => $story === 'no-image' ? null : "https://upstox.test/{$story}.png",
            ];
        }
        $png = $this->png();
        Http::fake(function ($request) use (&$items, $isin, $png) {
            return match ($request->url()) {
                'https://upstox.test/branded.png' => Http::response($png),
                'https://upstox.test/clean.png' => Http::response($png.'clean'),
                'https://upstox.test/unavailable.png' => Http::response('', 503),
                default => Http::response([
                    'status' => 'success', 'data' => ['NSE_EQ|'.$isin => $items],
                    'metadata' => ['page' => ['page_number' => 1, 'total_records' => count($items), 'total_pages' => 1]],
                ]),
            };
        });
        $ocr = $this->mock(ThumbnailTextDetector::class);
        $ocr->shouldReceive('containsUpstox')->once()->with($png)->andReturn(true);
        $ocr->shouldReceive('containsUpstox')->twice()->with($png.'clean')->andReturn(false);

        $this->artisan('market:sync-upstox-news', ['--all' => true])->assertSuccessful();
        $news = MarketNews::orderBy('id')->get();
        $this->assertSame(['blocked', 'clear', 'clear', 'pending'], $news->pluck('thumbnail_check')->all());
        $this->assertNull($news[0]->getRawOriginal('thumbnail'));
        $this->assertCount(1, Storage::disk('public')->allFiles('news-thumbnails'));

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach ($news as $story) {
            $this->post(route('admin.market-news.publish-source', $story))
                ->assertSessionHas($story->thumbnailHoldReason() ? 'error' : 'success');
        }
        $this->getJson('/api/v1/market/news')->assertOk()->assertJsonCount(2, 'data');
        $this->get(route('market.news.show', $news[0]))->assertNotFound();
        $this->get(route('market.news.thumbnail', $news[0]))->assertNotFound();

        $this->artisan('market:sync-upstox-news', ['--all' => true])->assertSuccessful();
        $items[0]['thumbnail'] = null;
        $this->artisan('market:sync-upstox-news', ['--all' => true])->assertSuccessful();
        $this->assertSame('blocked', $news[0]->fresh()->thumbnail_check);

        $items[0]['thumbnail'] = $items[1]['thumbnail'];
        $this->artisan('market:sync-upstox-news', ['--all' => true])->assertSuccessful();
        $this->post(route('admin.market-news.publish-source', $news[0]))->assertSessionHas('success');
        $this->assertTrue(MarketNews::published()->whereKey($news[0]->id)->exists());
    }

    public function test_legacy_shared_image_is_removed_and_all_publication_paths_respect_the_result(): void
    {
        Storage::fake('public');
        $path = 'news-thumbnails/legacy.png';
        Storage::disk('public')->put($path, $this->png());
        $published = $this->draft('Previously live');
        $published->forceFill([
            'thumbnail' => $path, 'thumbnail_check' => 'pending',
            'editorial_status' => 'published', 'is_published' => true,
        ])->save();
        $blocked = $this->draft('Same image');
        $blocked->forceFill(['thumbnail' => $path, 'thumbnail_check' => 'pending'])->save();
        $clean = $this->draft('Clean news');
        $auto = $this->draft('Automatic news');
        $this->get(route('market.news.show', $published))->assertNotFound();
        $this->get(route('market.news.thumbnail', $published))->assertNotFound();
        $this->mock(ThumbnailTextDetector::class)->shouldReceive('containsUpstox')->once()->andReturn(true);
        $this->artisan('market:check-news-thumbnails')->assertSuccessful();
        Storage::disk('public')->assertMissing($path);
        $this->assertFalse($published->fresh()->is_published);
        $this->assertSame('blocked', $blocked->fresh()->thumbnail_check);

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->post(route('admin.market-news.approve', $blocked))->assertSessionHas('error');
        $this->post(route('admin.market-news.bulk-approve'), ['news_ids' => [$clean->id, $blocked->id]])
            ->assertSessionHas('success');
        $this->artisan('market:rewrite-news', ['--id' => [$blocked->id, $auto->id]])->assertSuccessful();
        $this->assertSame([$clean->id, $auto->id], MarketNews::published()->orderBy('id')->pluck('id')->all());
        $this->assertFalse($blocked->publishIfThumbnailCleared(null));
    }

    public function test_failed_ocr_retries_without_storing_the_image_and_restores_a_clean_live_story(): void
    {
        Storage::fake('public');
        $news = $this->draft('Already published');
        $news->forceFill([
            'thumbnail_check' => 'pending', 'raw_data' => ['thumbnail' => 'https://provider.test/a.png'],
            'editorial_status' => 'published', 'is_published' => true,
        ])->save();
        Http::fake(['*' => Http::response($this->png())]);
        $ocr = $this->mock(ThumbnailTextDetector::class);
        $ocr->shouldReceive('containsUpstox')->once()->ordered()->andThrow(new \RuntimeException('OCR unavailable'));
        $ocr->shouldReceive('containsUpstox')->once()->ordered()->andReturn(false);
        $this->artisan('market:check-news-thumbnails')->assertFailed();
        $this->assertSame('pending', $news->fresh()->thumbnail_check);
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->artisan('market:check-news-thumbnails')->assertSuccessful();
        $this->assertTrue(MarketNews::published()->whereKey($news->id)->exists());
    }

    private function draft(string $title): MarketNews
    {
        return MarketNews::create([
            'title' => $title, 'summary' => 'Verified company results.',
            'original_title' => $title, 'original_summary' => 'Source summary.',
            'editorial_status' => MarketNews::STATUS_READY, 'rewritten_at' => now(),
        ]);
    }

    public function test_real_ocr_reads_a_corner_wordmark_and_accepts_an_unrelated_caption(): void
    {
        $extraDirs = PHP_OS_FAMILY === 'Windows' ? [getenv('ProgramFiles').'/Tesseract-OCR'] : [];
        if (! extension_loaded('gd') || (! config('market_data.thumbnail_tesseract')
            && ! (new ExecutableFinder())->find('tesseract', null, $extraDirs))) {
            $this->markTestSkipped('The pixel-level integration test requires Tesseract and GD.');
        }
        foreach (['Upstox' => true, 'UPSTOX' => true, 'Market' => false] as $caption => $expected) {
            $image = imagecreatetruecolor(320, 180);
            imagefill($image, 0, 0, imagecolorallocate($image, 25, 31, 46));
            imagestring($image, 5, 10, 152, $caption, imagecolorallocate($image, 248, 250, 252));
            ob_start();
            imagepng(imagescale($image, 640, 360));
            $this->assertSame($expected, app(ThumbnailTextDetector::class)->containsUpstox(ob_get_clean()), $caption);
        }
    }

    private function png(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    }
}
