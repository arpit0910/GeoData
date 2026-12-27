<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\SubscriptionFeature as Feature;

class PublicPlanCatalog
{
    public function data(?array $solution = null): array
    {
        $plans = Plan::query()->where('status', 1)
            ->whereIn('billing_cycle', ['monthly', 'yearly'])
            ->with(['benefitItems', 'features'])->orderBy('amount')->get();

        $startingPrices = [];
        if (request()->routeIs('home','apis')) {
            foreach (config('solutions') as $slug => $item) {
                if (!empty($item['upcoming'])) {
                    continue;
                }
                $startingPrices[$slug] = $plans->where('billing_cycle', 'monthly')
                    ->filter(fn (Plan $plan) => $this->covers($plan, $item))
                    ->min(fn (Plan $plan) => $plan->amount - $plan->discount_amount);
            }
        }

        // A matching plan must cover every endpoint category shown on this page.
        if ($solution) {
            $plans = $plans->filter(fn (Plan $plan) => $this->covers($plan, $solution));
        }

        $cycles = [
            'monthly' => $plans->where('billing_cycle', 'monthly')->values(),
            'yearly' => $plans->where('billing_cycle', 'yearly')->values(),
        ];
        $selected = $plans->firstWhere('id', request()->integer('plan'));
        $billing = $selected?->billing_cycle ?? (request('billing') === 'yearly' ? 'yearly' : 'monthly');
        if ($cycles[$billing]->isEmpty() && $plans->isNotEmpty()) {
            $billing = $plans->first()->billing_cycle;
        }

        return [
            'startingPrices' => $startingPrices,
            'coverage' => [
                Feature::MODULE_INDIA_PINCODE_API => 'India PIN code lookup',
                Feature::MODULE_ADDRESS_API => 'Addresses and location data',
                Feature::MODULE_IFSC_API => 'IFSC lookup',
                Feature::MODULE_BANKING_CURRENCY_API => 'Bank branches and currency',
                Feature::MODULE_STOCKS_MUTUAL_FUNDS_API => 'Stocks and mutual funds',
            ],
            'cycles' => $cycles,
            'billing' => $billing,
            'selectedPlan' => $selected,
            'activeSubscription' => auth()->user()?->subscriptions()->active()->unexpired()
                ->with('plan')->latest()->first(),
            'temporaryCheckoutEnabled' => (bool) config('services.subscriptions.temporary_checkout_enabled', true),
            'paymentCheckoutEnabled' => (bool) config('services.subscriptions.purchases_enabled', false),
        ];
    }

    public function covers(Plan $plan, array $solution): bool
    {
        foreach ($solution['features'] as $key) {
            if (!$plan->hasFeature($key)) {
                return false;
            }
        }
        return true;
    }
}
