<!doctype html>
<html lang="en">
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="preload" as="font" type="font/woff2" href="inter.woff2" crossorigin><link rel="icon" href="favicon.png"><meta name="description" content="Explore SetuGeo APIs for Indian locations, bank branches, equity indices and mutual funds."><meta name="robots" content="noindex,nofollow"><title>{{ in_array($page, ["index","atlas"]) ? "SetuGeo | Data APIs for India" : ucfirst($page)." | SetuGeo" }}</title>
<link rel="stylesheet" href="design.css">
<body class="{{ $page }}">
@php($page = $page === "atlas" ? "index" : $page)
<a href="#main" class="skip">Skip to content</a>
<header><div class="wrap bar">
<a href="index.html"><img src="logo.png" fetchpriority="low" width="138" alt="SetuGeo"></a>
<details class="mobile"><summary aria-controls="primary">Menu</summary></details>
<nav id="primary">
<details class="products"><summary>Solutions <span>⌄</span></summary>
<section class="menu">
@foreach(config('solutions') as $slug=>$entry)
<a href="{{ $loop->first?'location.html':route('solutions.show',$slug) }}"><strong>{{ $entry['name'] }} ↗</strong><small>{{ $entry['summary'] }}</small></a>
@endforeach
<a href="docs.html">API reference →</a><a href="pricing.html">Compare plans →</a>
</section></details>
@foreach(['docs'=>'Docs','pricing'=>'Pricing','market'=>'Live Market'] as $file=>$label)
<a href="{{ $file }}.html" @if($page===$file) aria-current="page" @endif>{{ $label }}</a>
@endforeach
<a href="{{ route('technology-news.index') }}">Technology News</a><a href="{{ route('about') }}">About</a><a href="{{ route('contact') }}">Contact</a>
<a class="login" href="{{ route('login') }}">Log in</a>
</nav>
<a href="{{ route('register') }}" class="button white">Get started ↗</a>
</div></header>
<main id="main">
@if(in_array($page,['index','location','docs']))
<noscript><style>.lab .stage,.lab .tabs,.lab button,.desk,.receipt .tabs{display:none}</style><p class="wrap">Interactive samples need JavaScript. <a href="{{ route('docs') }}">Read the API examples</a>.</p></noscript><script type="application/json" id="samples">@json($items)</script>
@endif
@if($page==='index' || $page==='location')
<section class="wrap hero">
<div class="copy">
@if($page==='index')
<h1>Build with <br>India’s <em>data</em></h1>
<p>Connect your app to Indian PIN codes, bank branches, stock indices and mutual funds with SetuGeo APIs.</p>
<div class="actions"><a class="button" href="{{ route('register') }}">Start building <span>↗</span></a><a href="docs.html">Read the docs <span>→</span></a></div>
<div class="aside">Planning a larger integration? <a href="{{ route('contact',['subject'=>'API sales enquiry']) }}">Talk to sales ↗</a></div>
@else
<a class="mono" href="index.html">← All products</a>
<h1>From PIN to <em>place.</em></h1>
<p>Start with the PIN code. Suggest a city and state, then let the customer confirm the rest of their address.</p>
<div class="actions"><a class="button" href="{{ route('contact',['subject'=>'Sales enquiry - Pincode and Address APIs']) }}">Talk to sales ↗</a><a href="docs.html">API reference →</a></div>
@endif
</div>
<section class="lab" aria-label="Sample API explorer">
@if($page==='index')
<div class="tabs">@foreach($items as $name=>$item)<button data-tab="{{ $loop->index }}" aria-pressed="{{ $loop->first?'true':'false' }}">{{ $name }}</button>@endforeach</div>
@else
<h2>Try a PIN code</h2>
@endif
<div class="stage">
<canvas aria-hidden="true"></canvas>
<div class="marker"><b>Jaipur</b><small>Rajasthan · IN</small></div>
<div class="stamp">Illustrative map</div>
</div>
<div class="terminal">
@if($page==='location')<div class="address"><small>Delivery address preview</small><h3 data-address></h3><span data-region></span></div>@endif
<div class="endpoint"><strong>GET</strong><code>/api/v1/<span data-path>pincode/</span></code><select aria-label="Request parameter"><option>302001</option><option>400001</option></select><button data-copy>Copy</button></div>
<div class="result"><div><button data-output="json" aria-pressed="true">Response</button><button data-output="curl" aria-pressed="false">cURL</button><small>200 OK · Sample</small></div>
<pre aria-live="polite">{{ json_encode(['success'=>true,'data'=>$items['Location'][1][302001]]) }}</pre></div>
</div>
<div class="description"></div>
</section>
</section>
@if($page==='index')
<div class="rail"><div class="wrap"><b>REST / JSON</b><b>1,000 <span>free monthly credits</span></b><b>Bearer <span>authentication</span></b><a href="docs.html">Developer guide ↗</a></div></div>
@include('concept::journey')
@else
<section class="wrap directory"><h2>From PIN to checkout</h2>
@foreach(['Look up the PIN'=>'Choose an example PIN above to inspect the location response.','Prefill the form'=>'Use the city, state and country fields to reduce typing.','Confirm delivery details'=>'Ask for a building and street before saving the address.'] as $step=>$detail)
<div><code>0{{ $loop->iteration }}</code><strong>{{ $step }}</strong><span>{{ $detail }}</span></div>
@endforeach</section>
@endif
@elseif($page==='pricing')
<section class="wrap inner">
<h1>Plans by <em>product</em></h1><p>Start with 1,000 free monthly credits for IFSC and India PIN code lookups. <a href="{{ route('register') }}">Create an account ↗</a></p>
<div class="tabs">@foreach($cycles as $key=>$plans)<button data-cycle="{{ $key }}" aria-pressed="{{ $key==='monthly'?'true':'false' }}">{{ ucfirst($key) }}</button>@endforeach</div>
@foreach($cycles as $key=>$plans)
<section id="{{ $key }}" @if($key==='yearly') hidden @endif>
@foreach($plans as $plan)
<div class="plan">
<div><h3>{{ $plan->name }}</h3><small>{{ $plan->terms }}</small></div>
<div><b>{{ is_null($plan->api_hits_limit)?'Unlimited':number_format($plan->api_hits_limit) }}</b><small>Credits / month</small></div>
<div class="amount">₹{{ rtrim(rtrim(number_format($plan->amount-$plan->discount_amount,2),'0'),'.') }} <small>/ {{ $key==='monthly'?'mo':'yr' }}</small></div>
<a href="{{ route('pricing',['plan'=>$plan->id,'billing'=>$key]) }}#plan-{{ $plan->id }}">View plan →</a>
</div>
@endforeach
</section>
@endforeach
<div class="actions"><a class="button" href="{{ route('contact',['subject'=>'Enterprise sales']) }}">Talk to sales ↗</a> <a href="{{ route('pricing') }}">Full comparison →</a></div>
</section>
@elseif($page==='market')
<section class="wrap inner"><h1>Indian markets</h1>
<div class="tabs">@foreach(['index'=>'Overview','indices'=>'Indices','stocks'=>'Stocks','mutual-funds'=>'Mutual funds','news'=>'News','fundamentals'=>'Fundamentals'] as $route=>$label)<a href="{{ route('market.'.$route) }}" @if($loop->first) aria-current="page" @endif>{{ $label }}</a>@endforeach</div>
<h2>Index closes</h2><p>Stored observations · Prices may be delayed</p>
@forelse($benchmarks as $bench)
<div class="ticker"><h3>{{ $bench['name'] }}<small>{{ $bench['asOf'] }}</small></h3><b>{{ number_format($bench['price'],2) }}</b>
@php($move=$bench['change'])
<span class="{{ $move<0?'down':'up' }}">{{ $move===null?'—':sprintf('%+.2f%%',$move) }}</span>
<div class="delta" style="--delta:{{ min(50,abs($move??0)*45) }}%"></div>
<a href="{{ $bench['detail']?route('market.indices.show',$bench['code']):route('market.indices') }}">Indices ↗</a></div>
@empty <p>There are no recent closes to show.</p> @endforelse
<p>Bars compare daily percentage moves against zero. History needs at least two closes.</p>
<a class="button" href="{{ route('market.live') }}">Open live tracker ↗</a></section>
@elseif($page==='docs')
<section class="wrap guide">
<aside><label>API reference<input type="search" placeholder="Search endpoints" aria-label="Search endpoints"></label>
@foreach(['core-api'=>'PIN code lookup','banking-api'=>'Banking & currency','equity-api'=>'Equities','mf-api'=>'Mutual funds','authentication'=>'Authentication','getting-started'=>'Quick start','playground'=>'Playground'] as $id=>$label)<a href="{{ route('docs') }}#{{ $id }}">{{ $label }}</a>@endforeach</aside>
<article><small>Location / Postal data</small><h1>PIN code lookup</h1><p>Retrieve the city, state and country associated with a postal code.</p>
<code><em>GET</em> /api/v1/pincode/{pincode}</code>
<h3>Path parameter</h3><b>pincode</b> · string · required<p>Postal code to look up. Try 302001 for Jaipur.</p>
<h3>Authentication</h3><p>Send an API token in the Authorization header. Requests require the address subscription.</p>
<a href="{{ route('docs') }}#authentication">Authentication guide →</a></article>
<section class="terminal"><div class="endpoint">Request · cURL<button data-copy>Copy</button></div>
<pre>curl https://setugeo.com/api/v1/pincode/302001 \
  -H "Authorization: Bearer $TOKEN"</pre>
