<?php

namespace Tests\Feature;

use App\Models\Plan;
use Database\Seeders\SubscriptionCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\CreatesTestData;

class PublicCatalogTest extends TestCase
{
    use CreatesTestData, RefreshDatabase;

    public function test_solution_prices_follow_active_features_and_discounts(): void
    {
        $this->seed(SubscriptionCatalogSeeder::class);
        $plan = Plan::where('name', 'Banks')->where('billing_cycle', 'yearly')->firstOrFail();
        $plan->update(['discount_amount' => 100]);
        $url = '/solutions/banking-currency?billing=yearly';
        $this->get($url)->assertOk()->assertSee('₹3,890')->assertSee('Save ₹898')
            ->assertSee('75,000 credits per month')->assertSee('Unlimited API credits')
            ->assertSee(route('contact', ['subject' => 'Sales enquiry - Banks (Yearly)']))
            ->assertDontSee('Address only')->assertDontSee('MF and Stocks');

        $plan->features()->detach();
        $this->get($url)->assertDontSee('₹3,890')->assertSee('₹399');
        Plan::where('name', 'Banks')->update(['status' => 0]);
        $this->get($url)->assertDontSee('₹399')->assertSee('All in one');
        $this->get('/solutions/rc-verification-challan')->assertDontSee('id="plans"', false);
    }

    public function test_yearly_only_products_and_guest_login_preserve_selection_without_activation(): void
    {
        $this->seed(SubscriptionCatalogSeeder::class);
        $user = $this->createUser();
        Plan::where('billing_cycle', 'monthly')->update(['status' => 0]);
        $plan = Plan::where('name', 'Banks')->where('billing_cycle', 'yearly')->firstOrFail();
        $this->get('/')->assertOk()->assertSee('₹3,990')->assertSee('id="yearly-plans" class="sg-cycle" >', false);
        $this->get('/login?plan='.$plan->id)->assertOk()->assertSee('name="plan" value="'.$plan->id.'"', false);
        $this->post('/login', ['email' => $user->email, 'password' => 'Password@123', 'plan' => $plan->id])
            ->assertRedirect(route('pricing', ['billing' => 'yearly', 'plan' => $plan->id]).'#plan-'.$plan->id);
        $this->assertDatabaseMissing('subscriptions', ['user_id' => $user->id, 'plan_id' => $plan->id]);
    }

    public function test_paid_checkout_requires_payment_details_and_matching_order(): void
    {
        config(['services.subscriptions.temporary_checkout_enabled' => false, 'services.subscriptions.purchases_enabled' => true]);
        $this->seed(SubscriptionCatalogSeeder::class);
        $user = $this->createUser();
        $plan = Plan::where('amount', '>', 0)->firstOrFail();
        $this->actingAs($user)->get('/pricing')->assertOk()->assertSee('Purchase plan');
        $order = ['plan_id' => $plan->id, 'razorpay_order_id' => 'order_test'];
        $this->postJson(route('pricing.verify'), $order)
            ->assertUnprocessable()->assertJsonValidationErrors(['razorpay_payment_id', 'razorpay_signature']);
        $this->postJson(route('pricing.verify'), $order + ['razorpay_payment_id' => 'test', 'razorpay_signature' => 'test'])
            ->assertUnprocessable();
        $this->assertDatabaseMissing('subscriptions', ['user_id' => $user->id, 'plan_id' => $plan->id]);
    }

    public function test_signed_payment_activates_the_selected_plan_and_consumes_the_order(): void
    {
        config([
            'services.subscriptions.temporary_checkout_enabled' => false,
            'services.subscriptions.purchases_enabled' => true,
            'services.razorpay.key' => 'test-key',
            'services.razorpay.secret' => 'test-secret',
        ]);
        $this->seed(SubscriptionCatalogSeeder::class);
        $user = $this->createUser();
        $plan = Plan::where('billing_cycle', 'yearly')->where('name', 'Banks')->firstOrFail();
        $this->actingAs($user)->withSession(['plan_orders.order_test' => [
            'user' => $user->id, 'plan' => $plan->id, 'amount' => 399000, 'coupon' => 0,
        ]])->postJson(route('pricing.verify'), [
            'plan_id' => $plan->id,
            'razorpay_order_id' => 'order_test',
            'razorpay_payment_id' => 'pay_test',
            'razorpay_signature' => hash_hmac('sha256', 'order_test|pay_test', 'test-secret'),
        ])->assertOk()->assertJsonPath('success', true)->assertSessionMissing('plan_orders.order_test');

        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id, 'plan_id' => $plan->id, 'status' => 'active', 'amount_paid' => 3990,
        ]);
    }

    public function test_closed_checkout_still_accepts_sales_enquiries(): void
    {
        config(['services.subscriptions.temporary_checkout_enabled' => false, 'services.subscriptions.purchases_enabled' => false]);
        $this->seed(SubscriptionCatalogSeeder::class);
        $this->actingAs($this->createUser())->get('/pricing')->assertOk()
            ->assertSee('Checkout unavailable')->assertSee('Talk to sales')->assertDontSee('data-plan-id=', false);
    }
}
