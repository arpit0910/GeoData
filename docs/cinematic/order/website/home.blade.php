@extends('layouts.public')
@section('title', 'SetuGeo Geographic Data API | Banking, Stocks & Mutual Funds')
@section('meta_description', 'Explore SetuGeo APIs for PIN codes, address details, bank branches, currency conversion, stocks and mutual funds. Compare plans or talk to sales.')
@section('meta_keywords', 'pincode API, address lookup, IFSC API, currency conversion, Indian stock market API, mutual fund API')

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
  "description": "Geographic, banking, currency, and Indian market data APIs for developers.",
  "publisher": {
    "@id": "{{ route('home') }}#organization"
  }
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

@push('styles')
<link rel="stylesheet" href="/film.css">
<link rel="preload" href="/assets/img/india-night.webp" as="image">
<noscript><style>.film .carrier,.film fieldset,.film select,.film #copy{display:none}.film .beat{min-height:auto;padding-block:110px}.film .beat>div{background:#050506;padding:20px}</style></noscript>
@endpush
@push('scripts')
<script defer src="/assets/vendor/gsap.min.js"></script>
<script defer src="/assets/vendor/ScrollTrigger.min.js"></script>
<script defer src="/film.js"></script>
@endpush
@section('content')
@php($products=array_keys(config('solutions')))
<div class="film {{ request('cut')==='wide'?'wide':'' }}">
<div id="solutions" class="reel">
    <div class="scene-frame"><div class="backdrop" aria-hidden="true">
        <div class="sky">
            <img src="/assets/img/india-night.webp" width="1560" height="520" fetchpriority="high" alt="">
            <svg viewBox="0 0 1560 520" fill="none">
                <g stroke="#ffc571" stroke-width="1.1">
                    <path d="M1084 246Q1000 70 1170 101Q1340 28 1394 192Q1350 345 1171 342Q1055 355 1084 246Z"/>
                    <path d="M1084 246Q1220 102 1394 192M1170 101Q1270 200 1171 342"/>
                </g>
                @foreach([[1084,246],[1170,101],[1394,192],[1171,342]] as [$x,$y])
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="13" stroke="#fff1bc"/>
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="5" fill="white"/>
                @endforeach
                <circle id="radar" r="26" stroke="#ffc259" stroke-width="2" cx="1084" cy="246"/>
                <circle id="signal" cx="1084" cy="246" r="5" fill="#fff"/>
            </svg>
        </div>
        @foreach(['pincode-address','banking-currency','rc-verification-challan'] as $photo)
        <img class="scene-photo" src="/assets/img/{{ $photo }}-880.webp" srcset="/assets/img/{{ $photo }}-480.webp 480w, /assets/img/{{ $photo }}-880.webp 880w" sizes="100vw" fetchpriority="low" alt="">
        @endforeach
    </div>
    </div>
    <section id="network" class="lead">
        <div>
            <small>SetuGeo &nbsp; / &nbsp; India data APIs</small>
            <h1>From PIN code<br><em>to payout.</em></h1>
            <p>Follow one order through two API calls. Fill in a delivery city, then find the seller’s bank branch.</p>
            <div class="buttons"><a class="amber" href="#location">Follow the order ↓</a><a href="{{ route('apis') }}">All APIs ↗</a></div>
        </div>
        <nav aria-label="Order chapters">
        @foreach(['location'=>'Checkout','banking'=>'Payout','workflow'=>'Dispatch','rest-api'=>'Integration'] as $link=>$name)
            <a href="#{{ $link }}"><span>0{{ $loop->iteration }}</span>{{ $name }}</a>
        @endforeach
        </nav>
    </section>
    <div class="sequence">
        <aside class="carrier" aria-hidden="true">
            <div class="package">
                <div class="carton" aria-hidden="true"><i></i></div>
                <div class="ticket">
                    <header>SetuGeo <span>Sample order</span></header>
                    <div class="address">
                        <span>Deliver to</span>
                        <b data-city>Jaipur</b>
                        <div><span data-region>Rajasthan</span> · <strong data-pin>302001</strong></div>
                    </div>
                    <div class="pending">Next &nbsp; / &nbsp; Seller IFSC</div>
                    <div class="beneficiary">
                        <span>Seller’s bank</span>
                        <b data-bank>State Bank of India</b>
                        <div data-branch>New Delhi Main Branch</div>
                        <strong data-ifsc>SBIN0000691</strong>
                    </div>
                    <div class="barcode" aria-hidden="true"></div>
                </div>
            </div>
        </aside>
        @foreach(['Location','Banking'] as $i=>$name)
        @php([$path,$samples]=$items[$name])
        <section id="{{ strtolower($name) }}" class="beat" data-set="{{ $name }}">
            <div>
            @if(!$i)
                <small>01 &nbsp; / &nbsp; Customer checkout</small>
                <h2>Six digits.<br><em>A city appears.</em></h2>
                <p>Choose a sample PIN. SetuGeo returns the city and state, so your customer only needs to confirm the street and building.</p>
            @else
                <small>02 &nbsp; / &nbsp; Seller payout</small>
                <h2>Next, find<br><em>the branch.</em></h2>
                <p>The parcel is going to <strong data-city>Jaipur</strong>. Look up the seller’s IFSC to show the bank before a payout. Account ownership requires a separate check.</p>
            @endif
            <fieldset><legend>Sample {{ $i?'IFSC':'PIN code' }}</legend>
                @foreach($samples as $key=>$row)
                <button data-key="{{ $key }}" aria-pressed="{{ $loop->first?'true':'false' }}">{{ $key }}</button>
                @endforeach
            </fieldset>
            <output aria-live="polite">{{ $i?'State Bank of India · New Delhi':'Jaipur · Rajasthan' }}</output>
            <a class="text-link" href="{{ route('solutions.show',$products[$i]) }}">Explore {{ $i?'banking':'address' }} APIs ↗</a>
            </div>
        </section>
        @endforeach
        <section id="workflow" class="beat">
            <div>
            <small>03 &nbsp; / &nbsp; Dispatch</small>
            <h2>One order.<br><em>Two answers.</em></h2>
            <p>Send the parcel to <strong data-city>Jaipur</strong>. Review the seller’s payout details with <strong data-bank>State Bank of India</strong>. Your team decides when to ship and pay.</p>
            <div class="buttons"><a href="#rest-api" class="amber">See the code ↓</a><a href="{{ route('apis',['workflow'=>'marketplace']) }}#finder">Build this flow ↗</a></div>
            </div>
        </section>
    </div>