<div class="result"><strong>200 OK · Example response</strong><pre>{{ json_encode(['success'=>true,'data'=>$items['Location'][1][302001]],JSON_PRETTY_PRINT) }}</pre></div></section>
</section>
@else
<section class="wrap inner"><h1>SetuGeo <em>design system</em></h1><div class="swatches">
@foreach(['Canvas'=>'#030303','Surface'=>'#111111','Rule'=>'#292929','Muted'=>'#b2b2b7','Text'=>'#ffffff','Action'=>'#ffae21'] as $label=>$color)
<div><div style="background:{{ $color }}"></div>{{ $label }}<small>{{ $color }}</small></div>
@endforeach</div><h2>Inter Variable · 48–104</h2><p>Body · 18–21 px. Use amber for the next action, selected data and the map marker.</p><code>GET /api/v1/pincode/302001</code>
<div class="actions"><a class="button" href="index.html">Start building ↗</a><a href="docs.html">Read the docs →</a></div></section>
@endif
</main>
<footer class="wrap"><a href="{{ route('about') }}">About</a><a href="{{ route('privacy') }}">Privacy</a><a href="{{ route('terms') }}">Terms</a><a href="index.html">SetuGeo</a><a href="system.html">Design system</a><a href="pricing.html">Pricing</a><a href="{{ route('contact') }}">Contact ↗</a></footer>
<script defer src="demo.js"></script>@if($page==='index')<script defer src="examples.js"></script>@endif</body></html>
