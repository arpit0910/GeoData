<?php

namespace Tests\Feature;

use App\Models\MarketNews;
use App\Models\User;
use App\Services\NvidiaNewsRewriter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMarketNewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_monitor_and_filter_market_news(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        MarketNews::create([
            'title' => 'Published market story',
            'original_title' => 'Published source story',
            'editorial_status' => MarketNews::STATUS_PUBLISHED,
            'is_published' => true,
            'published_at' => now(),
        ]);
        MarketNews::create([
            'title' => 'Failed market story',
            'original_title' => 'Failed source story',
            'editorial_status' => MarketNews::STATUS_FAILED,
            'is_published' => false,
            'rewrite_error' => 'Draft changed a numerical fact.',
            'published_at' => now()->subMinute(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.market-news.index', ['status' => 'failed']))
            ->assertOk()
            ->assertSee('Market News')
            ->assertSee('Failed source story')
            ->assertSee('Source title')
            ->assertSee('Regenerated title')
            ->assertSee('View Details')
            ->assertSee('Generate thumbnail')
            ->assertSee('Generating news content')
            ->assertSee('news-generation-bar')
            ->assertSee('Draft changed a numerical fact.')
            ->assertDontSee('Published market story');
    }

    public function test_admin_can_generate_ai_thumbnail_for_a_story_and_api_returns_it(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $news = MarketNews::create([
            'title' => 'Verified market update about a company expansion',
            'summary' => 'The company announced an expansion plan following its latest quarterly update.',
            'source_hash' => hash('sha256', 'company expansion'),
            'editorial_status' => MarketNews::STATUS_READY,
            'is_published' => false,
            'rewritten_at' => now(),
            'published_at' => now(),
        ]);
        $news->publishArticle($admin->id);
        Storage::fake('public');
        config([
            'services.nvidia.api_key' => 'fixture-key',
            'services.nvidia.image_endpoint' => 'https://ai.api.nvidia.test/v1/genai/black-forest-labs/flux-3-image-klein',
        ]);

        ob_start();
        $image = imagecreatetruecolor(640, 360);
        imagefill($image, 0, 0, imagecolorallocate($image, 22, 34, 48));
        imagejpeg($image, null, 82);
        imagedestroy($image);
        $jpeg = ob_get_clean();
        Http::fake(['*' => Http::response(['artifacts' => [[
            'finishReason' => 'SUCCESS', 'base64' => base64_encode($jpeg),
        ]]])]);
        $detector = $this->mock(\App\Services\ThumbnailTextDetector::class);
        $detector->shouldReceive('isAvailable')->once()->andReturn(true);
        $detector->shouldReceive('containsUpstox')->once()->with($jpeg)->andReturn(false);

        $this->actingAs($admin)
            ->post(route('admin.market-news.generate-thumbnail', $news))
            ->assertRedirect()
            ->assertSessionHas('success');

        $news->refresh();
        $this->assertTrue($news->thumbnail_is_ai_generated);
        $this->assertSame('ready', $news->thumbnail_generation_status);
        $this->assertNotNull($news->thumbnail_ai_generated_at);
        Storage::disk('public')->assertExists($news->getRawOriginal('thumbnail'));
        $thumbnailUrl = route('market.news.thumbnail', [
            'marketNews' => $news,
            'v' => pathinfo($news->getRawOriginal('thumbnail'), PATHINFO_FILENAME),
        ]);

        $this->getJson('/api/v1/market/news')
            ->assertOk()
            ->assertJsonPath('data.0.thumbnail', $thumbnailUrl)
            ->assertJsonPath('data.0.thumbnail_is_ai_generated', true);
        $this->get($thumbnailUrl)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        Http::assertSent(fn (Request $request) => $request->url() === 'https://ai.api.nvidia.test/v1/genai/black-forest-labs/flux-3-image-klein'
            && $request['width'] === 1280 && $request['height'] === 720);
    }

    public function test_background_thumbnail_command_processes_stories_queued_when_ready_for_publication(): void
    {
        $ready = MarketNews::create([
            'title' => 'Verified expansion update for a listed company',
            'summary' => 'The company outlined an expansion plan after its latest results.',
            'source_hash' => hash('sha256', 'expansion'),
            'editorial_status' => MarketNews::STATUS_READY,
            'thumbnail_generation_status' => 'pending',
            'published_at' => now(),
        ]);
        $pending = MarketNews::create([
            'title' => 'Pending source update',
            'summary' => 'This story has not reached review.',
            'source_hash' => hash('sha256', 'pending'),
            'editorial_status' => MarketNews::STATUS_PENDING,
            'thumbnail_generation_status' => 'pending',
            'published_at' => now()->subMinute(),
        ]);
        Storage::fake('public');
        config([
            'services.nvidia.api_key' => 'fixture-key',
            'services.nvidia.image_endpoint' => 'https://ai.api.nvidia.test/v1/genai/black-forest-labs/flux-3-image-klein',
        ]);
        ob_start();
        $image = imagecreatetruecolor(640, 360);
        imagefill($image, 0, 0, imagecolorallocate($image, 22, 34, 48));
        imagejpeg($image, null, 82);
        imagedestroy($image);
        $jpeg = ob_get_clean();
        Http::fake(['*' => Http::response(['artifacts' => [[
            'finishReason' => 'SUCCESS', 'base64' => base64_encode($jpeg),
        ]]])]);
        $detector = $this->mock(\App\Services\ThumbnailTextDetector::class);
        $detector->shouldReceive('isAvailable')->once()->andReturn(true);
        $detector->shouldReceive('containsUpstox')->once()->with($jpeg)->andReturn(false);

        $this->artisan('market:generate-news-thumbnails', ['--limit' => 2])->assertSuccessful();

        $this->assertTrue($ready->fresh()->thumbnail_is_ai_generated);
        $this->assertSame('ready', $ready->fresh()->thumbnail_generation_status);
        $this->assertFalse($pending->fresh()->thumbnail_is_ai_generated);
        $this->assertSame('pending', $pending->fresh()->thumbnail_generation_status);
        Http::assertSentCount(1);
    }

    public function test_admin_can_view_full_comparison_and_bulk_approve_ready_drafts(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $readyStories = collect([1, 2])->map(fn ($number) => MarketNews::create([
            'title' => "Regenerated headline {$number} with verified market details",
            'summary' => "Regenerated article {$number} with verified market details.",
            'original_title' => "Upstox source headline {$number}",
            'original_summary' => "Upstox source summary {$number}.",
            'original_content' => str_repeat("Full source article {$number}. ", 20),
            'editorial_status' => MarketNews::STATUS_READY,
            'is_published' => false,
            'rewritten_at' => now(),
            'published_at' => now(),
        ]));
        $pending = MarketNews::create([
            'title' => 'Pending source headline',
            'original_title' => 'Pending source headline',
            'editorial_status' => MarketNews::STATUS_PENDING,
            'is_published' => false,
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.market-news.show', $readyStories->first()))
            ->assertOk()
            ->assertSee('market data provider source headline 1')
            ->assertSee('Regenerated headline 1')
            ->assertSee('Extracted source article')
            ->assertSee('Generate AI thumbnail')
            ->assertSee('Approve & Publish', false);

        $this->post(route('admin.market-news.bulk-approve'), [
            'news_ids' => $readyStories->pluck('id')->push($pending->id)->all(),
        ])->assertRedirect()->assertSessionHas('success');

        foreach ($readyStories as $story) {
            $this->assertDatabaseHas('market_news', [
                'id' => $story->id,
                'editorial_status' => MarketNews::STATUS_PUBLISHED,
                'is_published' => true,
                'reviewed_by' => $admin->id,
            ]);
        }
        $this->assertDatabaseHas('market_news', [
            'id' => $pending->id,
            'editorial_status' => MarketNews::STATUS_PENDING,
            'is_published' => false,
        ]);
    }

    public function test_admin_can_regenerate_approve_and_unpublish_news(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $news = MarketNews::create([
            'title' => 'Original provider headline',
            'summary' => 'Original provider summary.',
            'original_title' => 'Original provider headline',
            'original_summary' => 'Original provider summary.',
            'editorial_status' => MarketNews::STATUS_PENDING,
            'is_published' => false,
            'published_at' => now(),
        ]);
        $rewriter = $this->mock(NvidiaNewsRewriter::class);
        $rewriter->shouldReceive('rewrite')->once()->andReturnUsing(function (MarketNews $item) {
            $item->forceFill([
                'title' => 'Regenerated market headline ready for administrator approval',
                'summary' => 'This regenerated article is ready for administrator approval.',
                'editorial_status' => MarketNews::STATUS_READY,
                'is_published' => false,
                'rewritten_at' => now(),
            ])->save();

            return ['title' => $item->title, 'summary' => $item->summary];
        });

        $this->actingAs($admin)
            ->post(route('admin.market-news.regenerate', $news))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertDatabaseHas('market_news', [
            'id' => $news->id,
            'editorial_status' => MarketNews::STATUS_READY,
            'is_published' => false,
        ]);

        $this->post(route('admin.market-news.approve', $news))
            ->assertRedirect()
            ->assertSessionHas('success');
        $news->refresh();
        $this->assertSame(MarketNews::STATUS_PUBLISHED, $news->editorial_status);
        $this->assertTrue($news->is_published);
        $this->assertSame($admin->id, (int) $news->reviewed_by);
        $this->assertNotNull($news->reviewed_at);
        $this->get('/market/news')->assertSee('Regenerated market headline');

        $this->post(route('admin.market-news.unpublish', $news))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertDatabaseHas('market_news', [
            'id' => $news->id,
            'editorial_status' => MarketNews::STATUS_READY,
            'is_published' => false,
        ]);
    }

    public function test_admin_can_select_and_generate_multiple_news_stories(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $stories = collect([1, 2])->map(fn ($number) => MarketNews::create([
            'title' => "Source headline {$number}",
            'summary' => "Source summary {$number}.",
            'original_title' => "Source headline {$number}",
            'original_summary' => "Source summary {$number}.",
            'editorial_status' => MarketNews::STATUS_PENDING,
            'is_published' => false,
            'published_at' => now(),
        ]));

        $rewriter = $this->mock(NvidiaNewsRewriter::class);
        $rewriter->shouldReceive('rewrite')->twice()->andReturnUsing(function (MarketNews $story) {
            $story->forceFill([
                'title' => "Verified generated headline for news story {$story->id}",
                'summary' => 'A detailed generated article that has completed the configured verification workflow.',
                'editorial_status' => MarketNews::STATUS_READY,
                'is_published' => false,
                'rewritten_at' => now(),
            ])->save();

            return ['title' => $story->title, 'summary' => $story->summary];
        });

        $this->actingAs($admin)
            ->get(route('admin.market-news.index'))
            ->assertOk()
            ->assertSee('Generate Selected')
            ->assertSee('select-all-news');

        $this->post(route('admin.market-news.bulk-regenerate'), [
            'news_ids' => $stories->pluck('id')->all(),
        ])->assertRedirect()->assertSessionHas('success');

        foreach ($stories as $story) {
            $this->assertDatabaseHas('market_news', [
                'id' => $story->id,
                'editorial_status' => MarketNews::STATUS_READY,
                'is_published' => false,
            ]);
        }
    }

    public function test_admin_can_generate_one_news_story_as_json_for_sequential_bulk_processing(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $news = MarketNews::create([
            'title' => 'Source headline',
            'original_title' => 'Source headline',
            'original_summary' => 'Source summary.',
            'editorial_status' => MarketNews::STATUS_PENDING,
            'is_published' => false,
            'published_at' => now(),
        ]);

        $rewriter = $this->mock(NvidiaNewsRewriter::class);
        $rewriter->shouldReceive('rewrite')->once()->andReturnUsing(function (MarketNews $story) {
            $story->forceFill([
                'title' => 'Verified generated headline for sequential processing',
                'summary' => 'A generated article that passed the verification workflow.',
                'editorial_status' => MarketNews::STATUS_READY,
                'rewritten_at' => now(),
            ])->save();

            return ['title' => $story->title, 'summary' => $story->summary];
        });

        $this->actingAs($admin)
            ->postJson(route('admin.market-news.regenerate', $news))
            ->assertOk()
            ->assertJsonPath('message', "News #{$news->id} was regenerated and is ready for approval.");
    }

    public function test_admin_can_publish_the_upstox_source_directly_when_generation_failed(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $news = MarketNews::create([
            'title' => 'Unusable generated title',
            'summary' => 'Unusable generated summary.',
            'original_title' => 'Upstox source title ready for direct publication',
            'original_summary' => 'The original Upstox summary can be published after an administrator reviews it.',
            'editorial_status' => MarketNews::STATUS_FAILED,
            'is_published' => false,
            'rewrite_error' => 'Generation provider unavailable.',
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.market-news.publish-source', $news))
            ->assertRedirect()
            ->assertSessionHas('success');

        $news->refresh();
        $this->assertSame(MarketNews::STATUS_PUBLISHED, $news->editorial_status);
        $this->assertTrue($news->is_published);
        $this->assertSame($news->original_title, $news->title);
        $this->assertSame($news->original_summary, $news->summary);
        $this->get(route('market.news'))->assertSee($news->original_title);
    }

    public function test_scheduled_retry_refetches_the_source_before_generating_again(): void
    {
        $news = MarketNews::create([
            'title' => 'Failed source title',
            'summary' => 'Failed source summary.',
            'original_title' => 'Failed source title',
            'original_summary' => 'Failed source summary.',
            'original_content' => 'Previously cached source content.',
            'source_fetched_at' => now(),
            'editorial_status' => MarketNews::STATUS_FAILED,
            'is_published' => false,
            'published_at' => now(),
        ]);

        $rewriter = $this->mock(NvidiaNewsRewriter::class);
        $rewriter->shouldReceive('rewrite')->once()->andReturnUsing(function (MarketNews $story) {
            $this->assertNull($story->fresh()->original_content);
            $story->forceFill([
                'title' => 'Generated retry title',
                'summary' => 'Generated retry article.',
                'editorial_status' => MarketNews::STATUS_READY,
                'rewritten_at' => now(),
            ])->save();

            return ['title' => $story->title, 'summary' => $story->summary];
        });

        $this->artisan('market:rewrite-news', ['--limit' => 20])
            ->assertSuccessful();

        $news->refresh();
        $this->assertSame(MarketNews::STATUS_PUBLISHED, $news->editorial_status);
        $this->assertTrue($news->is_published);
    }

    public function test_scheduled_rewrite_recovers_stale_processing_news(): void
    {
        config(['services.nvidia.processing_timeout_minutes' => 30]);
        $stale = MarketNews::create([
            'title' => 'Stale processing story',
            'summary' => 'Source summary.',
            'original_title' => 'Stale processing story',
            'original_summary' => 'Source summary.',
            'editorial_status' => MarketNews::STATUS_PROCESSING,
            'is_published' => false,
            'published_at' => now(),
        ]);
        $active = MarketNews::create([
            'title' => 'Active processing story',
            'summary' => 'Source summary.',
            'original_title' => 'Active processing story',
            'original_summary' => 'Source summary.',
            'editorial_status' => MarketNews::STATUS_PROCESSING,
            'is_published' => false,
            'published_at' => now(),
        ]);
        DB::table('market_news')->where('id', $stale->id)->update([
            'updated_at' => now()->subMinutes(31),
        ]);

        $rewriter = $this->mock(NvidiaNewsRewriter::class);
        $rewriter->shouldReceive('rewrite')->once()->withArgs(fn (MarketNews $story) => $story->is($stale))
            ->andReturnUsing(function (MarketNews $story) {
                $story->forceFill([
                    'editorial_status' => MarketNews::STATUS_READY,
                    'rewritten_at' => now(),
                ])->save();

                return ['title' => $story->title, 'summary' => $story->summary];
            });

        $this->artisan('market:rewrite-news', ['--retry' => true, '--limit' => 20])
            ->expectsOutputToContain('Recovered 1 stale processing story for retry.')
            ->assertSuccessful();

        $stale->refresh();
        $this->assertSame(MarketNews::STATUS_PUBLISHED, $stale->editorial_status);
        $this->assertTrue($stale->is_published);
        $this->assertSame(MarketNews::STATUS_PROCESSING, $active->fresh()->editorial_status);
    }

    public function test_scheduled_rewrite_publishes_an_existing_verified_draft_without_regenerating_it(): void
    {
        $news = MarketNews::create([
            'title' => 'Verified market story ready to publish automatically',
            'summary' => 'This verified market story has complete publishable content.',
            'original_title' => 'Source title',
            'original_summary' => 'Source summary.',
            'editorial_status' => MarketNews::STATUS_READY,
            'is_published' => false,
            'rewritten_at' => now(),
            'published_at' => now(),
        ]);

        $this->mock(NvidiaNewsRewriter::class)->shouldNotReceive('rewrite');

        $this->artisan('market:rewrite-news', ['--retry' => true, '--limit' => 20])
            ->expectsOutputToContain("Published verified news #{$news->id}.")
            ->assertSuccessful();

        $news->refresh();
        $this->assertSame(MarketNews::STATUS_PUBLISHED, $news->editorial_status);
        $this->assertTrue($news->is_published);
    }

    public function test_failed_batch_does_not_starve_later_stories(): void
    {
        $first = MarketNews::create([
            'title' => 'First failed story',
            'editorial_status' => MarketNews::STATUS_FAILED,
        ]);
        $second = MarketNews::create([
            'title' => 'Later failed story',
            'editorial_status' => MarketNews::STATUS_FAILED,
        ]);
        DB::table('market_news')->update(['updated_at' => now()->subHour()]);
        $attempted = [];
        $this->mock(NvidiaNewsRewriter::class)->shouldReceive('rewrite')->twice()
            ->andReturnUsing(function (MarketNews $story) use (&$attempted) {
                $attempted[] = $story->id;
                throw new \RuntimeException('Provider unavailable');
            });

        $this->artisan('market:rewrite-news', ['--limit' => 1])->assertFailed();
        $this->artisan('market:rewrite-news', ['--limit' => 1])->assertFailed();

        $this->assertSame([$first->id, $second->id], $attempted);
    }

    public function test_ready_stories_publish_before_pending_stories_use_provider_quota(): void
    {
        MarketNews::create([
            'title' => 'Pending story',
            'editorial_status' => MarketNews::STATUS_PENDING,
        ]);
        $ready = MarketNews::create([
            'title' => 'Verified story',
            'summary' => 'Verified content.',
            'editorial_status' => MarketNews::STATUS_READY,
            'rewritten_at' => now(),
        ]);
        $this->mock(NvidiaNewsRewriter::class)->shouldNotReceive('rewrite');

        $this->artisan('market:rewrite-news', ['--limit' => 1])->assertSuccessful();

        $this->assertSame(MarketNews::STATUS_PUBLISHED, $ready->fresh()->editorial_status);
    }

    public function test_non_admin_cannot_view_market_news_monitor(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get(route('admin.market-news.index'))
            ->assertRedirect('/');
    }
}
