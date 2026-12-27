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

@section('content')
@php($products=config('solutions'))
<div class="orbit">
    <section id="network" class="broadcast" aria-label="SetuGeo data APIs">
        <h1 aria-label="Location, banking and market data APIs">
            @foreach(['Location APIs','Banking & currency','Stocks & funds'] as $index=>$label)
                <a href="{{ route('solutions.show',array_keys($products)[$index]) }}" data-roll aria-label="{{ $label }}"><span class="roll-line" aria-hidden="true">@foreach(str_split($label) as $j=>$char)<span style="--j:{{ $j }};--delay:{{ 60*$index+13*$j }}ms">{{ $char }}</span>@endforeach</span></a>
            @endforeach
        </h1>
        @include('website.partials.dish')
        <a href="#about-apis" class="down">Scroll to explore ↓</a>
    </section>
    <section class="mission" id="about-apis">
        <p>SetuGeo brings <em>Indian addresses, bank branches and financial markets</em> into your app. Fill in a city from a PIN code, find a branch by IFSC or show a fund’s latest available NAV.</p>
        <div class="paths" id="workflow"><a href="{{ route('about') }}" data-roll>About SetuGeo →</a><a href="{{ route('apis',['workflow'=>'marketplace']) }}#finder" data-roll>Explore workflows →</a></div>
    </section>
    <section class="frequency" aria-label="API catalogue">
        <div class="ticker" aria-hidden="true"><span class="orbital-mark"><i></i></span><div>@for($j=0;$j<6;$j++) Data in motion &nbsp; @endfor</div></div>
        @foreach([['','IFSC','','NAV','','INR','','REST'],['','PIN','','ISIN','','JSON','','NSE']] as $row)
        <div class="strip" aria-hidden="true"><div>
            @for($j=0;$j<3;$j++) @foreach($row as $word)
                <span>@if($loop->index%2===0)@include('website.partials.solution-icon',['i'=>intdiv($loop->index,2)])@else{{ $word }}@endif</span>
            @endforeach @endfor
        </div></div>
        @endforeach
        <a class="outline" href="{{ route('apis') }}" data-roll>View all APIs →</a>
    </section>
    <div class="facts">
        @foreach([['1,000','Free monthly credits','For PIN and IFSC lookups'],['6','PIN code digits','City and state at checkout'],['11','IFSC characters','Bank and branch details'],['5','Code languages','In the API playground']] as [$number,$title,$note])
        <div><b data-count>{{ $number }}</b><strong>{{ $title }}</strong><small>{{ $note }}</small></div>
        @endforeach
    </div>
    <section id="solutions" class="orbit-directory">
        <small>Explore the platform</small>
        <h2>Solutions</h2>
        @foreach($products as $slug=>$item)
            <details id="{{ ['location','banking','markets','vehicles'][$loop->index] }}" name="solution">
                <summary><span>0{{ $loop->iteration }}</span><strong>{{ $item['name'] }}</strong><i aria-hidden="true"></i></summary>
                <div class="excerpt">
                    @if($slug==='stocks-mutual-funds')
                        @forelse($items['Stocks'][1] as $rows)
                            <p class="market-note">{{ $rows[0]['name'] }} · {{ $rows[0]['close'] }} points · {{ $rows[0]['updated_at'] }} · Stored sample</p>
                        @empty
                            <p class="market-note">No benchmark prices are available.</p>
                        @endforelse
                    @endif
                    <p>@if(!empty($item['upcoming']))Coming soon. @endif{{ $item['intro'] }}</p>
                    <div class="paths"><a href="{{ route('solutions.show',$slug) }}" data-roll>View solution ↗</a>
                        @if(empty($item['upcoming']))
                            <a href="{{ route('contact',['subject'=>'Sales enquiry - '.$item['name'].' APIs']) }}" data-roll>Talk to sales →</a>
                        @else
                            <a href="{{ route('solutions.show',$slug) }}#interest" data-roll>Register interest →</a>
                        @endif
                    </div>
                </div>
            </details>
        @endforeach
    </section>
    <section class="studio" id="rest-api">
        <div><small>Try a sample</small><h2>Playground</h2>
        <p>Choose a PIN code or IFSC to inspect a sample response.</p>
        <noscript><p>Choose the playground for additional examples.</p><style>.studio label,.studio button{display:none}</style></noscript>
        <label>Sample request<select id="sample">
            @foreach(['Location','Banking'] as $set)
                @foreach($items[$set][1] as $key=>$record)<option data-key="{{ $key }}" value="{{ $set }}|{{ $key }}">{{ $set }} · {{ $key }}</option>@endforeach
            @endforeach
        </select></label>
        <a href="{{ route('apis') }}#playground" data-roll>Open playground ↗</a></div>
        <div><code id="request">GET /api/v1/pincode/302001</code><pre id="response">{{ json_encode(reset($items['Location'][1]),JSON_PRETTY_PRINT) }}</pre>
        <button type="button" id="copy">Copy JSON</button></div>
        <script type="application/json" id="samples">@json($items)</script>
    </section>
    <section class="quote-plan" id="pricing">
        <small>Plans &amp; pricing</small>
        <h2>What will it cost?</h2>
<form class="record handoff" method="get" action="{{ route('pricing') }}#estimate">
    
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
        <a href="{{ route('pricing') }}" data-roll>Compare monthly and yearly pricing ↗</a>
    </section>
</div>
    <details class="all-plans"><summary>All plans &amp; FAQs +</summary>
        @include('subscriptions.catalog')
        @include('website.partials.questions')
    </details>
<div class="orbit">
    @include('website.partials.outro')
</div>
@endsection
