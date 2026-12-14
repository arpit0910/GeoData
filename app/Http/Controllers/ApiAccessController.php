<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class ApiAccessController extends Controller
{
    public function index(Request $request)
    {
        $subscription = $request->user()->subscriptions()
            ->with('plan.features')
            ->active()
            ->unexpired()
            ->latest()
            ->first();

        $plan = $subscription?->plan;
        $canUse = fn (string $feature): bool => $plan?->hasFeature($feature) ?? false;
        $isFreePlan = $plan && (float) $plan->amount <= 0;
        $subscriptionEndpoints = $canUse(SubscriptionFeature::MODULE_ALL_API)
            ? $this->subscriptionEndpoints()
            : [];
        $availableApiDocs = [];

        if ($isFreePlan || $canUse(SubscriptionFeature::MODULE_INDIA_PINCODE_API)) {
            $availableApiDocs[] = [
                'category' => 'India Pincode', 'icon' => 'fa-map-pin', 'color' => 'emerald',
                'items' => [[
                    'method' => 'GET', 'path' => '/api/v1/india/pincode/{pincode}',
                    'description' => 'Fetch one Indian pincode as a single object.', 'anchor' => 'india-pincode',
                    'parameters' => [['name' => 'pincode', 'location' => 'Path', 'required' => true, 'description' => 'Six-digit Indian postal code, for example 400001.']],
                    'example' => "curl --request GET \"" . url('/api/v1/india/pincode/400001') . "\"\n  --header \"Authorization: Bearer YOUR_API_TOKEN\"",
                    'response' => ['success' => true, 'data' => ['pincode' => '400001', 'country' => 'India', 'country_code' => 'IN', 'state' => 'Maharashtra', 'state_code' => 'MH', 'city' => 'Mumbai', 'area' => 'Fort', 'latitude' => '18.9398', 'longitude' => '72.8354']],
                ]],
            ];
        }

        if ($isFreePlan || $canUse(SubscriptionFeature::MODULE_IFSC_API)) {
            $availableApiDocs[] = [
                'category' => 'IFSC Lookup', 'icon' => 'fa-university', 'color' => 'blue',
                'items' => [[
                    'method' => 'GET', 'path' => '/api/v1/bank/ifsc/{ifsc}',
                    'description' => 'Fetch bank branch details using an IFSC code.', 'anchor' => 'branch-info',
                    'parameters' => [['name' => 'ifsc', 'location' => 'Path', 'required' => true, 'description' => 'The bank IFSC code, for example SBIN0000001.']],
                    'example' => "curl --request GET \"" . url('/api/v1/bank/ifsc/SBIN0000001') . "\"\n  --header \"Authorization: Bearer YOUR_API_TOKEN\"",
                    'response' => ['success' => true, 'data' => ['ifsc' => 'SBIN0000001', 'bank_name' => 'State Bank of India', 'branch' => 'Fort Branch', 'address' => 'D N Road, Fort, Mumbai', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'micr' => '400002001']],
                ]],
            ];
        }

        return view('available-apis.index', compact('subscription', 'plan', 'availableApiDocs', 'subscriptionEndpoints'));
    }

    private function subscriptionEndpoints(): array
    {
        $featureNames = SubscriptionFeature::pluck('name', 'key');
        $groups = [];

        foreach (Route::getRoutes() as $route) {
            foreach ($route->middleware() as $middleware) {
                if ($middleware !== 'subscription' && !str_starts_with($middleware, 'subscription:')) {
                    continue;
                }

                $key = Str::after($middleware, ':');
                $category = $middleware === 'subscription' ? 'General' : ($featureNames[$key] ?? Str::headline($key));
                $groups[$category][] = [
                    'method' => implode(', ', array_diff($route->methods(), ['HEAD'])),
                    'path' => '/'.$route->uri(),
                ];
                break;
            }
        }

        ksort($groups);

        return $groups;
    }
}
