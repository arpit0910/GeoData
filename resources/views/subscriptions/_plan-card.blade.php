@php
    $price = (float) $plan->amount - (float) $plan->discount_amount;
    $monthly = $cycle === 'yearly' ? $cycles['monthly']->firstWhere('name', $plan->name) : null;
    $savings = $monthly && $monthly->api_hits_limit === $plan->api_hits_limit
        && $monthly->features->pluck('key')->sort()->values()->all() === $plan->features->pluck('key')->sort()->values()->all()
        ? round(12 * ($monthly->amount - $monthly->discount_amount) - $price, 2) : 0;
    $subject = 'Sales enquiry - '.$plan->name.' ('.ucfirst($cycle).')';
@endphp
<article id="plan-{{ $plan->id }}" class="sg-plan {{ $selectedPlan?->is($plan) ? 'sg-selected' : '' }}">
    <h3>{{ $plan->name }}</h3>
    <p>{{ $plan->terms }}</p>
    <div class="sg-amount">₹{{ number_format($price, $price == round($price) ? 0 : 2) }} <span>/ {{ $cycle === 'yearly' ? 'year' : 'month' }}</span></div>
    @if($savings > 0)<small>Save ₹{{ number_format($savings, $savings == round($savings) ? 0 : 2) }} vs monthly billing</small>@endif
    <b>{{ $plan->api_hits_limit === null ? 'Unlimited API credits' : number_format($plan->api_hits_limit).' credits per month' }}</b>
    <ul>
        @foreach($plan->resolvedBenefits() as $benefit)
            <li>{{ $benefit }}</li>
        @endforeach
    </ul>
    <a class="sg-btn" href="{{ route('contact', ['subject' => $subject]) }}">Talk to sales <span>→</span></a>
    @auth
        @if($activeSubscription?->plan_id == $plan->id)
            <span class="sg-secondary">Current plan</span>
        @elseif($temporaryCheckoutEnabled || $paymentCheckoutEnabled)
            <button type="button" data-plan-id="{{ $plan->id }}" data-plan-name="{{ $plan->name }} ({{ ucfirst($cycle) }})"
                class="js-buy-plan sg-secondary @if(request()->routeIs('home')) js-home-buy-plan @endif">
                {{ $temporaryCheckoutEnabled ? 'Activate plan' : 'Purchase plan' }}
            </button>
        @else
            <span class="sg-secondary">Checkout unavailable</span>
        @endif
    @else
        @if($temporaryCheckoutEnabled || $paymentCheckoutEnabled)
            <a class="sg-secondary" href="{{ route('login', ['plan' => $plan->id]) }}">Log in to purchase</a>
        @endif
    @endauth
</article>
