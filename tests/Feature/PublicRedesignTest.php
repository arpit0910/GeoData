<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class PublicRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_links_solution_directory_and_samples_to_catalogue_and_pricing(): void
    {
        $page = $this->get('/')->assertOk()
            ->assertSeeInOrder(['id="network"', 'id="workflow"', 'id="solutions"', 'id="location"', 'id="banking"', 'id="markets"', 'id="vehicles"', 'id="rest-api"', 'id="pricing"'], false)
            ->assertSee(route('apis', ['workflow' => 'marketplace']).'#finder', false)
            ->assertSee(route('pricing').'#estimate', false)
            ->assertSee(route('solutions.show', 'rc-verification-challan').'#interest', false)
            ->assertSee('Coming soon');

        foreach (['pincode-address', 'banking-currency'] as $slug) {
            foreach (array_keys(config("public_examples.$slug.samples")) as $key) {
                $page->assertSee('data-key="'.$key.'"', false);
            }
        }
    }

    public function test_catalogue_examples_and_sales_selection(): void
    {
        $this->get('/apis')->assertOk()->assertSee('API finder')->assertSee('Coming soon');
        $this->get('/pricing')->assertOk()->assertSee('Plan calculator');
        foreach (config('api_directory') as $entries) {
            foreach ($entries as [$name,$path]) {
                if (!$path) continue;
                $url = '/api/v1/'.str_replace('{isin}', 'INF846K01WO1', $path);
                $route = app('router')->getRoutes()->match(Request::create($url));
                $this->assertContains('auth:sanctum',$route->middleware(),$name);
            }
        }
        $form = [
            'first-name'=>'Test','last-name'=>'Enquiry','email'=>'api@example.org',
            'subject'=>'Sales','message'=>'Please advise','topic'=>'Enterprise sales',
            'products'=>['banking-currency'],'use_case'=>'Payouts'
        ];
        $this->post('/contact',array_replace($form,['products'=>['invalid']]))->assertSessionHasErrors('products.0');
        $this->post('/contact',$form)->assertSessionHas('success');
        $this->assertDatabaseHas('website_queries',[
            'message'=>"Enterprise sales\nProducts: Banking & Currency\nUse case: Payouts\n\nPlease advise",
        ]);
    }

    public function test_explorer_uses_dated_index_samples_and_keeps_other_fields_private(): void
    {
        \Illuminate\Support\Facades\Cache::forget('public.explorer.v2.'.app()->environment());
        $this->mock(\App\Services\IndexService::class)
            ->shouldReceive('getSnapshot')->once()->with(null, ['NIFTY_50', 'NIFTY_BANK'])->andReturn(collect([
                ['code'=>'NIFTY_50', 'name'=>'Sample index', 'close'=>123, 'updated_at'=>'2026-01-01', 'internal'=>'omit'],
                ['code'=>'NIFTY_BANK', 'name'=>'Undated', 'close'=>456],
            ]));

        $data = app(\App\Services\PublicExplorer::class)->data();
        $stocks = $data['contracts']['Stocks'];
        $this->assertSame('indices/snapshot', $stocks['path']);
        $this->assertSame(['NIFTY_50'], array_keys($stocks['samples']));
        $this->assertArrayNotHasKey('internal', $stocks['samples']['NIFTY_50'][0]);
        $this->assertSame(123, $stocks['samples']['NIFTY_50'][0]['close']);
    }

    public function test_playground_uses_examples_of_existing_protected_routes(): void
    {
        $this->assertArrayNotHasKey('rc-verification-challan', config('public_examples'));
        foreach (config('public_examples') as $slug => $demo) {
            $this->get('/solutions/'.$slug)->assertOk()->assertSee('Example only')
                ->assertSee('data-lab="'.$slug.'"', false);
            foreach (array_keys($demo['samples']) as $param) {
                $url = '/api/v1/'.$demo['path'].rawurlencode((string) $param);
                $route = app('router')->getRoutes()->match(Request::create($url));
                $this->assertContains('auth:sanctum', $route->middleware());
                $this->assertContains('api.credits', $route->middleware());
                $this->assertStringContainsString('subscription:', implode(',', $route->middleware()));
            }
        }
    }

    public function test_legacy_landings_identify_the_canonical_homepage(): void
    {
        foreach (['landing-v1', 'landing-v2', 'landing-v3'] as $alias) {
            $this->get('/'.$alias)->assertOk()->assertSee('noindex, follow')
                ->assertSee('rel="canonical" href="'.route('home').'"', false);
        }
    }

    public function test_empty_market_does_not_display_fabricated_figures(): void
    {
        config(['cache.default' => 'array']);
        $this->get('/')->assertOk()->assertSee('No benchmark prices are available')
            ->assertDontSee('99.9%')->assertDontSee('data-days=', false);
    }

    public function test_sales_context_is_recorded_and_spam_is_rejected(): void
    {
        $data = [
            'first-name' => 'Sales', 'last-name' => 'Test', 'email' => 'sales@example.org',
            'topic' => 'Enterprise sales', 'company' => 'Example', 'monthly_calls' => 25000,
            'subject' => 'Banking API', 'message' => 'Please send pricing.',
        ];
        $this->post('/contact', $data + ['company_fax' => 'spam'])->assertSessionHasErrors('company_fax');
        $this->assertDatabaseCount('website_queries', 0);
        $this->post('/contact', $data)->assertSessionHas('success');
        $this->assertDatabaseHas('website_queries', [
            'message' => "Enterprise sales\nCompany: Example\nMonthly API calls: 25000\n\nPlease send pricing.",
            'status' => 'pending',
        ]);
    }
}
