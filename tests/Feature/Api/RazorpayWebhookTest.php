<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use Tests\Traits\CreatesTestData;
use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\TransactionHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class RazorpayWebhookTest extends TestCase
{
    use RefreshDatabase, CreatesTestData;

    protected $user;
    protected $paidPlan;
    protected $freePlan;
    protected $subscription;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->freePlan = $this->createPlan([
            'name' => 'Bronze',
            'amount' => 0,
            'api_hits_limit' => 5000,
            'billing_cycle' => 'monthly'
        ]);

        $this->paidPlan = $this->createPlan([
            'name' => 'Silver',
            'amount' => 299,
            'api_hits_limit' => 250000,
            'billing_cycle' => 'monthly'
        ]);

        $this->user = $this->createUser();
        $this->subscription = $this->createActiveSubscription($this->user, $this->paidPlan, [
            'razorpay_subscription_id' => 'sub_test_123',
            'available_credits' => 100 // Almost exhausted
        ]);
        $this->user->update(['plan_id' => $this->paidPlan->id]);
    }

    private function signedWebhook(array $payload)
    {
        config(['services.razorpay.webhook_secret' => 'test-webhook']);
        return $this->postJson('/api/v1/webhooks/razorpay', $payload, [
            'X-Razorpay-Signature' => hash_hmac('sha256', json_encode($payload), 'test-webhook'),
        ]);
    }

    public function test_webhook_requires_configured_secret_and_signature(): void
    {
        config(['services.razorpay.webhook_secret' => null]);
        $this->postJson('/api/v1/webhooks/razorpay')->assertStatus(503);
        config(['services.razorpay.webhook_secret' => 'test-webhook']);
        $this->postJson('/api/v1/webhooks/razorpay')->assertStatus(400);
        $this->postJson('/api/v1/webhooks/razorpay', [], ['X-Razorpay-Signature' => 'invalid'])->assertStatus(400);
    }

    /** @test */
    public function it_handles_subscription_charged_webhook_success()
    {
        $newEnd = now()->addMonth()->getTimestamp();
        
        $payload = [
            'event' => 'subscription.charged',
            'payload' => [
                'subscription' => [
                    'entity' => [
                        'id' => 'sub_test_123',
                        'current_end' => $newEnd,
                    ]
                ],
                'payment' => [
                    'entity' => [
                        'id' => 'pay_test_renewal',
                        'amount' => 29900,
                        'order_id' => 'order_test_renewal'
                    ]
                ]
            ]
        ];

        $response = $this->signedWebhook($payload);

        $response->assertStatus(200);

        $this->subscription->refresh();
        $this->user->refresh();

        // Verify credits reset
        $this->assertEquals(250000, $this->subscription->available_credits);
        $this->assertEquals(250000, $this->user->available_credits);
        
        // Verify expiration updated
        $this->assertEquals($newEnd, $this->subscription->expires_at->getTimestamp());

        // Verify transaction recorded
        $this->assertDatabaseHas('transaction_histories', [
            'user_id' => $this->user->id,
            'type' => 'renewal',
            'razorpay_payment_id' => 'pay_test_renewal'
        ]);
    }

    /** @test */
    public function it_handles_subscription_cancelled_webhook_downgrade()
    {
        $payload = [
            'event' => 'subscription.cancelled',
            'payload' => [
                'subscription' => [
                    'entity' => [
                        'id' => 'sub_test_123',
                    ]
                ]
            ]
        ];

        $response = $this->signedWebhook($payload);

        $response->assertStatus(200);

        $this->user->refresh();

        // Verify user plan changed to Free (Bronze)
        $this->assertEquals($this->freePlan->id, $this->user->plan_id);
        $this->assertEquals(5000, $this->user->available_credits);

        // The same record is converted to the free plan.
        $this->subscription->refresh();
        $this->assertEquals('active', $this->subscription->status);
        $this->assertEquals($this->freePlan->id, $this->subscription->plan_id);

        $this->assertSame(1, Subscription::where('user_id', $this->user->id)->count());
    }
}
