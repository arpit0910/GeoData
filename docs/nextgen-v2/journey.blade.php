@php
$steps = [
    ['Location','A shorter checkout','Enter a PIN code to suggest the city and state. Ask the shopper to confirm the street and building.','GET /api/v1/pincode/302001'],
    ['Banking','Check the branch before a transfer','Show the bank behind an IFSC before saving a beneficiary. For international invoices, use the currency conversion endpoint.','GET /api/v1/bank/ifsc/SBIN0000691'],
    ['Markets','Put price moves in context','Compare stock indices with their daily range. Add a scheme’s published NAV to an investment watchlist.','GET /api/v1/indices/snapshot'],
    ['Vehicles','Plan a fleet check','Tell us which registration details or outstanding traffic challans you need to check during vehicle onboarding.','Coming soon · No API access yet'],
];
@endphp
<section class="journey wrap" id="solutions">
<nav aria-label="Product chapters" class="track">
@foreach($steps as $i=>$step)<a href="#step-{{ $i }}">0{{ $i+1 }} <span>{{ $step[0] }}</span></a>@endforeach
</nav>
@foreach(config('solutions') as $slug=>$product)
@php($i=$loop->index)
<article id="step-{{ $i }}" class="chapter">
<div><small>{{ $product['name'] }}</small><h2>{{ $steps[$i][1] }}</h2>
<p>{{ $steps[$i][2] }}</p>
<code>{{ $steps[$i][3] }}</code>
<a href="{{ $i===0?'location.html':route('solutions.show',$slug).($i===3?'#interest':'') }}">{{ $i===3?'Register interest':'Explore '.$steps[$i][0].' APIs' }} →</a>
</div>
<div class="scene">
@switch($i)
@case(0)
<div class="receipt"><small>Shipping address · Sample</small>
<div class="tabs">@foreach($items['Location'][1] as $key=>$row)<button data-post="{{ $key }}" aria-pressed="{{ $loop->first?'true':'false' }}">{{ $key }}</button>@endforeach</div>
<h3 id="city" aria-live="polite">Jaipur, Rajasthan</h3><span>India</span>
<svg viewBox="0 0 500 86" aria-hidden="true"><path d="M6 42H200l30-30h62l60 60h64l30-30h48" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="446" cy="42" r="6"/><circle cx="6" cy="42" r="5"/></svg>
<small>PIN code → City and state → Customer confirmation</small></div>
@break
@case(1)
<div class="branch"><small>IFSC breakdown</small>
<div class="digits"><em>SBIN</em><span>0</span><span>000691</span></div>
<div class="digits"><small>Bank</small><small>Reserved</small><small>Branch</small></div>
<details open><summary>Branch record · Sample</summary>
<h3>{{ $items['Banking'][1]['SBIN0000691']['bank_name'] }}</h3>
<span>{{ $items['Banking'][1]['SBIN0000691']['branch'] }}</span></details></div>
@break
@case(2)
<div class="closes"><small>Stored index values · May be delayed</small>
@forelse($benchmarks as $b)
<div><span>{{ $b['name'] }}</span><strong>{{ number_format($b['price'],2) }}</strong>
<span class="{{ $b['change'] < 0 ? 'down':'up' }}">{{ $b['change']===null?'—':sprintf('%+.2f%%',$b['change']) }}</span></div>
<small>{{ $b['asOf'] }}</small>
@empty <p>No observations available</p> @endforelse
<a href="market.html">View market overview ↗</a></div>
@break
@default
<div class="fleet">
<svg viewBox="0 0 480 164" role="img" aria-label="Planned vehicle registration check"><g stroke="currentColor" stroke-width="2" fill="none">
<path d="M32 120V69L56 57 92 18Q100 9 125 9H252Q277 9 292 19L366 61 424 74Q442 78 447 93L452 125H414M325 125H146M61 125H32M92 58H334L276 22H124Z M202 22V59M223 62V114M92 68H314L326 102M234 77H252M114 77H132M401 81L430 92H404Z"/>
@foreach([104,370] as $x)<circle cx="{{ $x }}" cy="121" r="33"/><circle cx="{{ $x }}" cy="121" r="16"/>@endforeach
</g><path stroke="#ffae21" stroke-width="2" stroke-dasharray="5 5" d="M0 121H480M104 0V164M370 0V164"/></svg>
<details><summary>Planned checks · Coming soon</summary><p>Registration certificate details and challan lookups. Coverage and launch date remain unconfirmed.</p></details></div>
@endswitch
</div>
</article>
@endforeach
</section>
<section class="workshop wrap" id="playground">
<h2>Try a request</h2>
<p>Choose a sample to see the JSON your app can use. Examples run locally and spend no credits.</p>
<div data-lab data-base="https://setugeo.com/api/v1/" class="desk">
<div>
<label>Product<select data-endpoint>@foreach($contracts as $name=>$contract)<option>{{ $name }}</option>@endforeach</select></label>
<label>Sample record<select data-param>@foreach($contracts['Location']['samples'] as $pin=>$sample)<option>{{ $pin }}</option>@endforeach</select></label>
<button class="button" data-run>Run example →</button>
<small>For real requests, <a href="{{ route('register') }}">create an account</a> and use your API key as a bearer token. Access depends on your plan.</small>
<a href="{{ route('docs') }}#authentication">Authentication guide ↗</a>
</div>
<div class="terminal">
<div class="endpoint"><span data-path></span><button data-copy>Copy</button></div>
<div class="tabs">@foreach(['Response','cURL','JavaScript','Node.js','Python','PHP'] as $lang)<button data-lang="{{ $lang }}">{{ $lang }}</button>@endforeach</div>
<pre tabindex="0" aria-label="Example code"><code></code></pre>
<div data-status role="status"></div>
</div>
</div>
<script type="application/json" id="example-contracts">@json($contracts)</script>
</section>
<section class="wrap offers" id="plans">
<h2>Start free or choose a plan</h2>
<p>Free accounts include 1,000 monthly credits for India PIN code and IFSC lookups. <a href="{{ route('register') }}">Get started ↗</a></p>
@foreach($cycles['monthly'] as $plan)
<a class="offer" href="{{ route('pricing',['plan'=>$plan->id]) }}#plan-{{ $plan->id }}"><b>{{ $plan->name }}</b><span>{{ $plan->api_hits_limit===null?'Unlimited':number_format($plan->api_hits_limit) }} credits</span><strong>₹{{ rtrim(rtrim(number_format($plan->amount-$plan->discount_amount,2),'0'),'.') }} / month ↗</strong></a>
@endforeach
<div class="actions"><a class="button" href="{{ route('contact',['subject'=>'Enterprise sales']) }}">Talk to sales ↗</a><a href="pricing.html">Compare plans →</a></div>
</section>