</div>
<section id="rest-api" class="source">
    <div><small>04 &nbsp; / &nbsp; Integration</small><h2>The calls behind<br><em>this order.</em></h2>
    <p>Inspect your selected sample response. Use a bearer token when calling SetuGeo from your server.</p>
    <a class="text-link" href="{{ route('apis') }}#playground">Try code in five languages ↗</a></div>
    <div class="console">
        <label>Sample endpoint<select id="endpoint"><option>Location</option><option>Banking</option></select></label>
        <code id="request">GET /api/v1/pincode/302001</code>
        <pre id="response">{{ json_encode(reset($items['Location'][1]),JSON_PRETTY_PRINT) }}</pre><button id="copy">Copy sample JSON</button>
    </div>
</section>
<div class="beyond">
    <section id="markets"><small>Investing &nbsp; / &nbsp; Stored sample</small><h2>Read the market.</h2>
    <label>Index or fund<select id="instrument">
    @foreach(['Stocks','Funds'] as $set)
        @foreach($items[$set][1] as $key=>$sample)
        <option value="{{ $set.'|'.$key }}">{{ $sample[0]['name'] ?? $sample[0]['scheme_name'] }}</option>
        @endforeach
    @endforeach
    </select></label>
    <div id="quote" aria-live="polite">No stored price available.</div>
    <a class="text-link" href="{{ route('solutions.show',$products[2]) }}">Stocks &amp; mutual funds ↗</a></section>
    <section id="vehicles"><small>Fleet &nbsp; / &nbsp; Coming soon</small><h2>Before the first trip.</h2>
    <p>We’re planning RC verification and traffic challan lookups for fleet teams. Tell us what you need to check before assigning a vehicle.</p>
    <a class="text-link" href="{{ route('solutions.show',$products[3]) }}#interest">Register interest ↗</a></section>
</div>

<section id="pricing">
<div class="copy"><small>Plans</small><h2>Start with<br><em>1,000 credits.</em></h2>
<p>Free monthly credits cover Indian PIN code and IFSC lookups. For other APIs, compare paid access or talk to sales.</p>
<div class="buttons"><a class="amber" href="{{ route('register') }}">Get started free ↗</a><a href="{{ route('contact',['subject'=>'Enterprise sales enquiry']) }}">Talk to sales ↗</a></div></div>
<form class="record handoff" method="get" action="{{ route('pricing') }}#estimate">
    <small>Plan calculator</small>
    <label>Which APIs will you use?
        <select name="products">
            <option value="pincode-address,banking-currency">Checkout and payouts</option>
            @foreach(config('solutions') as $slug=>$product)
                @empty($product['upcoming'])
                    <option value="{{ $slug }}">{{ $product['name'] }}</option>
                @endempty
            @endforeach
        </select>
    </label>
    <label>Successful requests per month
        <input name="volume" type="number" min="1" max="999999999" value="10000" required>
    </label>
    <button type="submit" class="primary">Compare plans →</button>
</form>
</section>

</div>
<script type="application/json" id="samples">@json($items)</script>

<div class="after-story">
@include('subscriptions.catalog')
@include('website.partials.questions')
@include('website.partials.sales')
</div>
@endsection
