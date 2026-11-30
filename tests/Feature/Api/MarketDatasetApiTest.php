<?php

namespace Tests\Feature\Api;

use App\Models\CompanyFundamental;
use App\Models\Equity;
use App\Models\EquityPrice;
use App\Models\GlobalInstrument;
use App\Models\InstitutionalActivity;
use App\Models\Ipo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketDatasetApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
    }

    public function test_global_instruments_are_paginated_without_internal_provider_data(): void
    {
        GlobalInstrument::create([
            'instrument_key' => 'INTERNAL|TEST',
            'segment' => 'GLOBAL',
            'name' => 'Test Global Index',
            'exchange' => 'GLOBAL',
            'country' => 'India',
            'instrument_type' => 'INDEX',
            'trading_symbol' => 'TESTINDEX',
            'is_active' => true,
            'provider_payload' => ['provider' => 'internal'],
            'synced_at' => now(),
        ]);

        $response = $this->getJson('/api/v1/market/global-instruments?country=India');

        $response->assertOk()
            ->assertJsonPath('data.0.name', 'Test Global Index')
            ->assertJsonPath('pagination.total', 1)
            ->assertJsonMissingPath('data.0.instrument_key')
            ->assertJsonMissingPath('data.0.provider_payload');
    }

    public function test_complete_fundamentals_support_filters_and_sanitize_internal_fields(): void
    {
        $equity = Equity::create([
            'isin' => 'INE002A01018',
            'company_name' => 'Reliance Industries Limited',
            'nse_symbol' => 'RELIANCE',
            'series' => 'EQ',
            'is_active' => true,
        ]);
        CompanyFundamental::create([
            'equity_id' => $equity->id,
            'isin' => $equity->isin,
            'dataset' => 'profile',
            'statement_type' => 'not_applicable',
            'time_period' => 'not_applicable',
            'payload' => [
                'company_name' => 'Reliance Industries Limited',
                'instrument_key' => 'NSE_EQ|internal',
                'provider' => 'Upstox',
                'description' => 'Sourced through Upstox infrastructure',
            ],
            'synced_at' => now(),
        ]);

        $response = $this->getJson('/api/v1/market/company-fundamentals/INE002A01018?dataset=profile');

        $response->assertOk()
            ->assertJsonPath('company.nse_symbol', 'RELIANCE')
            ->assertJsonPath('data.0.dataset', 'profile')
            ->assertJsonPath('data.0.payload.company_name', 'Reliance Industries Limited')
            ->assertJsonMissingPath('data.0.payload.instrument_key')
            ->assertJsonMissingPath('data.0.payload.provider');
        $this->assertStringNotContainsStringIgnoringCase('upstox', $response->getContent());
    }

    public function test_fundamentals_reject_invalid_isin_and_dataset(): void
    {
        $this->getJson('/api/v1/market/company-fundamentals/bad')->assertStatus(422);
        $this->getJson('/api/v1/market/company-fundamentals/INE002A01018?dataset=unknown')->assertStatus(422);
    }

    public function test_ipo_list_and_details_are_available(): void
    {
        Ipo::create([
            'slug' => 'example-ipo',
            'symbol' => 'EXAMPLE',
            'name' => 'Example IPO',
            'status' => 'open',
            'issue_type' => 'regular',
            'minimum_price' => 100,
            'maximum_price' => 110,
            'total_subscription' => 2.5,
            'details' => [
                'daily_start_time' => '10:00:00',
                'daily_end_time' => '17:00:00',
                'face_value' => 10,
                'tick_size' => 1,
                'lot_size' => 100,
                'minimum_quantity' => 100,
                'cut_off_price' => 110,
                'listing_price' => 135.5,
                'listing_exchange' => 'NSE',
                'rhp_url' => 'https://example.com/rhp.pdf',
                'drhp_url' => 'https://example.com/drhp.pdf',
                'timeline' => ['listing_date' => '2026-10-26'],
                'registrar' => 'Example Registrar',
                'subscription' => ['qib' => 3.2, 'nii' => 2.1, 'retail' => 1.8],
            ],
            'synced_at' => now(),
        ]);

        $this->getJson('/api/v1/market/ipos?status=open')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'example-ipo')
            ->assertJsonPath('data.0.daily_start_time', '10:00:00')
            ->assertJsonPath('data.0.daily_end_time', '17:00:00')
            ->assertJsonPath('data.0.face_value', 10)
            ->assertJsonPath('data.0.tick_size', 1)
            ->assertJsonPath('data.0.lot_size', 100)
            ->assertJsonPath('data.0.minimum_quantity', 100)
            ->assertJsonPath('data.0.cut_off_price', 110)
            ->assertJsonPath('data.0.listing_price', 135.5)
            ->assertJsonPath('data.0.listing_exchange', 'NSE')
            ->assertJsonPath('data.0.listing_date', '2026-10-26')
            ->assertJsonPath('data.0.rhp_url', 'https://example.com/rhp.pdf')
            ->assertJsonPath('data.0.drhp_url', 'https://example.com/drhp.pdf')
            ->assertJsonPath('data.0.timeline.listing_date', '2026-10-26')
            ->assertJsonPath('data.0.registrar', 'Example Registrar')
            ->assertJsonPath('data.0.subscription.qib', 3.2)
            ->assertJsonPath('pagination.total', 1)
            ->assertJsonMissingPath('data.0.details');

        $this->getJson('/api/v1/market/ipos/example-ipo')
            ->assertOk()
            ->assertJsonPath('data.lot_size', 100)
            ->assertJsonPath('data.listing_date', '2026-10-26')
            ->assertJsonPath('data.details.lot_size', 100)
            ->assertJsonPath('data.details.timeline.listing_date', '2026-10-26')
            ->assertJsonMissingPath('data.details.stock_details');

        $this->getJson('/api/v1/market/ipos?status=invalid')->assertStatus(422);
    }

    public function test_listed_ipo_details_include_stock_details_without_daily_records(): void
    {
        $equity = Equity::create([
            'isin' => 'INE002A01018',
            'company_name' => 'Example Listed Limited',
            'short_name' => 'Example Listed',
            'nse_symbol' => 'EXLIST',
            'bse_symbol' => '500999',
            'sector' => 'Technology',
            'industry' => 'IT Services',
            'company_profile' => 'Example Listed Limited builds enterprise software.',
            'logo_url' => 'https://example.com/icons/exlist.svg',
            'market_cap' => 2500.5,
            'market_cap_category' => 'Small Cap',
            'face_value' => 10,
            'listing_date' => '2026-10-26',
            'market_lot' => 1,
            'is_active' => true,
        ]);

        EquityPrice::create([
            'equity_id' => $equity->id,
            'isin' => $equity->isin,
            'traded_date' => '2026-10-27',
            'nse_close' => 140.0,
            'nse_last' => 140.5,
            'nse_prev_close' => 135.0,
            'nse_chg_1d' => 3.7,
            'nse_chg_1m' => 12.4,
            'pe_ratio' => 22.5,
            'market_cap' => 2600.0,
        ]);

        Ipo::create([
            'slug' => 'example-listed-ipo',
            'symbol' => 'EXLIST',
            'name' => 'Example Listed IPO',
            'status' => 'listed',
            'isin' => 'INE002A01018',
            'issue_type' => 'regular',
            'details' => ['lot_size' => 100],
            'synced_at' => now(),
        ]);

        $this->getJson('/api/v1/market/ipos/example-listed-ipo')
            ->assertOk()
            ->assertJsonPath('data.details.lot_size', 100)
            ->assertJsonPath('data.details.stock_details.isin', 'INE002A01018')
            ->assertJsonPath('data.details.stock_details.about', 'Example Listed Limited builds enterprise software.')
            ->assertJsonPath('data.details.stock_details.icon', 'https://example.com/icons/exlist.svg')
            ->assertJsonPath('data.details.stock_details.market_cap', 2600)
            ->assertJsonPath('data.details.stock_details.latest_price.traded_date', '2026-10-27')
            ->assertJsonPath('data.details.stock_details.latest_price.nse_close', 140)
            ->assertJsonPath('data.details.stock_details.latest_price.pe_ratio', 22.5)
            ->assertJsonPath('data.details.stock_details.returns.nse.1d', 3.7)
            ->assertJsonPath('data.details.stock_details.returns.nse.1m', 12.4)
            ->assertJsonMissingPath('data.details.stock_details.price_history');
    }

    public function test_institutional_activity_supports_filters_and_calculates_net_amount(): void
    {
        InstitutionalActivity::create([
            'investor_type' => 'fii',
            'data_type' => 'NSE_EQ|CASH',
            'interval' => '1D',
            'activity_at' => '2026-10-16 00:00:00',
            'buy_amount' => 1500,
            'sell_amount' => 1200,
            'synced_at' => now(),
        ]);

        $this->getJson('/api/v1/market/institutional-activity?investor_type=fii&interval=1D')
            ->assertOk()
            ->assertJsonPath('data.0.investor_type', 'FII')
            ->assertJsonPath('data.0.net_amount', 300)
            ->assertJsonPath('pagination.total', 1);

        $this->getJson('/api/v1/market/institutional-activity?investor_type=invalid')->assertStatus(422);
        $this->getJson('/api/v1/market/institutional-activity?from=17-10-2026')->assertStatus(422);
    }
}
