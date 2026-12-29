@extends('layouts.public')
@section('title', 'SetuGeo Geographic Data API | Indian data APIs')
@section('meta_description', 'Connect Indian PIN code, bank branch and financial market data to your product. Explore public API examples, documentation and plans.')
@section('meta_keywords', 'pincode API, address lookup API, IFSC API, Indian market data API, stock API, mutual fund API')

@if(request()->routeIs('landing.*'))
    @section('robots', 'noindex, follow')
    @section('canonical_url', route('home'))
@endif

@section('structured_data')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "@id": "{{ route('home') }}#website",
  "url": "{{ route('home') }}",
  "name": "SetuGeo",
  "alternateName": "Setu Geo",
  "description": "Indian location, banking, currency, and financial market data APIs for developers.",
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
  "sameAs": [
    "https://twitter.com/setugeo",
    "https://github.com/setugeo",
    "https://linkedin.com/company/setugeo"
  ]
}
</script>
@endsection

@section('content')
<div class="next story-home">
    <section class="story-hero" id="network" aria-labelledby="home-title">
        <div class="story-hero-copy">
            <p class="story-kicker">Location · banking · market APIs</p>
            <h1 id="home-title">Indian data APIs for your product.</h1>
            <p>Add PIN code and address lookup, bank branch and currency data, and market references to the workflows your team is building.</p>
            <div class="story-actions">
                <a class="story-button" href="{{ route('apis') }}">Explore APIs <span aria-hidden="true">↗</span></a>
                <a class="story-text-link" href="{{ route('contact', ['subject' => 'API sales enquiry']) }}">Talk to sales <span aria-hidden="true">↗</span></a>
            </div>
            <p class="story-sample-note">Try public sample responses before you create an account.</p>
        </div>
        <figure class="story-india" aria-label="India at night, showing connected cities across the country">
            <img src="{{ asset('assets/img/india-night.webp') }}" width="1560" height="680" fetchpriority="high" alt="India illuminated at night, with city lights tracing the country">
            <figcaption><span>Indian data, in context</span><span>SetuGeo API platform</span></figcaption>
        </figure>
        <a class="story-scroll" href="#journey"><span>Scroll to explore</span><span aria-hidden="true">↓</span></a>
    </section>

    <section class="story-thesis" id="journey" aria-labelledby="journey-title">
        <p class="story-kicker">Made for the steps your customers already take</p>
        <h2 id="journey-title">Give each workflow the Indian data it needs.</h2>
        <div class="story-examples" id="workflow">
            <div><span>PIN code</span><strong>302001</strong><small>Jaipur · Rajasthan</small><div class="story-example-samples" aria-label="Try a PIN code sample">@foreach(array_keys(config('public_examples.pincode-address.samples', [])) as $sampleKey)<button type="button" data-story-mode="0" data-key="{{ $sampleKey }}">Try {{ $sampleKey }}</button>@endforeach</div></div>
            <div><span>IFSC</span><strong>SBIN0000691</strong><small>State Bank of India · New Delhi Main Branch</small><div class="story-example-samples" aria-label="Try an IFSC sample">@foreach(array_keys(config('public_examples.banking-currency.samples', [])) as $sampleKey)<button type="button" data-story-mode="1" data-key="{{ $sampleKey }}">Try {{ $sampleKey }}</button>@endforeach</div></div>
            <div><span>Market reference</span><strong>Nifty 50</strong><small>Stored index data · may be delayed</small>@if(collect($benchmarks ?? [])->isEmpty())<small>No benchmark prices are available</small>@endif</div>
        </div>
    </section>

    <section class="story-platform wrap" id="platform" aria-labelledby="platform-title">
        <header class="story-section-heading">
            <p class="story-kicker">The SetuGeo platform</p>
            <h2 id="platform-title">A clear connection between data and the decision.</h2>
            <p>Choose the API group that fits the step in your product. Each group links to its current coverage and examples.</p>
            <a class="story-market-link" href="{{ route('apis', ['workflow' => 'marketplace']) }}#finder">Find an API for a marketplace workflow <span aria-hidden="true">↗</span></a>
        </header>

        <div class="story-capabilities" id="solutions">
            @foreach(config('solutions') as $slug => $product)
                @php
                    $sectionId = [
                        'pincode-address' => 'location',
                        'banking-currency' => 'banking',
                        'stocks-mutual-funds' => 'markets',
                        'rc-verification-challan' => 'vehicles',
                    ][$slug] ?? $slug;
                @endphp
                <article class="story-capability" id="{{ $sectionId }}">
                    <div class="story-capability-icon" aria-hidden="true">
                        @include('website.partials.solution-icon', ['i' => $loop->index])
                    </div>
                    <div class="story-capability-copy">
                        <h3>{{ $product['name'] }}</h3>
                        <p>{{ $product['summary'] }}</p>
                    </div>
                    <div class="story-capability-action">
                        @if(!empty($product['upcoming']))
                            <span class="story-coming">Coming soon</span>
                            <a href="{{ route('solutions.show', $slug) }}#interest">Register interest <span aria-hidden="true">↗</span></a>
                        @else
                            <a href="{{ route('solutions.show', $slug) }}">Explore this API group <span aria-hidden="true">↗</span></a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="story-commercial wrap" id="pricing" aria-labelledby="pricing-title">
        <div>
            <p class="story-kicker">Current monthly starting prices</p>
            <h2 id="pricing-title">Choose a plan for your data mix.</h2>
            <p>Compare plan coverage and credit allowances, or tell us what you’re building and how much API usage you expect.</p>
        </div>
        <div class="story-commercial-actions">
            <a class="story-button" href="{{ route('pricing') }}">See all plans <span aria-hidden="true">↗</span></a>
            <a class="story-text-link" href="{{ route('contact', ['subject' => 'API sales enquiry']) }}">Talk to sales <span aria-hidden="true">↗</span></a>
        </div>
        <div class="story-price-list" aria-label="Monthly starting prices by API group">
            @foreach(['pincode-address', 'banking-currency', 'stocks-mutual-funds'] as $slug)
                @php($startingPrice = $startingPrices[$slug] ?? null)
                <div>
                    <span>{{ config('solutions.'.$slug.'.name') }}</span>
                    @if($startingPrice !== null)
                        <strong>₹{{ number_format((float) $startingPrice, 0) }}<small>/ month</small></strong>
                    @else
                        <a href="{{ route('pricing') }}">See plan options <span aria-hidden="true">↗</span></a>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <section class="story-demo wrap" id="rest-api" aria-labelledby="demo-title">
        <header class="story-demo-heading">
            <div>
                <p class="story-kicker">A working sample</p>
                <h2 id="demo-title">See the response before you build.</h2>
            </div>
            <p>Try a public example, inspect the JSON, or copy a request for your own test environment. Samples run locally and use no credits.</p>
        </header>
        <div class="story-demo-workbench">
            @include('website.partials.explorer', ['page' => 'index', 'mode' => 0])
        </div>
        <a class="story-doc-link" href="{{ route('docs') }}#getting-started">Read the developer guide <span aria-hidden="true">↗</span></a>
    </section>

    <details class="story-plans wrap">
        <summary>Questions before integrating?</summary>
        @include('website.partials.questions')
    </details>

    @include('website.partials.sales')
