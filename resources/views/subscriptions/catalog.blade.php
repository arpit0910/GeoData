@php($pricingPage = request()->routeIs('pricing'))
<section class="sg-wrap sg-catalog" id="plans">
    <div class="sg-catalog-head">
        <div>
            @if($pricingPage)
                <h1>Choose the access your business needs</h1>
            @else
                <h2>{{ isset($solution) ? 'Plans for '.$solution['name'] : 'Plans & pricing' }}</h2>
            @endif
            <p>Prices in INR. Compare API credits and features or <a href="{{ route('contact', ['subject' => 'Pricing enquiry - '.($solution['name'] ?? 'SetuGeo APIs')]) }}">talk to sales</a>.</p>
            @if($pricingPage)<a class="sg-more" href="#estimate">Estimate usage and find a plan ↓</a>@endif
        </div>
        <div class="sg-billing" role="group" aria-label="Billing cycle">
            @foreach($cycles as $cycle => $items)
                <a href="?billing={{ $cycle }}#plans" data-cycle="{{ $cycle }}" aria-controls="{{ $cycle }}-plans" @if($cycle === $billing) aria-current="true" @endif>{{ ucfirst($cycle) }}</a>
            @endforeach
        </div>
    </div>
    @if($pricingPage)<h2 class="sr-only">Available subscriptions</h2>@endif
    @if(session('warning') || session('error'))
        <p class="sg-notice" role="alert">{{ session('warning') ?: session('error') }}</p>
    @endif
    @if($activeSubscription)
        <p class="sg-notice">Current plan <b>{{ $activeSubscription->plan?->name }}</b>
            @if($activeSubscription->expires_at) · Active until {{ $activeSubscription->expires_at->format('d M Y') }} @endif
        </p>
    @endif
    @if($temporaryCheckoutEnabled)
        <p class="sg-notice">Payment collection is temporarily disabled. You can activate a plan without payment.</p>
    @endif
    @foreach($cycles as $cycle => $items)
        <div id="{{ $cycle }}-plans" class="sg-cycle" @if($cycle !== $billing) hidden @endif>
            @if($items->isEmpty())
                <p class="sg-empty">No matching {{ $cycle }} plans are available. <a href="{{ route('contact', ['subject' => ucfirst($cycle).' access - '.($solution['name'] ?? 'SetuGeo')]) }}">Ask about access →</a></p>
            @else
                <div class="sg-plan-list">
                    @foreach($items as $plan)
                        @include('subscriptions._plan-card')
                    @endforeach
                </div>
                @if($pricingPage)
                    <div class="sg-compare" tabindex="0" role="region" aria-label="API coverage by plan">
                        <table>
                            <caption>API coverage by plan</caption>
                            <thead><tr><th scope="col">API group</th>
                                @foreach($items as $plan)<th scope="col">{{ $plan->name }}</th>@endforeach
                            </tr></thead>
                            <tbody>
                            @foreach($coverage as $key => $label)
                                <tr>
                                    <th scope="row">{{ $label }}</th>
                                    @foreach($items as $plan)
                                        <td>@if($plan->hasFeature($key))<span aria-label="Included" role="img">✓</span>@else<span aria-label="Not included" role="img">—</span>@endif</td>
                                    @endforeach
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <a class="sg-more" href="{{ route('pricing', ['billing' => $cycle]) }}">Compare all plans and API coverage →</a>
                @endif
            @endif
        </div>
    @endforeach
    @if($pricingPage)
        <div class="sg-free">
            <div><h3>Enterprise access</h3><p>Discuss request volume, billing and the API groups your team needs.</p></div>
            <a href="{{ route('contact',['subject'=>'Enterprise sales enquiry']) }}">Talk to sales →</a>
        </div>
    @endif
    <div id="checkoutMessage" class="hidden" role="alert"></div>
    @guest
        @unless(isset($solution) && $slug === 'stocks-mutual-funds')
            <div class="sg-free">
                <p><b>Free Developer account</b> · Start with 1,000 credits for Indian PIN code and IFSC lookups.</p>
                <a href="{{ route('register') }}">Create free account →</a>
            </div>
        @endunless
    @endguest
</section>
@include('subscriptions.checkout')
@push('scripts')
<script>
    document.querySelectorAll('.sg-billing a').forEach(link => {
        link.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            document.querySelector('.sg-billing [aria-current]')?.removeAttribute('aria-current');
            link.setAttribute('aria-current', 'true');
            document.querySelectorAll('.sg-cycle').forEach(panel => {
                panel.hidden = panel.id !== link.getAttribute('aria-controls');
            });
            history.replaceState(null, '', link.href);
        });
    });
</script>
@endpush
