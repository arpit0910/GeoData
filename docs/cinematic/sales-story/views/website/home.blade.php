@extends('layouts.public')
@section('title', 'Indian data APIs for checkout, payouts and investing | SetuGeo')
@section('meta_description', 'Connect Indian PIN code, bank branch, currency and financial market data to the next step in your product. Explore SetuGeo solutions, examples and plans.')
@section('meta_keywords', 'pincode API, address lookup API, IFSC API, Indian market data API, stock API, mutual fund API')

@section('structured_data')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "@id": "{{ route('home') }}#website",
  "url": "{{ route('home') }}",
  "name": "SetuGeo",
  "alternateName": "Setu Geo",
  "description": "Indian location, banking, currency and financial market data APIs for developers.",
  "publisher": { "@id": "{{ route('home') }}#organization" }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "@id": "{{ route('home') }}#organization",
  "name": "SetuGeo",
  "url": "{{ route('home') }}",
  "logo": "{{ asset('assets/img/logo.png') }}",
  "sameAs": ["https://twitter.com/setugeo", "https://github.com/setugeo", "https://linkedin.com/company/setugeo"]
}
</script>
@endsection

@section('content')
@php
    $concept = request('concept') === 'atlas' ? 'atlas' : 'journey';
    $locationKey = array_key_first($items['Location'][1] ?? []);
    $locationRecord = $locationKey ? ($items['Location'][1][$locationKey] ?? []) : [];
    $bankKey = array_key_first($items['Banking'][1] ?? []);
    $bankRecord = $bankKey ? ($items['Banking'][1][$bankKey] ?? []) : [];
    $marketKey = array_key_first($items['Stocks'][1] ?? []);
    $marketRecord = $marketKey ? (($items['Stocks'][1][$marketKey][0] ?? [])) : [];
    $chapters = [
        [
            'id' => 'step-location', 'scene' => 'location', 'number' => '01', 'name' => 'Pincode & Address',
            'title' => 'Start with a PIN code',
            'copy' => 'Return city and state details from a PIN code, then let the shopper confirm the street address.',
            'path' => $items['Location'][0].$locationKey, 'image' => 'pincode-address-880.webp',
            'alt' => 'Mumbai streets with a location pin marking a delivery area',
            'response' => $locationRecord,
        ],
        [
            'id' => 'step-banking', 'scene' => 'banking', 'number' => '02', 'name' => 'Banking & Currency',
            'title' => 'Check the branch before the payout',
            'copy' => 'Look up the bank and branch behind an IFSC so a customer can review the beneficiary details.',
            'path' => $items['Banking'][0].$bankKey, 'image' => 'banking-currency-880.webp',
            'alt' => 'Bank building representing a bank branch lookup',
            'response' => $bankRecord,
        ],
        [
            'id' => 'step-markets', 'scene' => 'markets', 'number' => '03', 'name' => 'Stocks & Mutual Funds',
            'title' => 'Put a market record in context',
            'copy' => 'Bring an index snapshot or mutual fund NAV into an investing view. Check the returned date before showing a value.',
            'path' => $marketRecord ? $items['Stocks'][0] : '', 'image' => 'stocks-mutual-funds-880.webp',
            'alt' => 'A market chart on a laptop representing a stored financial data example',
            'response' => $marketRecord,
        ],
    ];
@endphp

