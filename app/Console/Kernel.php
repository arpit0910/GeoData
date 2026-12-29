<?php

namespace App\Console;

use App\Services\CronExecutionLogger;
use App\Services\EquityTradingSession;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\File;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        $this->markScheduled($schedule->command('news:sync')->hourly()->timezone('UTC')
            ->runInBackground()->withoutOverlapping(120));
        $this->markScheduled($schedule->command('news:rewrite')->everyFiveMinutes()->timezone('UTC')
            ->runInBackground()->withoutOverlapping(30));
        $this->markScheduled($schedule->command('news:thumbnails --limit=2')->everyFifteenMinutes()->timezone('UTC')
            ->runInBackground()->withoutOverlapping(20));
        $this->markScheduled($schedule->command('market:generate-news-thumbnails --limit=2')->everyFifteenMinutes()->timezone('Asia/Kolkata')
            ->runInBackground()->withoutOverlapping(20));
        $this->markScheduled($schedule->command('market:sync-daily-masters')
            ->dailyAt('00:00')->timezone('Asia/Kolkata')
            ->runInBackground()->withoutOverlapping(1440));

        $this->markScheduled($schedule->command('currency:fetch-rates')
            ->dailyAt('20:30')->timezone('Asia/Kolkata')->withoutOverlapping(120));

        // The 18:00 quote snapshot already creates today's rows. Force the
        // bhavcopy pass to enrich those rows with full details and returns.
        $this->markScheduled($schedule->command('equities:sync --force')
            ->dailyAt('19:00')->timezone('Asia/Kolkata')->withoutOverlapping(120));

        $this->markScheduled($schedule->command('indices:sync --force')
            ->dailyAt('19:15')->timezone('Asia/Kolkata')->withoutOverlapping(120));

        $this->markScheduled($schedule->command('mf:sync-and-calculate')
            ->dailyAt('21:30')->timezone('Asia/Kolkata')->withoutOverlapping(180));

        // Upstox daily access tokens expire at 03:30 IST. Request the next
        // token automatically; the account holder approves it in Upstox.
        $this->markScheduled($schedule->command('market:ensure-upstox-token')
            ->hourly()->timezone('Asia/Kolkata')->withoutOverlapping(10)
            ->when(fn () => ! app(\App\Services\UpstoxTokenManager::class)->hasActiveToken()));

        // Repair any dates missed in the preceding two weeks. The command is
        // idempotent, so existing ISIN/date rows are updated without duplicates.
        $this->markScheduled($schedule->command('mf:backfill', [
            '--from' => now('Asia/Kolkata')->subDays(14)->toDateString(),
            '--to' => now('Asia/Kolkata')->subDay()->toDateString(),
        ])->dailyAt('06:45')->timezone('Asia/Kolkata')->withoutOverlapping(180));

        $this->markScheduled($schedule->command('equities:sync-fundamentals')
            ->dailyAt('20:00')->timezone('Asia/Kolkata')->withoutOverlapping(120));

        $this->markScheduled($schedule->command('market:sync-company-fundamentals --limit=25 --delay=250')
            ->dailyAt('02:00')->timezone('Asia/Kolkata')->withoutOverlapping(180));

        $this->markScheduled($schedule->command('market:sync-company-fundamentals --dataset=profile --missing-profile --limit=250 --delay=200')
            ->dailyAt('02:30')->timezone('Asia/Kolkata')->withoutOverlapping(180));

        $this->markScheduled($schedule->command('market:sync-upstox-insights --only=ipos')
            ->dailyAt('20:15')
            ->timezone('Asia/Kolkata')
            ->runInBackground()
            ->withoutOverlapping(180));

        // Institutional flows are published after the trading session. Keep
        // their run independent so IPO endpoint failures cannot block them.
        $this->markScheduled($schedule->command('market:sync-upstox-insights --only=activity')
            ->dailyAt('20:30')
            ->timezone('Asia/Kolkata')
            ->runInBackground()
            ->withoutOverlapping(120), 'market:sync-upstox-insights (FII/DII)');

        // Refresh previously validated indices first so unsupported index keys
        // cannot delay the one-minute live quote path.
        $this->markScheduled($schedule->command('market:sync-upstox-index-quotes --quoted-only')
            ->everyMinute()
            ->timezone('Asia/Kolkata')
            ->when(fn () => app(EquityTradingSession::class)->isOpen(now()))
            ->runInBackground()
            ->withoutOverlapping(2), 'market:sync-upstox-index-quotes (Live)');

        // Discover additional valid quotes while the exchanges are open.
        $this->markScheduled($schedule->command('market:sync-upstox-index-quotes --catalog-only')
            ->everyThirtyMinutes()
            ->timezone('Asia/Kolkata')
            ->when(fn () => app(EquityTradingSession::class)->isOpen(now(), '09:30', '15:00'))
            ->runInBackground()
            ->withoutOverlapping(25), 'market:sync-upstox-index-quotes (Catalog)');

        // 1. Equities / Stocks: Constantly synced every minute during active trading hours (09:15 to 15:30 IST)
        $this->markScheduled($schedule->command('market:sync-upstox-quotes --type=stocks --mode=ltp')
            ->everyMinute()
            ->timezone('Asia/Kolkata')
            ->when(fn () => app(EquityTradingSession::class)->isOpen(now()))
            ->runInBackground()
            ->withoutOverlapping(2));

        $this->markScheduled($schedule->command('market:sync-upstox-index-quotes --mode=full --snapshot-eod')
            ->dailyAt('18:05')
            ->timezone('Asia/Kolkata')
            ->runInBackground()
            ->withoutOverlapping(120), 'market:sync-upstox-index-quotes (EOD)');

        // Capture the final full quote as the day's EOD history. The snapshot
        // is idempotent on ISIN + date, so retries update instead of duplicate.
        $this->markScheduled($schedule->command('market:sync-upstox-quotes --type=stocks --mode=full --snapshot-eod')
            ->dailyAt('18:00')
            ->timezone('Asia/Kolkata')
            ->runInBackground()
            ->withoutOverlapping(120));

        $this->markScheduled($schedule->command('stock-nudges:generate market')
            ->cron(config('stock_nudges.market_schedule'))
            ->timezone('Asia/Kolkata')
            ->when(fn () => app(EquityTradingSession::class)->isOpen(now()))
            ->runInBackground()
            ->withoutOverlapping(10));

        $this->markScheduled($schedule->command('stock-nudges:generate eod')
            ->cron(config('stock_nudges.eod_schedule'))
            ->timezone('Asia/Kolkata')
            ->runInBackground()
            ->withoutOverlapping(60));

        $this->markScheduled($schedule->command('market:nudges:generate --type=open')
            ->dailyAt('09:15')
            ->timezone('Asia/Kolkata')
            ->runInBackground()
            ->withoutOverlapping(30));

        $this->markScheduled($schedule->command('market:nudges:generate --type=close')
            ->dailyAt('15:35')
            ->timezone('Asia/Kolkata')
            ->runInBackground()
            ->withoutOverlapping(30));

        $this->markScheduled($schedule->command('market:nudges:generate')
            ->dailyAt('20:45')
            ->timezone('Asia/Kolkata')
            ->runInBackground()
            ->withoutOverlapping(60));

        // 2. Bonds, Debentures & Fixed Income: Synced once daily after market closing.
        $this->markScheduled($schedule->command('market:sync-upstox-quotes --type=bonds --mode=ltp --once-daily')
            ->dailyAt('18:10')
            ->timezone('Asia/Kolkata')
            ->runInBackground()
            ->withoutOverlapping(120));

        $this->markScheduled($schedule->command('market:sync-upstox-news --batch-size=30 --all --delay=250')
            ->hourly()
            ->timezone('Asia/Kolkata')
            ->between('07:00', '23:00')
            ->runInBackground()
            ->withoutOverlapping(120)
            ->createMutexNameUsing('market-news-sync'), 'market:sync-upstox-news');

        $this->markScheduled($schedule->command('market:check-news-thumbnails')
            ->hourlyAt(20)->runInBackground()->withoutOverlapping());

        // Upstox exposes every corporate-action type through a per-ISIN endpoint.
        // A bounded hourly rotation avoids provider throttling while eventually
        // covering every active equity and prioritising never-checked companies.
        $this->markScheduled($schedule->command('market:sync-upstox-events --limit=500 --delay=200')
            ->hourly()
            ->timezone('Asia/Kolkata')
            ->runInBackground()
            ->withoutOverlapping(120));

        $this->markScheduled($schedule->command('market:rewrite-news --limit=20 --retry')
            ->cron('5,35 * * * *')
            ->timezone('Asia/Kolkata')
            ->between('07:00', '23:00')
            ->runInBackground()
            ->withoutOverlapping(30));

        $this->markScheduled($schedule->command('exchange-calendar:sync')
            ->dailyAt('06:00')->timezone('Asia/Kolkata')->withoutOverlapping(60));
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }

    private function markScheduled(Event $event, ?string $title = null): void
    {
        preg_match('/[\'\"]artisan[\'\"]\s+([^\s]+)/', $event->command, $matches);
        $command = $matches[1] ?? null;
        // Live quote runs must log an actionable failure when authorization
        // expires, rather than disappearing from the cron history.
        if (in_array($command, \App\Services\UpstoxTokenManager::DEPENDENT_COMMANDS, true)
            && ! in_array($command, ['market:sync-upstox-quotes', 'market:sync-upstox-index-quotes', 'market:sync-upstox-insights'], true)) {
            $event->when(fn () => app(\App\Services\UpstoxTokenManager::class)->hasActiveToken());
        }
        $definition = collect(config('cron_jobs.jobs', []))->firstWhere('command', $command);
        $logTitle = $title ?: ($definition['title'] ?? $command);
        $outputDirectory = storage_path('logs/cron-output');
        File::ensureDirectoryExists($outputDirectory);
        $outputPath = $outputDirectory.'/'.hash('sha256', (string) $logTitle).'.log';

        $event
            ->sendOutputTo($outputPath)
            ->before(function () use ($logTitle) {
                putenv('SETUGEO_CRON_SOURCE=scheduled');
                if ($logTitle) {
                    putenv("SETUGEO_CRON_TITLE={$logTitle}");
                }
            })
            ->after(function () use ($logTitle, $outputPath) {
                if ($logTitle && File::exists($outputPath)) {
                    app(CronExecutionLogger::class)->storeOutput($logTitle, File::get($outputPath));
                }
                putenv('SETUGEO_CRON_SOURCE');
                putenv('SETUGEO_CRON_TITLE');
            });
    }
}
