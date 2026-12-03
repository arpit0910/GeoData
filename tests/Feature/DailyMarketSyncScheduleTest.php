<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class DailyMarketSyncScheduleTest extends TestCase
{
    public function test_daily_price_jobs_always_include_return_enrichment(): void
    {
        Artisan::call('schedule:list', ['--timezone' => 'Asia/Kolkata']);
        $schedule = Artisan::output();

        $this->assertStringContainsString('equities:sync --force', $schedule);
        $this->assertStringContainsString('indices:sync --force', $schedule);
        $this->assertStringContainsString('market:sync-upstox-index-quotes --mode=full --snapshot-eod', $schedule);
        $this->assertStringContainsString('market:sync-upstox-index-quotes --quoted-only', $schedule);
        $this->assertStringContainsString('market:sync-upstox-index-quotes --catalog-only', $schedule);
        $this->assertSame(3, substr_count($schedule, 'market:sync-upstox-index-quotes'));
        $this->assertStringContainsString('stock-nudges:generate market', $schedule);
        $this->assertSame('15 9,12,15 * * *', config('stock_nudges.market_schedule'));
        $this->assertSame(1, substr_count($schedule, 'mf:sync-and-calculate'));
        $this->assertSame(1, substr_count($schedule, 'market:sync-daily-masters'));
        $this->assertStringNotContainsString('sync:mf-daily --force --skip-returns', $schedule);
        $this->assertStringContainsString('market:sync-upstox-news --batch-size=30 --all --delay=250', $schedule);
        $this->assertSame(1, substr_count($schedule, 'market:sync-upstox-news --batch-size=30 --all --delay=250'));
        $this->assertStringContainsString('market:sync-upstox-insights', $schedule);
        $this->assertStringContainsString('market:sync-upstox-insights --only=ipos', $schedule);
        $this->assertStringContainsString('market:sync-upstox-insights --only=activity', $schedule);
        $events = app(\Illuminate\Console\Scheduling\Schedule::class)->events();
        $activity = collect($events)->first(fn ($event) => str_contains($event->command, '--only=activity'));
        $this->assertNotNull($activity);
        $this->assertSame('30 20 * * *', $activity->expression);
        $this->assertSame('Asia/Kolkata', $activity->timezone);
        $this->assertStringNotContainsString('equities:sync-upstox-instruments', $schedule);
        $this->assertStringNotContainsString('mf:sync-upstox-daily', $schedule);
        $this->assertStringNotContainsString('amcs:sync-icons', $schedule);
        $this->assertStringNotContainsString('equities:sync-icons', $schedule);
        $this->assertStringContainsString('market:rewrite-news --limit=20 --retry', $schedule);
    }
}
