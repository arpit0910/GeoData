<?php

namespace Tests\Feature;

use App\Models\Equity;
use App\Models\EquityPrice;
use App\Models\MarketNews;
use App\Models\StockNudge;
use App\Models\Index as MarketIndex;
use App\Models\IndexPrice;
use App\Models\IndexQuote;
use App\Http\Controllers\Api\MfApiController;
use App\Services\EquityQuoteService;
use App\Services\MutualFundDetailsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class MarketPagesTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function all_public_market_sections_load_independently(): void
    {
        foreach ([
            '/market',
            '/market/stocks',
            '/market/indices',
            '/market/mutual-funds',
            '/market/mutual-funds/details',
            '/market/news',
            '/market/nudges',
            '/market/fundamentals',
            '/market/corporate-actions',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    /** @test */
    public function indices_are_sorted_without_a_database_order_by(): void
    {
        foreach ([['Z_INDEX', 'Zulu Index'], ['A_INDEX', 'Alpha Index']] as [$code, $name]) {
            MarketIndex::create([
                'index_code' => $code,
                'index_name' => $name,
                'exchange' => 'NSE',
                'category' => 'Broad Market',
            ]);
            IndexQuote::create([
                'index_code' => $code,
                'price' => 100,
                'previous_close' => 99,
                'change' => 1,
                'change_percent' => 1.01,
                'quoted_at' => now()->utc(),
                'fetched_at' => now()->utc(),
            ]);
        }

        $queries = [];
        DB::listen(function ($query) use (&$queries): void {
            $queries[] = strtolower($query->sql);
        });

        $response = $this->get(route('market.indices'))->assertOk();

        $response->assertSeeInOrder(['Alpha Index', 'Zulu Index']);
        $this->assertFalse(collect($queries)->contains(
            fn (string $sql) => str_contains($sql, 'order by')
                && (str_contains($sql, 'index_name') || str_contains($sql, 'category'))
        ));
    }

    /** @test */
    public function market_overview_displays_live_first_index_prices_without_a_compare_page(): void
    {
        $nifty = MarketIndex::create([
            'index_code' => 'NIFTY_50',
            'index_name' => 'Nifty 50',
            'exchange' => 'NSE',
        ]);
        IndexPrice::create([
            'index_code' => $nifty->index_code,
            'traded_date' => now('Asia/Kolkata')->subDay()->toDateString(),
            'close' => 25000,
            'prev_close' => 24900,
            'change_percent' => 0.4,
        ]);
        IndexQuote::create([
            'index_code' => $nifty->index_code,
            'price' => 25125.5,
            'previous_close' => 25000,
            'change' => 125.5,
            'change_percent' => 0.502,
            'quoted_at' => now()->utc(),
            'fetched_at' => now()->utc(),
        ]);

        $sensex = MarketIndex::create([
            'index_code' => 'BSE_SENSEX',
            'index_name' => 'S&P BSE SENSEX',
            'exchange' => 'BSE',
        ]);
        IndexPrice::create([
            'index_code' => $sensex->index_code,
            'traded_date' => now('Asia/Kolkata')->subDay()->toDateString(),
            'close' => 81000,
            'prev_close' => 80000,
            'change_percent' => 1.25,
        ]);
        IndexQuote::create([
            'index_code' => $sensex->index_code,
            'price' => 81000,
            'previous_close' => 80000,
            'change' => 1000,
            'change_percent' => 1.25,
            'quoted_at' => now()->utc(),
            'fetched_at' => now()->utc(),
        ]);

        $nifty500 = MarketIndex::create([
            'index_code' => 'NIFTY_500',
            'index_name' => 'Nifty 500',
            'exchange' => 'NSE',
        ]);
        IndexQuote::create([
            'index_code' => $nifty500->index_code,
            'price' => 23000,
            'previous_close' => 22900,
            'change' => 100,
            'change_percent' => 0.437,
            'quoted_at' => now()->utc(),
            'fetched_at' => now()->utc(),
        ]);

        Cache::forget('website.market.overview-indices.v1');
        $this->get('/market')
            ->assertOk()
            ->assertSee('Market indices')
            ->assertSee('Nifty 50')
            ->assertSee('25,125.50')
            ->assertSee('Live')
            ->assertSee('Growth signal')
            ->assertSee(route('market.indices.show', 'NIFTY_50'), false)
            ->assertSee('S&amp;P BSE SENSEX', false)
            ->assertSee('81,000.00')
            ->assertDontSee('Nifty 500')
            ->assertDontSee('EOD')
            ->assertDontSee('Stock vs index');

        $this->get(route('market.indices'))
            ->assertOk()
            ->assertSee('Nifty 50')
            ->assertSee('Growth signal')
            ->assertSee('Live')
            ->assertSee('IST')
            ->assertSee(route('market.indices'), false);

        $this->get(route('market.indices.show', $nifty))
            ->assertOk()
            ->assertSee('Nifty 50')
            ->assertSee('Growth signal')
            ->assertSee('Recent performance');

        $sensex->quote()->update([
            'price' => 79500,
            'previous_close' => 80000,
            'change' => -500,
            'change_percent' => -0.625,
            'quoted_at' => now()->utc(),
            'fetched_at' => now()->utc(),
        ]);
        $this->get(route('market.indices', ['signal' => 'fall']))
            ->assertOk()
            ->assertSee('S&amp;P BSE SENSEX', false)
            ->assertSee('Fall signal')
            ->assertDontSee('Nifty 50');

        $this->get('/market/compare')->assertNotFound();
    }

    /** @test */
    public function nudges_page_lists_and_filters_market_signals(): void
    {
        $equity = Equity::create([
            'isin' => 'INE000A01001',
            'company_name' => 'Nudge Example Limited',
            'nse_symbol' => 'NUDGE',
            'sector' => 'Technology',
            'market_cap_category' => 'Large Cap',
            'series' => 'EQ',
            'is_active' => true,
        ]);

        $otherEquity = Equity::create([
            'isin' => 'INE000A01002',
            'company_name' => 'Other Nudge Limited',
            'nse_symbol' => 'OTHER',
            'sector' => 'Healthcare',
            'market_cap_category' => 'Mid Cap',
            'series' => 'EQ',
            'is_active' => true,
        ]);

        foreach ([
            ['equity' => $equity, 'rule' => 'daily_gain', 'title' => 'Growth signal', 'fingerprint' => str_repeat('a', 64)],
            ['equity' => $otherEquity, 'rule' => 'daily_drop', 'title' => 'Fall signal', 'fingerprint' => str_repeat('b', 64)],
        ] as $signal) {
            StockNudge::create([
                'equity_id' => $signal['equity']->id,
                'isin' => $signal['equity']->isin,
                'exchange' => 'NSE',
                'type' => 'price',
                'rule' => $signal['rule'],
                'title' => $signal['title'],
                'fingerprint' => $signal['fingerprint'],
                'severity' => 'info',
                'message' => 'A market movement was detected.',
                'observed_price' => 125.50,
                'trading_date' => now('Asia/Kolkata')->toDateString(),
                'observed_at' => now(),
            ]);
        }

        StockNudge::create([
            'equity_id' => $equity->id,
            'isin' => $equity->isin,
            'exchange' => 'NSE',
            'type' => 'price',
            'rule' => 'daily_gain',
            'title' => 'Yesterday growth signal',
            'fingerprint' => str_repeat('c', 64),
            'severity' => 'info',
            'message' => 'This signal must not appear on the public page.',
            'observed_price' => 120,
            'trading_date' => now('Asia/Kolkata')->subDay()->toDateString(),
            'observed_at' => now()->subDay(),
        ]);

        $this->get(route('market.nudges'))
            ->assertOk()
            ->assertSee('Growth signal')
            ->assertSee('Fall signal')
            ->assertSee('Nudge Example Limited')
            ->assertSee('Technology')
            ->assertSee('Large Cap')
            ->assertDontSee('Yesterday growth signal');

        $this->get(route('market.nudges', ['category' => 'growth']))
            ->assertOk()
            ->assertSee('Growth signal')
            ->assertDontSee('Fall signal');

        $this->get(route('market.nudges', ['sector' => 'Technology', 'stock_category' => 'Large Cap']))
            ->assertOk()
            ->assertSee('Growth signal')
            ->assertDontSee('Fall signal');
    }

    /** @test */
    public function stock_change_uses_the_previous_close_from_the_same_live_quote(): void
    {
        $equity = Equity::create([
            'isin' => 'INE000A01001',
            'company_name' => 'Quote Match Limited',
            'nse_symbol' => 'QUOTEMATCH',
            'series' => 'EQ',
            'is_active' => true,
        ]);
        EquityPrice::create([
            'equity_id' => $equity->id,
            'isin' => $equity->isin,
            'traded_date' => now('Asia/Kolkata')->subDay()->toDateString(),
            'nse_close' => 55,
            'nse_prev_close' => 50,
            'nse_high' => 60,
            'nse_low' => 45,
            'nse_volume' => 500,
        ]);
        app(EquityQuoteService::class)->store($equity->isin, 'NSE', [
            'symbol' => 'QUOTEMATCH',
            'price' => 110,
            'previous_close' => 100,
            'd' => 10,
            'dp' => 10,
            'volume' => 1000,
            'quoted_at' => now()->utc()->toIso8601String(),
            'fetched_at' => now()->utc()->toIso8601String(),
            'source' => 'live',
            'market_data' => ['volume' => 1000],
        ]);

        $this->get('/market/stocks')
            ->assertOk()
            ->assertSee('QUOTEMATCH')
            ->assertSee('+10.00%')
            ->assertSee('1,000')
            ->assertSee('60.00')
            ->assertSee(now('Asia/Kolkata')->subDay()->format('d M'));
    }

    /** @test */
    public function stock_filters_can_be_combined_and_are_exposed_on_the_page(): void
    {
        Equity::create([
            'isin' => 'INE000A01011',
            'company_name' => 'Alpha Technology Limited',
            'nse_symbol' => 'ALPHATECH',
            'sector' => 'Technology',
            'market_cap_category' => 'Large Cap',
            'series' => 'EQ',
            'is_active' => true,
        ]);
        Equity::create([
            'isin' => 'INE000A01012',
            'company_name' => 'Beta Finance Limited',
            'bse_symbol' => 'BETAFIN',
            'sector' => 'Financial Services',
            'market_cap_category' => 'Mid Cap',
            'series' => 'EQ',
            'is_active' => true,
        ]);

        $this->get(route('market.stocks', [
            'filter' => 'nse',
            'sector' => 'Technology',
            'stock_category' => 'Large Cap',
            'sort' => 'name_asc',
        ]))
            ->assertOk()
            ->assertSee('Alpha Technology Limited')
            ->assertDontSee('Beta Finance Limited')
            ->assertSee('name="filter"', false)
            ->assertSee('name="sector"', false)
            ->assertSee('name="stock_category"', false)
            ->assertSee('market-mobile-cards', false)
            ->assertSee('data-label="Latest price"', false);
    }

    /** @test */
    public function bse_only_stocks_with_bse_series_are_displayed_with_bse_data(): void
    {
        $bseEquity = Equity::create([
            'isin' => 'INE685Z01033',
            'company_name' => 'Rajnish Wellness Limited',
            'nse_symbol' => null,
            'bse_symbol' => 'RAJNISH',
            'series' => 'B',
            'is_active' => true,
        ]);

        \App\Models\EquityPrice::create([
            'equity_id' => $bseEquity->id,
            'isin' => $bseEquity->isin,
            'traded_date' => now()->subDay()->toDateString(),
            'nse_close' => 0,
            'bse_close' => 45.50,
            'bse_prev_close' => 42.00,
            'bse_high' => 46.00,
            'bse_low' => 41.50,
            'bse_volume' => 12500,
        ]);

        $this->get(route('market.stocks', ['filter' => 'bse']))
            ->assertOk()
            ->assertSee('RAJNISH')
            ->assertSee('Rajnish Wellness Limited')
            ->assertSee('BSE')
            ->assertSee('45.50')
            ->assertSee('12,500');

        $this->get(route('market.stocks', ['instrument_type' => 'bonds']))
            ->assertOk()
            ->assertDontSee('Rajnish Wellness Limited');
    }

    /** @test */
    public function market_data_endpoint_returns_live_sensex_and_nifty_indices_for_polling(): void
    {
        \App\Models\Index::create([
            'index_code' => 'NIFTY_50',
            'index_name' => 'NIFTY 50',
            'exchange' => 'NSE',
        ]);
        \App\Models\IndexQuote::create([
            'index_code' => 'NIFTY_50',
            'price' => 24500.25,
            'previous_close' => 24250.00,
            'change' => 250.25,
            'change_percent' => 1.03,
            'quoted_at' => now('UTC'),
            'fetched_at' => now('UTC'),
        ]);
        \App\Models\Index::create([
            'index_code' => 'BSE_SENSEX',
            'index_name' => 'BSE SENSEX',
            'exchange' => 'BSE',
        ]);
        \App\Models\IndexQuote::create([
            'index_code' => 'BSE_SENSEX',
            'price' => 81250.50,
            'previous_close' => 80500.00,
            'change' => 750.50,
            'change_percent' => 0.93,
            'quoted_at' => now('UTC'),
            'fetched_at' => now('UTC'),
        ]);

        $this->getJson(route('market.data', ['section' => 'indices', 'index_code' => 'BSE_SENSEX']))
            ->assertOk()
            ->assertJsonPath('data.0.index_code', 'BSE_SENSEX')
            ->assertJsonPath('data.0.price', 81250.5)
            ->assertJsonPath('data.0.net_change', 750.5)
            ->assertJsonPath('data.0.change_percent', 0.93);
    }

    /** @test */
    public function mutual_fund_filters_and_sorting_work_together(): void
    {
        foreach ([
            ['isin' => 'INF000000011', 'scheme_code' => '11', 'scheme_name' => 'Alpha Growth Fund', 'amc_name' => 'Alpha AMC', 'category' => 'Equity'],
            ['isin' => 'INF000000012', 'scheme_code' => '12', 'scheme_name' => 'Zeta Growth Fund', 'amc_name' => 'Alpha AMC', 'category' => 'Equity'],
            ['isin' => 'INF000000013', 'scheme_code' => '13', 'scheme_name' => 'Beta Debt Fund', 'amc_name' => 'Beta AMC', 'category' => 'Debt'],
        ] as $fund) {
            DB::table('mutual_funds')->insert($fund + [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->get(route('market.mutual-funds', [
            'category' => 'Equity',
            'amc' => 'Alpha AMC',
            'sort' => 'name_desc',
        ]))
            ->assertOk()
            ->assertSeeInOrder(['Zeta Growth Fund', 'Alpha Growth Fund'])
            ->assertDontSee('Beta Debt Fund')
            ->assertSee('name="amc"', false)
            ->assertSee('name="sort"', false);
    }

    /** @test */
    public function mutual_fund_details_can_be_researched_by_isin(): void
    {
        $fundId = DB::table('mutual_funds')->insertGetId([
            'isin' => 'INF000000001',
            'isin_reinvest' => 'INF000000002',
            'scheme_code' => '123456',
            'scheme_name' => 'Example Direct Growth Fund',
            'amc_name' => 'Example Mutual Fund',
            'category' => 'Equity',
            'type' => 'Direct - Growth',
            'is_active' => true,
            'upstox_metadata' => json_encode([
                'instrument_key' => 'INF000000001',
                'purchase_allowed' => true,
                'minimum_purchase_amount' => 500,
                'plan' => 'Direct',
            ], JSON_THROW_ON_ERROR),
            'upstox_synced_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('mutual_fund_prices')->insert([
            'mf_id' => $fundId,
            'isin' => 'INF000000001',
            'nav_date' => '2026-10-10',
            'nav' => 20,
            'chg_1y' => 12.5,
            'val_1y' => 17.7778,
        ]);

        $response = $this->get(route('market.mutual-funds.details', ['isin' => 'inf000000001']));
        $response
            ->assertOk()
            ->assertSee('Example Direct Growth Fund')
            ->assertSee('Example Mutual Fund')
            ->assertSee('12.50%')
            ->assertSee('Minimum Purchase Amount')
            ->assertSee('Reinvestment ISIN')
            ->assertSee('market-table-compact', false)
            ->assertDontSee('Scheme holdings')
            ->assertDontSee('Sector allocation')
            ->assertDontSee('Upstox');
        $this->assertStringNotContainsStringIgnoringCase('upstox', $response->getContent());

        $this->get(route('market.mutual-funds.details', ['isin' => 'inf000000002']))
            ->assertOk()
            ->assertSee('Example Direct Growth Fund')
            ->assertSee('Matched by reinvestment ISIN')
            ->assertSee('20.0000');

        $details = app(MutualFundDetailsService::class)->find('INF000000001');
        $this->assertSame(20.0, $details['latest_nav']);
        $this->assertSame(12.5, $details['returns']['1y']['return_pct']);
        $this->assertTrue($details['transaction_details']['purchase_allowed']);
        $this->assertFalse($details['holdings']['available']);

        $reinvestmentDetails = app(MutualFundDetailsService::class)->find('INF000000002');
        $this->assertSame('INF000000001', $reinvestmentDetails['isin']);
        $this->assertSame('INF000000002', $reinvestmentDetails['requested_isin']);
        $this->assertSame(20.0, $reinvestmentDetails['latest_nav']);

        $apiResponse = app(MfApiController::class)->details(
            Request::create('/api/v1/mf/details/inf000000001'),
            'inf000000001',
            app(MutualFundDetailsService::class)
        );
        $apiPayload = json_decode($apiResponse->getContent(), true, 512, JSON_THROW_ON_ERROR);
        $this->assertTrue($apiPayload['success']);
        $this->assertSame('INF000000001', $apiPayload['data']['isin']);
        $this->assertSame(500, $apiPayload['data']['transaction_details']['minimum_purchase_amount']);
    }

    /** @test */
    public function mutual_fund_details_reject_an_invalid_isin(): void
    {
        $this->get(route('market.mutual-funds.details', ['isin' => 'invalid']))
            ->assertOk()
            ->assertSee('Enter a valid 12-character ISIN.');
    }

    /** @test */
    public function news_listing_shows_a_preview_and_links_to_a_published_detail_page(): void
    {
        $summary = str_repeat('Verified market information provides context for investors and readers. ', 8).
            'FULL_ARTICLE_END_MARKER';
        $published = MarketNews::create([
            'title' => 'Published company update with complete verified details',
            'summary' => $summary,
            'symbol' => 'NEWSCO',
            'editorial_status' => MarketNews::STATUS_PUBLISHED,
            'is_published' => true,
            'published_at' => now(),
        ]);
        $private = MarketNews::create([
            'title' => 'Private pending company update',
            'summary' => 'This story is not available publicly.',
            'editorial_status' => MarketNews::STATUS_PENDING,
            'is_published' => false,
            'published_at' => now(),
        ]);

        $this->get(route('market.news'))
            ->assertOk()
            ->assertSee('Published company update with complete verified details')
            ->assertSee('View details')
            ->assertSee(route('market.news.show', $published), false)
            ->assertDontSee('FULL_ARTICLE_END_MARKER')
            ->assertDontSee('Private pending company update');

        cache()->forget('website.market.overview');
        $this->get(route('market.index'))
            ->assertOk()
            ->assertSee('Published company update with complete verified details')
            ->assertSee('View details')
            ->assertSee(route('market.news.show', $published), false)
            ->assertDontSee('FULL_ARTICLE_END_MARKER')
            ->assertDontSee('Private pending company update');

        $this->get(route('market.news.show', $published))
            ->assertOk()
            ->assertSee('FULL_ARTICLE_END_MARKER')
            ->assertSee('Back to market news');

        $this->get(route('market.news.show', $private))->assertNotFound();
    }
}
