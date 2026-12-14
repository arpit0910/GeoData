<?php

namespace Tests\Feature\Api;

use App\Models\SubscriptionFeature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use Tests\Traits\CreatesTestData;

class SubscriptionFeatureAccessTest extends TestCase
{
    use RefreshDatabase, CreatesTestData;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['auth:sanctum', 'subscription:address_api'])
            ->get('/api/test/address-feature', fn () => sendResponse(['module' => 'address'], 'OK'));

        Route::middleware(['auth:sanctum', 'subscription:banking_currency_api'])
            ->get('/api/test/banking-feature', fn () => sendResponse(['module' => 'banking'], 'OK'));

        Route::middleware(['auth:sanctum', 'subscription:stocks_mutual_funds_api'])
            ->get('/api/test/stocks-feature', fn () => sendResponse(['module' => 'stocks'], 'OK'));
    }

    /** @test */
    public function user_with_address_subscription_can_access_address_routes()
    {
        $user = $this->createUser();
        $plan = $this->createPlan(['feature_keys' => [SubscriptionFeature::MODULE_ADDRESS_API]]);
        $this->createActiveSubscription($user, $plan);

        Sanctum::actingAs($user);

        $this->getJson('/api/test/address-feature')
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    /** @test */
    public function user_with_address_subscription_cannot_access_banking_routes()
    {
        $user = $this->createUser();
        $plan = $this->createPlan(['feature_keys' => [SubscriptionFeature::MODULE_ADDRESS_API]]);
        $this->createActiveSubscription($user, $plan);

        Sanctum::actingAs($user);

        $this->getJson('/api/test/banking-feature')
            ->assertForbidden()
            ->assertJson([
                'success' => false,
                'message' => 'Your current plan does not include this API category.',
                'required_module' => SubscriptionFeature::MODULE_BANKING_CURRENCY_API,
                'data' => null,
            ]);
    }

    /** @test */
    public function combo_subscription_can_access_multiple_allowed_modules()
    {
        $user = $this->createUser();
        $plan = $this->createPlan([
            'feature_keys' => [
                SubscriptionFeature::MODULE_ADDRESS_API,
                SubscriptionFeature::MODULE_BANKING_CURRENCY_API,
            ],
        ]);
        $this->createActiveSubscription($user, $plan);

        Sanctum::actingAs($user);

        $this->getJson('/api/test/address-feature')->assertOk();
        $this->getJson('/api/test/banking-feature')->assertOk();
    }

    /** @test */
    public function all_api_plan_can_access_every_route()
    {
        $user = $this->createUser();
        $plan = $this->createPlan(['feature_keys' => [SubscriptionFeature::MODULE_ALL_API]]);
        $this->createActiveSubscription($user, $plan);

        Sanctum::actingAs($user);

        $this->getJson('/api/test/address-feature')->assertOk();
        $this->getJson('/api/test/banking-feature')->assertOk();
        $this->getJson('/api/test/stocks-feature')->assertOk();
    }

    public function test_all_in_one_can_call_the_reported_nudges_url_without_feature_assignments(): void
    {
        $user = $this->createUser();
        $plan = $this->createPlan(['name' => 'All in one', 'feature_keys' => []]);
        $this->createActiveSubscription($user, $plan);
        $token = $user->createToken('customer')->plainTextToken;

        $this->withToken($token)->getJson('/api/v1/nudges/isin/INE0LEZ01016?date=2026-12-13')
            ->assertOk()
            ->assertJsonPath('isin', 'INE0LEZ01016')
            ->assertJsonPath('date', '2026-12-13');
    }

    public function test_all_in_one_includes_new_api_categories_even_with_partial_feature_assignments(): void
    {
        SubscriptionFeature::create(['key' => 'new_api', 'name' => 'New API', 'is_active' => true]);
        Route::middleware(['auth:sanctum', 'subscription:new_api'])
            ->get('/api/test/new-feature', fn () => response()->json(['success' => true]));
        $user = $this->createUser();
        $plan = $this->createPlan([
            'name' => 'All-in-One',
            'billing_cycle' => 'yearly',
            'feature_keys' => [SubscriptionFeature::MODULE_ADDRESS_API],
        ]);
        $this->createActiveSubscription($user, $plan);
        Sanctum::actingAs($user);

        $this->getJson('/api/test/new-feature')->assertOk();
    }

    public function test_all_in_one_customer_can_see_the_subscription_endpoint_catalog(): void
    {
        $user = $this->createUser();
        $plan = $this->createPlan(['name' => 'All in one', 'feature_keys' => []]);
        $this->createActiveSubscription($user, $plan);

        $this->actingAs($user)->get(route('available-apis.index'))
            ->assertOk()
            ->assertSee('/api/v1/nudges/isin/{isin}')
            ->assertSee('/api/v1/countries')
            ->assertSee('/api/v1/banks')
            ->assertSee('/api/v1/bank/ifsc/{ifsc}')
            ->assertSee('/api/v1/india/pincode/{pincode}')
            ->assertSee('/api/v1/ocr/extract')
            ->assertDontSee('/api/admin/news');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('/api/v1/nudges/isin/{isin}');
    }

    public function test_a_narrow_plan_cannot_use_or_list_stock_nudges(): void
    {
        $user = $this->createUser();
        $plan = $this->createPlan(['feature_keys' => [SubscriptionFeature::MODULE_IFSC_API]]);
        $this->createActiveSubscription($user, $plan);

        $this->actingAs($user)->get(route('available-apis.index'))
            ->assertOk()
            ->assertSee('/api/v1/bank/ifsc/{ifsc}')
            ->assertDontSee('/api/v1/nudges/isin/{isin}');

        Sanctum::actingAs($user);
        $this->getJson('/api/v1/nudges/isin/INE0LEZ01016?date=2026-12-13')
            ->assertForbidden()
            ->assertJsonPath('required_module', SubscriptionFeature::MODULE_STOCKS_MUTUAL_FUNDS_API);
    }

    /** @test */
    public function expired_subscription_is_blocked()
    {
        $user = $this->createUser();
        $plan = $this->createPlan(['name' => 'All in one', 'feature_keys' => []]);
        $this->createExpiredSubscription($user, $plan);

        Sanctum::actingAs($user);

        $this->getJson('/api/test/address-feature')
            ->assertForbidden()
            ->assertJson([
                'success' => false,
                'message' => 'Your subscription has expired.',
                'required_module' => SubscriptionFeature::MODULE_ADDRESS_API,
                'data' => null,
            ]);
    }

    /** @test */
    public function user_without_subscription_is_blocked()
    {
        $user = $this->createUser();

        Sanctum::actingAs($user);

        $this->getJson('/api/test/address-feature')
            ->assertForbidden()
            ->assertJson([
                'success' => false,
                'message' => 'Subscription required to access this API.',
                'required_module' => SubscriptionFeature::MODULE_ADDRESS_API,
                'data' => null,
            ]);
    }

    /** @test */
    public function unknown_module_configuration_returns_server_error()
    {
        Route::middleware(['auth:sanctum', 'subscription:unknown_module'])
            ->get('/api/test/unknown-feature', fn () => sendResponse(['module' => 'unknown'], 'OK'));

        $user = $this->createUser();
        $plan = $this->createPlan(['feature_keys' => [SubscriptionFeature::MODULE_ALL_API]]);
        $this->createActiveSubscription($user, $plan);

        Sanctum::actingAs($user);

        $this->getJson('/api/test/unknown-feature')
            ->assertStatus(500)
            ->assertJson([
                'success' => false,
                'message' => 'Subscription module configuration is invalid.',
                'required_module' => 'unknown_module',
                'data' => null,
            ]);
    }
}