</div>
@endsection

@push('styles')
<style>
.story-home{--story-amber:#ffae21;--story-white:#fff;--story-muted:#b8b8bc;--story-line:#343434;overflow:hidden}
.story-home .story-hero{min-height:calc(100svh - 84px);padding:clamp(18px,2.8vh,34px) 0 0;display:flex;flex-direction:column;align-items:center;text-align:center;position:relative;isolation:isolate}
.story-hero-copy{width:min(92%,1120px);position:relative;z-index:1}
.story-kicker{margin:0 0 20px;color:var(--story-amber);font-size:14px;font-weight:600;letter-spacing:.015em}
.story-hero h1{max-width:13ch;margin:0 auto;font-size:clamp(64px,6.3vw,118px);line-height:.92;letter-spacing:-.065em;font-weight:570;text-wrap:balance}
.story-hero-copy>p:not(.story-kicker){max-width:49ch;margin:26px auto 0;color:var(--story-muted);font-size:clamp(17px,1.45vw,22px);line-height:1.45}
.story-hero-copy>p.story-sample-note{margin:15px auto 0;font-size:14px;color:#8d8d92}
.story-actions{display:flex;align-items:center;justify-content:center;gap:30px;flex-wrap:wrap;margin-top:30px}
.story-button{min-height:54px;display:inline-flex;align-items:center;gap:28px;padding:0 22px;background:var(--story-amber);color:#050505!important;font-size:16px;font-weight:650;text-decoration:none!important}
.story-button:hover{background:#ffc257}
.story-text-link{min-height:44px;display:inline-flex;align-items:center;gap:10px;font-weight:550}
.story-india{position:relative;width:100%;height:clamp(300px,43vw,650px);margin:0;overflow:hidden;mask-image:linear-gradient(to bottom,transparent 0%,#000 13%,#000 78%,transparent 100%)}
.story-india:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,#030303 0%,transparent 34%,transparent 82%,#030303 100%),linear-gradient(0deg,#030303 0%,transparent 35%)}
.story-india img{display:block;width:100%;height:100%;object-fit:cover;object-position:right center;opacity:.8}
.story-india figcaption{position:absolute;z-index:1;left:5%;right:5%;bottom:15%;display:flex;justify-content:space-between;color:#fff;font-size:13px;letter-spacing:.01em}
.story-scroll{position:absolute;z-index:2;bottom:22px;left:50%;translate:-50% 0;display:flex;gap:12px;align-items:center;color:var(--story-muted);font-size:13px}
.story-scroll span+span{color:var(--story-amber);font-size:20px}
.story-thesis{width:min(90%,1220px);margin:0 auto;padding:clamp(72px,8vw,118px) 0 clamp(78px,8vw,118px);text-align:center}
.story-thesis h2{max-width:17ch;margin:0 auto;font-size:clamp(42px,6vw,88px);line-height:1.02;letter-spacing:-.055em;font-weight:540;text-wrap:balance}
.story-examples{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));margin-top:clamp(52px,7vw,96px);border-block:1px solid var(--story-line);text-align:left}
.story-examples>div{min-width:0;padding:24px clamp(18px,2.4vw,38px)}
.story-examples>div+div{border-left:1px solid var(--story-line)}
.story-examples span,.story-examples small{display:block;color:var(--story-muted)}
.story-examples span{font-size:14px}
.story-examples strong{display:block;margin:13px 0 8px;font-size:clamp(20px,2vw,28px);font-weight:560;letter-spacing:-.03em;overflow-wrap:anywhere}
.story-examples small{font-size:13px;line-height:1.4}
.story-example-samples{display:flex;flex-wrap:wrap;gap:7px;margin-top:12px}
.story-example-samples button{min-height:36px;padding:5px 9px;border:1px solid #454545;background:transparent;color:#eee;font:inherit;font-size:12px;cursor:pointer}
.story-example-samples button:hover,.story-example-samples button:focus-visible{border-color:var(--story-amber);color:var(--story-amber)}
.story-platform{padding-block:clamp(54px,6vw,90px)}
.story-section-heading{max-width:850px;margin:0 auto clamp(52px,7vw,90px);text-align:center}
.story-section-heading h2,.story-demo-heading h2,.story-commercial h2{margin:0;font-size:clamp(42px,5.2vw,76px);line-height:1;letter-spacing:-.055em;font-weight:540;text-wrap:balance}
.story-section-heading>p:last-child{max-width:54ch;margin:22px auto 0;color:var(--story-muted);font-size:18px}
.story-market-link{display:inline-flex;gap:9px;align-items:center;margin-top:22px;color:var(--story-amber);font-size:15px;min-height:44px}
.story-capabilities{border-top:1px solid var(--story-line)}
.story-capability{display:grid;grid-template-columns:60px minmax(0,1fr) minmax(220px,.65fr);align-items:center;gap:clamp(18px,3vw,46px);padding:clamp(28px,3.4vw,50px) 12px;border-bottom:1px solid var(--story-line);scroll-margin-top:100px}
.story-capability-icon svg{width:28px;height:28px;color:var(--story-amber)}
.story-capability h3{margin:0;font-size:clamp(27px,3.4vw,48px);font-weight:540;line-height:1.05;letter-spacing:-.045em}
.story-capability-copy p{max-width:58ch;margin:12px 0 0;color:var(--story-muted);font-size:16px}
.story-capability-action{display:flex;align-items:center;justify-content:space-between;gap:16px;color:var(--story-amber);font-size:15px}
.story-capability-action a{min-height:44px;display:inline-flex;align-items:center;gap:9px}
.story-coming{color:var(--story-muted);border:1px solid #555;padding:5px 9px;font-size:12px}
.story-demo{padding-block:clamp(56px,6vw,86px);border-top:1px solid var(--story-line)}
.story-demo-heading{display:grid;grid-template-columns:1.15fr .85fr;gap:8%;align-items:end;margin-bottom:46px}
.story-demo-heading h2{max-width:12ch}
.story-demo-heading>p{max-width:46ch;margin:0 0 4px;color:var(--story-muted);font-size:18px}
.story-demo-workbench{border-block:1px solid var(--story-line);padding:clamp(18px,3.3vw,48px) 0}
.story-demo-workbench .explorer{display:grid;grid-template-columns:minmax(0,1fr) minmax(340px,1.25fr);grid-template-rows:auto auto;gap:22px 5%;align-items:center;margin:0}
.story-demo-workbench .explorer>.tabs{grid-column:1/-1;grid-row:1}
.story-demo-workbench .explorer>.stage{grid-column:1;grid-row:2;height:clamp(280px,30vw,440px)}
.story-demo-workbench .explorer>.terminal{grid-column:2;grid-row:2}
.story-demo-workbench .explorer>.description{grid-column:1/-1;color:var(--story-muted)}
.story-demo-workbench .explorer .stage:before{content:"";position:absolute;inset:0;background:url('{{ asset('assets/img/network.webp') }}') center/contain no-repeat;opacity:.68;pointer-events:none}
.story-demo-workbench .explorer .stage canvas{z-index:1}
.story-demo-workbench .explorer .marker,.story-demo-workbench .explorer .stamp{z-index:2}
.story-demo-workbench .explorer .terminal{background:#101010}
.story-doc-link{display:inline-flex;align-items:center;gap:10px;margin-top:22px;color:var(--story-amber);font-weight:550}
.story-commercial{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:40px;align-items:end;padding-block:clamp(64px,8vw,120px);border-top:1px solid var(--story-line)}
.story-commercial h2{max-width:14ch}
.story-commercial>div:first-child>p:last-child{max-width:58ch;margin:18px 0 0;color:var(--story-muted);font-size:17px}
.story-commercial-actions{display:flex;align-items:center;gap:24px;flex-wrap:wrap;padding-bottom:4px}
.story-price-list{grid-column:1/-1;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));margin-top:4px;border-block:1px solid var(--story-line)}
.story-price-list>div{display:grid;gap:10px;padding:22px 24px}
.story-price-list>div+div{border-left:1px solid var(--story-line)}
.story-price-list>div>span{color:var(--story-muted);font-size:14px}
.story-price-list strong{font-size:clamp(24px,3vw,38px);font-weight:560;letter-spacing:-.04em}
.story-price-list strong small{margin-left:7px;color:var(--story-muted);font-size:13px;font-weight:450;letter-spacing:0}
.story-price-list a{align-self:center;min-height:44px;color:var(--story-amber)}
.story-plans{padding:18px 0;border-block:1px solid var(--story-line)}
.story-plans>summary{min-height:48px;font-size:16px;font-weight:550}
.story-home .sg-sales{border-top:1px solid var(--story-line)}
@media(max-width:900px){
 .story-home .story-hero{min-height:auto;padding-top:clamp(54px,9vh,92px)}
 .story-hero h1{font-size:clamp(58px,9vw,86px)}
 .story-india{height:clamp(300px,55vw,480px)}
 .story-examples{grid-template-columns:1fr}
 .story-examples>div+div{border-left:0;border-top:1px solid var(--story-line)}
 .story-capability{grid-template-columns:42px minmax(0,1fr);gap:10px 20px}
 .story-capability-action{grid-column:2;justify-content:flex-start}
 .story-demo-heading{grid-template-columns:1fr;gap:18px}
 .story-demo-workbench .explorer{grid-template-columns:1fr;grid-template-rows:auto}
 .story-demo-workbench .explorer>.tabs,.story-demo-workbench .explorer>.stage,.story-demo-workbench .explorer>.terminal,.story-demo-workbench .explorer>.description{grid-column:1;grid-row:auto}
 .story-demo-workbench .explorer>.stage{height:clamp(240px,48vw,400px)}
 .story-commercial{grid-template-columns:1fr;align-items:start}
 .story-price-list{grid-template-columns:1fr;margin-top:20px}
 .story-price-list>div{padding:17px 8px}
 .story-price-list>div+div{border-left:0;border-top:1px solid var(--story-line)}
}
@media(max-width:600px){
 .story-home .story-hero{padding-top:52px}
 .story-kicker{font-size:13px;margin-bottom:16px}
 .story-hero h1{max-width:11ch;font-size:clamp(48px,13.3vw,68px);line-height:.94}
 .story-hero-copy>p:not(.story-kicker){max-width:33ch;margin-top:19px;font-size:16px}
 .story-actions{flex-direction:column;gap:7px;margin-top:23px}
 .story-india{width:112%;height:300px;margin-top:28px}
 .story-india img{object-position:76% center}
 .story-india figcaption{left:7%;right:7%;bottom:13%;font-size:11px}
 .story-scroll{bottom:12px;white-space:nowrap}
 .story-thesis{padding-block:78px 92px}
 .story-thesis h2,.story-section-heading h2,.story-demo-heading h2,.story-commercial h2{font-size:clamp(38px,10vw,52px)}
 .story-examples{margin-top:34px}
 .story-examples>div{padding:18px 6px}
 .story-capability{padding-block:24px;gap:8px 14px}
 .story-capability-icon svg{width:24px;height:24px}
 .story-capability-action{font-size:14px}
 .story-demo-workbench .explorer>.stage{height:240px}
 .story-commercial-actions{align-items:flex-start;flex-direction:column;gap:9px}
}
</style>
@endpush
