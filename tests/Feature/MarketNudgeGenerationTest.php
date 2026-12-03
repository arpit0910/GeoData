<?php

namespace Tests\Feature;

use App\Models\CorporateAction;
use App\Models\Equity;
use App\Models\EquityPrice;
use App\Models\ExchangeCalendarEvent;
use App\Models\InstitutionalActivity;
use App\Models\Ipo;
use App\Models\MarketNudge;
use App\Models\StockNudge;
use App\Services\StockNudgeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class MarketNudgeGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_ipo_lifecycle_corporate_action_calendar_and_institutional_nudges_are_generated(): void
    {
        $today = now('Asia/Kolkata')->toDateString();
        $tomorrow = now('Asia/Kolkata')->addDay()->toDateString();

        Ipo::create([
            'slug' => 'closing-ipo',
            'symbol' => 'CLOSE',
            'name' => 'Closing Today IPO',
            'status' => 'open',
            'minimum_price' => 100,
            'maximum_price' => 110,
            'bidding_start_date' => now('Asia/Kolkata')->subDays(2)->toDateString(),
            'bidding_end_date' => $today,
            'total_subscription' => 12.4,
            'synced_at' => now(),
        ]);

        Ipo::create([
            'slug' => 'upcoming-ipo',
            'symbol' => 'UPCM',
            'name' => 'Upcoming Tomorrow IPO',
            'status' => 'upcoming',
            'minimum_price' => 200,
            'maximum_price' => 210,
            'bidding_start_date' => $tomorrow,
            'bidding_end_date' => now('Asia/Kolkata')->addDays(3)->toDateString(),
            'synced_at' => now(),
        ]);

        Ipo::create([
            'slug' => 'listed-ipo',
            'symbol' => 'LSTD',
            'name' => 'Listed Debut IPO',
            'status' => 'listed',
            'maximum_price' => 100,
            'details' => ['listing_price' => 125, 'listing_date' => $today],
            'synced_at' => now(),
        ]);

        CorporateAction::create([
            'isin' => 'INE002A01018',
            'symbol' => 'RELIANCE',
            'company_name' => 'Reliance Industries Limited',
            'type' => 'DIVIDEND',
            'name' => 'Final Dividend',
            'expiry_date' => $tomorrow,
            'amount' => 10.0,
        ]);

        ExchangeCalendarEvent::create([
            'exchange' => 'NSE_BSE',
            'segment' => 'EQUITY',
            'event_date' => $tomorrow,
            'name' => 'Diwali Holiday',
            'event_type' => ExchangeCalendarEvent::TYPE_HOLIDAY,
            'source' => 'manual',
            'source_url' => 'https://example.com/calendar',
            'synced_at' => now(),
        ]);

        for ($day = 4; $day >= 0; $day--) {
            $activityAt = now('UTC')->subDays($day)->startOfDay();
            InstitutionalActivity::create([
                'investor_type' => 'fii',
                'data_type' => 'NSE_EQ|CASH',
                'interval' => '1D',
                'activity_at' => $activityAt,
                'buy_amount' => 2500,
                'sell_amount' => 1500,
                'synced_at' => now(),
            ]);
            InstitutionalActivity::create([
                'investor_type' => 'dii',
                'data_type' => 'NSE_EQ|CASH',
                'interval' => '1D',
                'activity_at' => $activityAt,
                'buy_amount' => 1000,
                'sell_amount' => 1800,
                'synced_at' => now(),
            ]);
        }

        $this->artisan('market:nudges:generate')->assertSuccessful();
        // Second run must be deduplicated
        $this->artisan('market:nudges:generate')->assertSuccessful();

        $this->assertTrue(MarketNudge::where('rule', 'ipo_open')->exists());
        $this->assertTrue(MarketNudge::where('rule', 'ipo_closing_today')->exists());
        $this->assertTrue(MarketNudge::where('rule', 'ipo_oversubscribed')->exists());
        $this->assertTrue(MarketNudge::where('rule', 'ipo_upcoming_tomorrow')->exists());
        $this->assertTrue(MarketNudge::where('rule', 'ipo_listed_debut')->exists());
        $this->assertTrue(MarketNudge::where('rule', 'dividend_upcoming')->exists());
        $this->assertTrue(MarketNudge::where('rule', 'market_holiday_tomorrow')->exists());
        $this->assertTrue(MarketNudge::where('rule', 'fii_buying_streak')->exists());
        $this->assertTrue(MarketNudge::where('rule', 'dii_selling_streak')->exists());
        $this->assertTrue(MarketNudge::where('rule', 'fii_dii_divergence')->exists());

        $this->withoutMiddleware()
            ->getJson('/api/v1/market/nudges?type=corporate_action')
            ->assertOk()
            ->assertJsonPath('data.0.type', 'corporate_action');

        $this->withoutMiddleware()
            ->getJson('/api/v1/market/nudges?type=calendar')
            ->assertOk()
            ->assertJsonPath('data.0.type', 'calendar');
    }

    public function test_stock_eod_generates_gap_and_nse_bse_spread_nudges(): void
    {
        $equity = Equity::create([
            'isin' => 'INE002A01018',
            'company_name' => 'Reliance Industries Limited',
            'nse_symbol' => 'RELIANCE',
            'bse_symbol' => '500325',
            'series' => 'EQ',
            'is_active' => true,
        ]);

        $date = Carbon::createFromFormat('Y-m-d', '2026-10-16', 'Asia/Kolkata');

        EquityPrice::create([
            'equity_id' => $equity->id,
            'isin' => $equity->isin,
            'traded_date' => $date->toDateString(),
            'nse_open' => 104.0,
            'nse_high' => 106.0,
            'nse_low' => 103.0,
            'nse_close' => 105.0,
            'nse_prev_close' => 100.0,
            'nse_volume' => 10000,
            'nse_gap_pct' => 4.0,
            'bse_close' => 102.5,
            'bse_volume' => 5000,
        ]);

        app(StockNudgeService::class)->generateEod($date);

        $this->assertTrue(StockNudge::where('rule', 'gap_up')->exists());
        $this->assertTrue(StockNudge::where('rule', 'nse_bse_spread')->exists());
    }

    public function test_market_open_and_close_nudges_include_benchmarks_and_breadth_on_trading_days(): void
    {
        $tradingDay = Carbon::create(2026, 12, 3, 9, 15, 0, 'Asia/Kolkata');

        \App\Models\Index::create(['index_code' => 'NIFTY_50', 'index_name' => 'NIFTY 50', 'exchange' => 'NSE']);
        \App\Models\IndexQuote::create([
            'index_code' => 'NIFTY_50',
            'price' => 24500.25,
            'previous_close' => 24350.00,
            'change_percent' => 0.62,
            'quoted_at' => $tradingDay->copy()->utc(),
            'fetched_at' => $tradingDay->copy()->utc(),
        ]);

        \App\Models\Index::create(['index_code' => 'BSE_SENSEX', 'index_name' => 'BSE SENSEX', 'exchange' => 'BSE']);
        \App\Models\IndexQuote::create([
            'index_code' => 'BSE_SENSEX',
            'price' => 81200.50,
            'previous_close' => 80800.00,
            'change_percent' => 0.50,
            'quoted_at' => $tradingDay->copy()->utc(),
            'fetched_at' => $tradingDay->copy()->utc(),
        ]);

        $service = app(\App\Services\MarketNudgeService::class);
        $this->assertSame(1, $service->generateMarketOpenNudge($tradingDay));
        $this->assertSame(0, $service->generateMarketOpenNudge($tradingDay));

        $closeTime = $tradingDay->copy()->setTime(15, 35);
        $this->assertSame(1, $service->generateMarketCloseNudge($closeTime));
        $this->assertSame(0, $service->generateMarketCloseNudge($closeTime));

        $this->assertTrue(MarketNudge::where('source', 'session')->where('rule', 'market_open')->exists());
        $this->assertTrue(MarketNudge::where('source', 'session')->where('rule', 'market_close')->exists());

        $this->withoutMiddleware()
            ->getJson('/api/v1/market/nudges?type=session')
            ->assertOk()
            ->assertJsonPath('data.0.type', 'session');

        // Weekends without a special session must not generate open/close nudges
        $sunday = Carbon::create(2026, 12, 6, 9, 15, 0, 'Asia/Kolkata');
        $this->assertSame(0, $service->generateMarketOpenNudge($sunday));
        $this->assertSame(0, $service->generateMarketCloseNudge($sunday));
    }
}
