<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>India’s data. Your next product. | SetuGeo</title>
<meta name="robots" content="noindex,nofollow"><meta name="description" content="Test Indian PIN codes, IFSC records and market data in a SetuGeo REST API walkthrough.">
<link rel="icon" href="favicon.png"><link rel="preload" as="font" href="inter.woff2" crossorigin>
<style>{!! file_get_contents(base_path('docs/cinematic/story.css')) !!}</style>
<script fetchpriority="low" defer src="gsap.min.js"></script><script fetchpriority="low" defer src="ScrollTrigger.min.js"></script><script fetchpriority="low" defer src="story.js"></script>
<noscript><style>form,.picks,.record button,label,.nodes,#stage{display:none}section{min-height:auto!important;padding-block:110px!important;gap:18px!important}</style></noscript>
</head>
<body>
@php
$chapters=['Network','Location','Banking','Markets','Vehicles','REST API','Workflow','Pricing'];
$products=array_keys(config('solutions'));
@endphp
<a class="skip" href="#location">Skip to API examples</a>
<header>
<a href="#network"><img fetchpriority="low" alt="SetuGeo" src="logo.png" width="134"></a>
<nav aria-label="Main"><a href="#location">Explore APIs</a><a href="#pricing">Pricing</a><a href="{{ route('docs') }}">Docs ↗</a><a href="{{ route('market.index') }}">Live Market ↗</a></nav>
<a class="sales" href="{{ route('contact',['subject'=>'API sales enquiry']) }}">Talk to sales ↗</a>
<details><summary>Menu</summary><div>
@foreach($chapters as $label)<a href="#{{ Str::slug($label) }}">{{ $label }}</a>@endforeach
<a href="{{ route('docs') }}">Documentation ↗</a><a href="{{ route('login') }}">Log in ↗</a>
</div></details>
</header>
<main>
<div id="stage" aria-hidden="true"><canvas></canvas><div class="car">@include('website.partials.fleet')</div></div>
<section id="network">
<div class="intro">
<h1>India’s data.<br><em>Your next product.</em></h1>
<p>Build with SetuGeo REST APIs for Indian addresses, bank branches, stocks and mutual funds.</p>
<div class="actions"><a href="#location" class="primary">Explore APIs ↓</a><a href="{{ route('register') }}">Get started free ↗</a></div>
</div>
<div class="nodes">
<a href="#location">Jaipur<span>PIN · 302001</span></a>
<a href="#banking">New Delhi<span>IFSC · SBIN0000691</span></a>
<a href="#markets">Mumbai<span>Indices &amp; funds</span></a>
</div>
</section>
@foreach(['Location','Banking'] as $i=>$name)
@php([$path,$samples]=$items[$name])
<section id="{{ strtolower($name) }}" class="lookup" data-set="{{ $name }}">
<div class="copy">
<small>0{{ $i+1 }} / {{ $name }} · Sample lookup</small>
<h2>{!! $i?'Check the branch<br><em>before you pay.</em>':'Six digits.<br><em>A faster checkout.</em>' !!}</h2>
<p>{{ $i?'Show the bank and branch behind an IFSC before saving a beneficiary.':'Use a PIN code to suggest the city and state. Let the shopper confirm their street address.' }}</p>
<form>
<label>{{ $i?'IFSC':'PIN code' }} <input autocomplete="off" value="{{ array_key_first($samples) }}" maxlength="{{ $i?11:6 }}" @if(!$i) inputmode="numeric" @endif></label>
<button class="primary">Look up →</button>
</form>
<div class="picks">Samples @foreach($samples as $key=>$row)<button data-key="{{ $key }}">{{ $key }}</button>@endforeach</div>
<a class="more" href="{{ route('solutions.show',$products[$i]) }}">Explore {{ $name }} APIs ↗</a>
</div>
<div class="record">
<code>GET /api/v1/<span>{{ $path.array_key_first($samples) }}</span></code>
<output aria-live="polite">@foreach(reset($samples) as $field=>$value)<div><span>{{ str_replace('_',' ',$field) }}</span>{{ $value }}</div>@endforeach</output>
</div>
</section>
@endforeach
<section id="markets">
<div class="copy">
<small>03 / Markets · Stored data, may be delayed</small>
<h2>Make price moves<br><em>mean something.</em></h2>
<p>Compare an index close with its daily range, or check a mutual fund’s published net asset value.</p>
<label>Market record
<select id="instrument">
@foreach(['Stocks','Funds'] as $set)
@foreach($items[$set][1] as $key=>$sample)
<option value="{{ $set.'|'.$key }}">{{ $sample[0]['name'] ?? $sample[0]['scheme_name'] }}</option>
@endforeach
@endforeach
</select></label>
<a class="more" href="{{ route('solutions.show',$products[2]) }}">Explore stocks &amp; funds ↗</a>
</div>
<div class="record" id="quote" aria-live="polite">
@forelse($items['Stocks'][1] as $rows)<b>{{ $rows[0]['name'] }} · {{ $rows[0]['close'] }}</b> {{ $rows[0]['updated_at'] }} @break
@empty No dated index records available. @endforelse
</div>
</section>
<section id="vehicles">
<div class="copy"><small>04 / Vehicle data · Coming soon</small>
<h2>Planning a<br><em>fleet check?</em></h2>
<p>We’re planning registration certificate and traffic challan lookups. Tell us what you need to verify before adding a vehicle.</p>
<a class="primary" href="{{ route('solutions.show',$products[3]) }}#interest">Register interest ↗</a></div>
</section>
<section id="rest-api">
<div class="copy"><small>05 / Developer experience</small><h2>From a request<br><em>to a record.</em></h2>
<p>Send a GET request with a bearer token. Read the JSON response in your application.</p>
<label>Sample endpoint<select id="endpoint"><option>Location</option><option>Banking</option></select></label>
<a class="more" href="{{ route('docs') }}">Open API reference ↗</a></div>
<div class="record"><code id="request">GET /api/v1/pincode/302001</code><pre id="response">{{ json_encode(reset($items['Location'][1]),JSON_PRETTY_PRINT) }}</pre><button id="copy">Copy sample JSON</button></div>
</section>
<section id="workflow">
<div class="copy"><small>06 / Checkout workflow</small><h2>Less typing.<br><em>One final check.</em></h2>
<p>Choose a sample PIN. SetuGeo supplies the locality details. Your store applies its own delivery rules.</p>
<label>Delivery PIN<select id="delivery">@foreach($items['Location'][1] as $pin=>$row)<option>{{ $pin }}</option>@endforeach</select></label></div>
<div class="record"><small>Delivery address · Sample</small><h3 id="destination" aria-live="polite">Jaipur, Rajasthan</h3><p>Confirm street and building number before continuing.</p><a class="more" href="#pricing">Compare access →</a></div>
</section>
<section id="pricing">
<div class="copy"><small>07 / Plans</small><h2>Start with<br><em>1,000 credits.</em></h2>
<p>Free monthly credits cover Indian PIN code and IFSC lookups. For other APIs, compare paid access or talk to sales.</p>
<div class="actions"><a class="primary" href="{{ route('register') }}">Get started free ↗</a><a href="{{ route('contact',['subject'=>'Enterprise API enquiry']) }}">Talk to sales ↗</a></div></div>
<div class="record"><small>Monthly plans · INR</small>
@foreach($cycles['monthly'] as $plan)
<a class="plan" href="{{ route('pricing',['plan'=>$plan->id]) }}#plan-{{ $plan->id }}"><span>{{ $plan->name }}<sub>{{ $plan->api_hits_limit===null?'Unlimited':number_format($plan->api_hits_limit) }} credits</sub></span>₹{{ number_format($plan->amount-$plan->discount_amount,2) }} ↗</a>
@endforeach
@if($temporaryCheckoutEnabled)<p>Payment collection is temporarily disabled.</p>@endif
<a class="more" href="{{ route('pricing') }}">Compare monthly and yearly plans ↗</a></div>
</section>
</main>
<footer><nav aria-label="Journey">@foreach($chapters as $label)<a href="#{{ Str::slug($label) }}"><span>0{{ $loop->index+1 }}</span>{{ $label }}</a>@endforeach</nav></footer>
<script type="application/json" id="samples">@json($items)</script>
</body></html>