<div class="sales-story" data-sales-story data-concept="{{ $concept }}">
    <section class="ss-hero ss-wrap" id="top" aria-labelledby="ss-home-title" data-hero>
        <div class="ss-hero-copy ss-reveal">
            <p class="ss-eyebrow">Location · banking · financial markets</p>
            <h1 id="ss-home-title">Put the right details at the next step.</h1>
            <p>Use Indian PIN code, bank branch, currency and market APIs in checkout, payouts and investing.</p>
            <div class="ss-actions">
                <a class="ss-button" href="#solutions">Explore solutions <span aria-hidden="true">↘</span></a>
                <a class="ss-button-secondary" href="{{ route('pricing') }}">See plans</a>
            </div>
            <p class="ss-proofline">Inspect public sample responses before creating an account</p>
        </div>

        @if($concept === 'atlas')
            <figure class="ss-hero-visual ss-atlas-visual" aria-label="An illuminated view of India with a SetuGeo sample response">
                <img class="ss-atlas-image" src="{{ asset('assets/img/india-night.webp') }}" width="1560" height="680" fetchpriority="high" alt="India illuminated at night, with city lights tracing the country">
                <div class="ss-terminal">
                    <div class="ss-terminal-head"><strong>GET</strong><span>/api/v1/{{ $items['Location'][0] }}{{ $locationKey ?? '' }}</span><span>Sample response</span></div>
                    <pre>{{ json_encode(['success' => true, 'data' => $locationRecord], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    <div class="ss-terminal-foot">Example data · confirm the street address in your product</div>
                </div>
                <figcaption class="ss-atlas-label"><i aria-hidden="true"></i><span>PIN code {{ $locationKey }} · {{ $locationRecord['city'] ?? 'Sample city' }}</span></figcaption>
            </figure>
        @else
            <figure class="ss-hero-visual ss-reveal" aria-label="A PIN code lookup moving from a city illustration to an API response">
                <img class="ss-hero-image" src="{{ asset('assets/img/pincode-address-880.webp') }}" width="880" height="436" fetchpriority="high" alt="A marked city location representing a PIN code lookup">
                <div class="ss-route" aria-hidden="true">
                    <span class="ss-route-node">PIN {{ $locationKey }}</span><span class="ss-route-line"></span><span class="ss-route-node">{{ $locationRecord['city'] ?? 'City response' }}</span>
                </div>
                <div class="ss-terminal">
                    <div class="ss-terminal-head"><strong>GET</strong><span>/api/v1/{{ $items['Location'][0] }}{{ $locationKey ?? '' }}</span><span>Example</span></div>
                    <pre>{{ json_encode(['success' => true, 'data' => $locationRecord], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    <div class="ss-terminal-foot">The customer still confirms street and building details</div>
                </div>
            </figure>
        @endif
        <a class="ss-scroll-cue" href="#story">Follow the data <span aria-hidden="true">↓</span></a>
    </section>

    <section class="ss-story" id="story" aria-labelledby="ss-story-title" data-story>
        <div class="ss-wrap">
            <header class="ss-story-heading ss-reveal">
                <p class="ss-eyebrow">One customer journey, three useful records</p>
                <h2 id="ss-story-title">The right detail, at the moment it matters.</h2>
                <p>Follow a few common product steps. Each example shows the endpoint and fields SetuGeo returns for that sample.</p>
            </header>
            <div class="ss-story-grid">
                <div class="ss-story-art" aria-hidden="true">
                    @foreach($chapters as $chapter)
                        <figure data-story-visual="{{ $chapter['scene'] }}" @if($loop->first) class="is-active" @endif>
                            <img src="{{ asset('assets/img/'.$chapter['image']) }}" width="880" height="436" loading="lazy" alt="">
                            <figcaption class="ss-art-caption"><div><strong>{{ $chapter['name'] }}</strong><span>{{ $chapter['number'] }} · Sample workflow</span></div><span>SetuGeo</span></figcaption>
                        </figure>
                    @endforeach
                </div>
                <div class="ss-story-steps">
                    @foreach($chapters as $chapter)
                        <article class="ss-chapter @if($loop->first) is-active @endif" id="{{ $chapter['id'] }}" data-story-chapter="{{ $chapter['scene'] }}">
                            <small>{{ $chapter['number'] }} / {{ $chapter['name'] }}</small>
                            <h3>{{ $chapter['title'] }}</h3>
                            <p>{{ $chapter['copy'] }}</p>
                            @if($chapter['path'])
                                <div class="ss-request"><b>GET</b> /api/v1/{{ $chapter['path'] }}</div>
                                <div class="ss-story-art-mobile" aria-hidden="true"><img src="{{ asset('assets/img/'.$chapter['image']) }}" width="880" height="436" loading="lazy" alt=""></div>
                            @else
                                <div class="ss-request">No dated market sample is available in this preview</div>
                            @endif
                            @if($chapter['scene'] === 'location')
                                <a class="ss-chapter-link" href="{{ route('solutions.show', 'pincode-address') }}">Explore Pincode &amp; Address <span aria-hidden="true">↗</span></a>
                            @elseif($chapter['scene'] === 'banking')
                                <a class="ss-chapter-link" href="{{ route('solutions.show', 'banking-currency') }}">Explore Banking &amp; Currency <span aria-hidden="true">↗</span></a>
                            @else
                                <a class="ss-chapter-link" href="{{ route('solutions.show', 'stocks-mutual-funds') }}">Explore Stocks &amp; Mutual Funds <span aria-hidden="true">↗</span></a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="ss-solutions" id="solutions" aria-labelledby="ss-solutions-title">
        <div class="ss-wrap">
            <header class="ss-section-heading ss-reveal">
                <p class="ss-eyebrow">Solutions</p>
                <h2 id="ss-solutions-title">Choose the data for your workflow.</h2>
                <p>Start with the customer action you need to support. Open the current coverage, sample requests and plans for that API group.</p>
            </header>
            <div class="ss-solutions-list">
                @foreach(config('solutions') as $slug => $product)
                    <article class="ss-solution-row" id="solution-{{ $slug }}">
                        <span class="ss-solution-index">0{{ $loop->iteration }}</span>
                        <h3>{{ $product['name'] }}</h3>
                        <p>{{ $product['summary'] }}</p>
                        @if(!empty($product['upcoming']))
                            <span class="ss-coming">Coming soon</span>
                            <a href="{{ route('solutions.show', $slug) }}#interest">Register interest <span aria-hidden="true">↗</span></a>
                        @else
                            <a href="{{ route('solutions.show', $slug) }}">View solution <span aria-hidden="true">↗</span></a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ss-demo ss-wrap" id="sample" aria-labelledby="ss-demo-title">
        <header class="ss-demo-head ss-reveal">
            <div><p class="ss-eyebrow">Try a public example</p><h2 id="ss-demo-title">See the response before you build.</h2></div>
            <p>Switch between the available samples, inspect the returned JSON, or copy a request for your test environment. Samples run locally and use no credits.</p>
        </header>
        <div class="ss-demo-shell">
            @include('website.partials.explorer', ['page' => 'index', 'mode' => 0])
        </div>
        <p class="ss-demo-note">Samples illustrate example responses. Market records can be delayed; check the date returned with each value.</p>
        <a class="ss-chapter-link" href="{{ route('docs') }}#getting-started">Read the developer guide <span aria-hidden="true">↗</span></a>
    </section>

    <section class="ss-pricing" id="pricing" aria-labelledby="ss-pricing-title">
        <div class="ss-wrap">
            <div class="ss-price-head ss-reveal">
                <div><p class="ss-eyebrow">Current monthly starting prices</p><h2 id="ss-pricing-title">Choose access for your data mix.</h2><p>Compare the active plans, included API groups and monthly credit allowances.</p></div>
                <div class="ss-price-links"><a class="ss-button" href="{{ route('pricing') }}">Compare plans <span aria-hidden="true">↗</span></a><a class="ss-button-secondary" href="{{ route('contact', ['subject' => 'API sales enquiry']) }}">Talk to sales</a></div>
            </div>
            <div class="ss-price-list" aria-label="Current monthly starting prices by API group">
                @foreach(['pincode-address', 'banking-currency', 'stocks-mutual-funds'] as $slug)
                    <article>
                        <span>{{ config('solutions.'.$slug.'.name') }}</span>
                        @if(($startingPrices[$slug] ?? null) !== null)
                            <strong>₹{{ number_format((float) $startingPrices[$slug], 0) }}</strong><small>per month · current starting price</small>
                        @else
                            <strong>Plan options</strong><small><a href="{{ route('pricing') }}">See current plans ↗</a></small>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ss-conversion ss-wrap" id="sales" aria-labelledby="ss-sales-title">
        <div><p class="ss-eyebrow">Next step</p><h2 id="ss-sales-title">Put the right data in your product.</h2><p>Explore plans for a direct start, or tell us about your workflow and expected usage.</p></div>
        <div class="ss-conversion-actions"><a class="ss-button" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ auth()->check() ? 'Open dashboard' : 'Get started' }} <span aria-hidden="true">↗</span></a><a class="ss-inline-link" href="{{ route('contact', ['subject' => 'API sales enquiry']) }}">Talk to sales</a></div>
    </section>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/sales-story.css') }}">
@endpush

@push('scripts')
<script defer src="{{ asset('assets/sales-story.js') }}"></script>
@endpush
