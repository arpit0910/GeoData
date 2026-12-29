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
@foreach($steps as $i=>$step)
    <a href="#{{ ['location','banking','markets','vehicles'][$i] }}">
        @include('website.partials.solution-icon',['i'=>$i])
        <span>{{ $step[0] }}</span>
    </a>
@endforeach
</nav>
@foreach(config('solutions') as $slug=>$product)
@php($i=$loop->index)
<article id="{{ ['location','banking','markets','vehicles'][$i] }}" class="chapter">
<div><small>{{ $product['name'] }}</small><h2>{{ $steps[$i][1] }}</h2>
<p>{{ $steps[$i][2] }}</p>
<code>{{ $steps[$i][3] }}</code>
<a href="{{ route('solutions.show',$slug).($i===3?'#interest':'') }}">{{ $i===3?'Register interest':'Explore '.$steps[$i][0].' APIs' }} →</a>
</div>
<div class="scene">
@switch($i)
@case(0)
<div class="receipt"><small>Shipping address · Sample</small>
<div class="tabs">@foreach($items['Location'][1] as $key=>$row)<button data-post="{{ $key }}" aria-pressed="{{ $loop->first?'true':'false' }}">{{ $key }}</button>@endforeach</div>
<h3 id="city" aria-live="polite">Jaipur, Rajasthan</h3><span>India</span>
@include('website.partials.street-map')
<small>Illustrative map · Confirm the street with the customer</small></div>
@break
@case(1)
@php($initialIfsc = array_key_first($items['Banking'][1]))
@php($initialBank = $items['Banking'][1][$initialIfsc])
<div class="branch"><img class="vault" src="{{ asset('assets/bank.svg') }}" alt=""><small>IFSC breakdown</small>
<div class="tabs" role="group" aria-label="Choose an IFSC sample">
    @foreach($items['Banking'][1] as $code => $record)
        <button type="button" data-ifsc="{{ $code }}" data-key="{{ $code }}" data-bank="{{ $record['bank_name'] }}" data-kind="{{ isset($record['branch']) ? 'Branch' : 'City' }}" data-location="{{ $record['branch'] ?? $record['city'] ?? '' }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $code }}</button>
    @endforeach
</div>
<div class="digits"><em data-ifsc-prefix>{{ substr($initialIfsc, 0, 4) }}</em><span data-ifsc-reserved>{{ substr($initialIfsc, 4, 1) }}</span><span data-ifsc-suffix>{{ substr($initialIfsc, 5) }}</span></div>
<div class="digits"><small>Bank</small><small>Reserved</small><small>Branch code</small></div>
<details open><summary data-ifsc-summary>IFSC record · Sample</summary>
<h3 data-ifsc-bank>{{ $initialBank['bank_name'] }}</h3>
<span><span data-ifsc-kind>{{ isset($initialBank['branch']) ? 'Branch' : 'City' }}</span>: <span data-ifsc-location>{{ $initialBank['branch'] ?? $initialBank['city'] ?? '' }}</span></span></details></div>
@break
@case(2)
<div class="closes"><small>Stored index values · May be delayed</small>
@forelse($benchmarks as $b)
<div><span>{{ $b['name'] }}</span><strong>{{ number_format($b['price'],2) }}</strong>
<span class="{{ $b['change'] < 0 ? 'down':'up' }}">{{ $b['change']===null?'—':sprintf('%+.2f%%',$b['change']) }}</span></div>
@php($range = $items['Stocks'][1][$b['code']][0] ?? null)
@if(isset($range['low'], $range['high'], $range['close']) && $range['high'] > $range['low'] && (float)$range['close'] === (float)$b['price'])
    @php($percent = max(0,min(100,100 * ($range['close'] - $range['low']) / ($range['high'] - $range['low']))))
    <figure class="trading-range">
        <figcaption>Low {{ number_format($range['low'],2) }} <span>High {{ number_format($range['high'],2) }}</span></figcaption>
        <div style="--close: {{ $percent }}%"></div>
    </figure>
@endif
<small>{{ $b['asOf'] }}</small>
@empty <p>No benchmark prices are available</p> @endforelse
<a href="{{ route('market.index') }}">View market overview ↗</a></div>
@break
@default
@include('website.partials.fleet')
@endswitch
</div>
</article>
@endforeach
</section>
<section class="workshop wrap" id="rest-api">
<span id="playground" aria-hidden="true"></span>
<h2>Try a request</h2>
<p>Explore the REST API and its JSON responses. Samples run locally and use no credits.</p>
<div data-lab data-base="{{ url('/api/v1') }}/" class="desk">
<div>
<label>Product<select data-endpoint>@foreach($contracts as $name=>$contract)<option>{{ $name }}</option>@endforeach</select></label>
<label>Sample record<select data-param>@foreach($contracts['Location']['samples'] as $pin=>$sample)<option>{{ $pin }}</option>@endforeach</select></label>
<button class="button" data-run>Run example →</button>
<small>For real requests, <a href="{{ route('register') }}">create an account</a> and use your API key as a bearer token. Free accounts include 1,000 monthly credits for Indian PIN code and IFSC lookups.</small>
<a href="{{ route('docs') }}#authentication">Developer guide ↗</a>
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
@push('scripts')
<script defer src="{{ asset('assets/examples.js') }}?v=4"></script>
@endpush
