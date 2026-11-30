<?php

namespace Tests\Feature\Admin;

use App\Models\Equity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquityAdminEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_update_all_equity_fields(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $equity = Equity::create([
            'isin' => 'INE002A01018',
            'company_name' => 'Example Corp',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('equities.edit', $equity))
            ->assertOk()
            ->assertSee('short_name')
            ->assertSee('company_profile')
            ->assertSee('nse_tick_size')
            ->assertSee('mtf_enabled')
            ->assertSee('intraday_leverage');

        $payload = [
            'company_name' => 'Example Corp Limited',
            'short_name' => 'Example',
            'security_type' => 'EQUITY',
            'company_profile' => 'Enterprise software company.',
            'nse_symbol' => 'EXMPL',
            'bse_symbol' => '500123',
            'series' => 'EQ',
            'status' => 'Active',
            'sector' => 'Technology',
            'industry' => 'IT Services',
            'basic_industry' => 'Software',
            'index_membership' => 'NIFTY_50, NIFTY_100',
            'company_website' => 'https://example.com',
            'logo_url' => 'https://example.com/logo.svg',
            'cin' => 'L12345MH2020PLC123456',
            'market_cap' => '15000.50',
            'market_cap_category' => 'Mid Cap',
            'face_value' => '10.00',
            'listing_date' => '2026-10-20',
            'market_lot' => 1,
            'qty_multiplier' => 1,
            'nse_tick_size' => 0.05,
            'bse_tick_size' => 0.01,
            'nse_freeze_quantity' => 100000,
            'bse_freeze_quantity' => 50000,
            'mtf_enabled' => '1',
            'mtf_bracket' => 5,
            'cas_eligible' => '0',
            'intraday_margin' => 20,
            'intraday_leverage' => 5,
            'is_active' => '1',
        ];

        $this->actingAs($admin)
            ->put(route('equities.update', $equity), $payload)
            ->assertRedirect(route('equities.index'));

        $fresh = $equity->fresh();
        $this->assertSame('Example Corp Limited', $fresh->company_name);
        $this->assertSame('Example', $fresh->short_name);
        $this->assertSame('EQUITY', $fresh->security_type);
        $this->assertSame('Enterprise software company.', $fresh->company_profile);
        $this->assertSame('EXMPL', $fresh->nse_symbol);
        $this->assertSame('500123', $fresh->bse_symbol);
        $this->assertSame('EQ', $fresh->series);
        $this->assertSame('Active', $fresh->status);
        $this->assertSame('Technology', $fresh->sector);
        $this->assertSame('IT Services', $fresh->industry);
        $this->assertSame('Software', $fresh->basic_industry);
        $this->assertSame(['NIFTY_50', 'NIFTY_100'], $fresh->index_membership);
        $this->assertSame('https://example.com', $fresh->company_website);
        $this->assertSame('https://example.com/logo.svg', $fresh->logo_url);
        $this->assertSame('L12345MH2020PLC123456', $fresh->cin);
        $this->assertSame('Mid Cap', $fresh->market_cap_category);
        $this->assertSame('2026-10-20', $fresh->listing_date?->format('Y-m-d'));
        $this->assertSame(1, $fresh->market_lot);
        $this->assertSame(0.05, $fresh->nse_tick_size);
        $this->assertSame(0.01, $fresh->bse_tick_size);
        $this->assertSame(100000.0, $fresh->nse_freeze_quantity);
        $this->assertSame(50000.0, $fresh->bse_freeze_quantity);
        $this->assertTrue($fresh->mtf_enabled);
        $this->assertSame(5.0, $fresh->mtf_bracket);
        $this->assertFalse($fresh->cas_eligible);
        $this->assertSame(20.0, $fresh->intraday_margin);
        $this->assertSame(5.0, $fresh->intraday_leverage);
        $this->assertTrue($fresh->is_active);
    }
}
