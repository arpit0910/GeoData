@extends('layouts.public')
@section('title','API catalogue and integration examples | SetuGeo')
@section('meta_description','Search SetuGeo REST endpoints for addresses, banking, currency, stocks, indices and mutual funds. Compare access and try sample requests.')
@section('content')
@php
    $examples=config('public_examples');
    foreach(['Stocks'=>'indices','Funds'=>'funds'] as $set=>$name){
        if(isset($contracts[$set])) $examples[$name]=$contracts[$set];
    }
    $products=config('solutions');
    $groups=['Location'=>'pincode-address','Banking'=>'banking-currency','Currency'=>'banking-currency','Stocks'=>'stocks-mutual-funds','Indices'=>'stocks-mutual-funds','Mutual funds'=>'stocks-mutual-funds','Vehicles'=>'rc-verification-challan'];
@endphp
<div class="sg-wrap business">
    <section class="directory" id="directory">
        <small>API catalogue</small>
        <h1>Choose the lookup your workflow needs.</h1>
        <p>Start with a PIN at checkout, an IFSC before payout or a market record in an investment view. Search below to inspect available endpoints and their sample fields.</p>
        <nav><a href="#finder">Choose by use case ↓</a><a href="#coverage">Data coverage ↓</a><a href="#playground">API playground ↓</a></nav>
        <label class="search">Search featured endpoints<input type="search" id="catalogue-search" placeholder="Try IFSC, NAV or pincode" autocomplete="off"></label>
        <div class="filters" role="group" aria-label="API category">
            @foreach(array_merge(['All'],array_keys($groups)) as $category)
                <button aria-pressed="{{ $loop->first?'true':'false' }}">{{ $category }}</button>
            @endforeach
        </div>
        <p id="matches" role="status"></p>
        @foreach(config('api_directory') as $category=>$entries)
            @php($key=$groups[$category])
            @foreach($entries as $entry)
                <details class="operation" data-category="{{ $category }}">
                    <summary><span>{{ $category }}</span><strong>{{ $entry[0] }}</strong><code>{{ $entry[1]?'GET /api/v1/'.$entry[1]:'Coming soon' }}</code></summary>
                    <div>
                        <p>{{ $entry[2] }}</p>
                        @if(isset($entry[3],$examples[$entry[3]]))
                            @php($example=$examples[$entry[3]])
                            <small>Sample response excerpt</small>
                            <pre>{{ json_encode(reset($example['samples']),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                            <a href="#playground" data-demo="{{ $entry[3] }}">Try this request ↓</a>
                        @endif
                        @if($entry[1])
                            <a href="{{ route('docs') }}#{{ $products[$key]['docs'] }}">Documentation ↗</a>
                            <a href="{{ route('solutions.show',$key) }}#plans">Plans ↗</a>
                        @else
                            <a href="{{ route('solutions.show',$key) }}#interest">Register interest ↗</a>
                        @endif
                    </div>
                </details>
            @endforeach
        @endforeach
        <a href="{{ route('docs') }}">Browse the full API reference ↗</a>
    </section>
    <section id="finder">
        <small>API finder</small>
        <h2>What are you building?</h2>
        <div class="business-grid">
            <label>Choose a workflow
                <select id="workflow-type">
                    @foreach(['E-commerce checkout','Logistics','Fintech payouts','Investment watchlist','Enterprise marketplace','Banking application','Developer tool'] as $case)
                        <option @selected($loop->index===4 && request('workflow')==='marketplace')>{{ $case }}</option>
                    @endforeach
                </select>
            </label>
            <div id="recommendation" aria-live="polite">
                @foreach([
                    ['pincode-address','302001 → Jaipur, Rajasthan → Confirm the street','Suggest the city and state at checkout.'],
                    ['pincode-address','400001 → Mumbai → Check your delivery zones','Match the returned locality against your own shipping rules.'],
                    ['banking-currency','SBIN0000691 → State Bank of India → New Delhi Main Branch','Let the sender confirm the branch before saving a beneficiary.'],
                    ['stocks-mutual-funds','TCS → INE467B01029 → Add to watchlist','Search for a listed company and use its ISIN for price history.'],
                    ['pincode-address,banking-currency','Delivery PIN → Shipping address → Seller IFSC → Payout review','Combine delivery address and beneficiary checks in one internal order workflow.'],
                    ['banking-currency','400001 → Branch options → Customer selection','Let account holders find a branch near their PIN code.'],
                    ['pincode-address','Country → State → City selector','Build a reusable address form from the location directory.'],
                ] as [$keys,$flow,$reason])
                    <article @if(!$loop->first) hidden @endif>
                        <h3>{{ $flow }}</h3><p>{{ $reason }}</p>
                        @foreach(explode(',',$keys) as $key)
                            <a href="{{ route('solutions.show',$key) }}">{{ $products[$key]['name'] }} ↗</a>
                            <a href="{{ route('docs') }}#{{ $products[$key]['docs'] }}">Reference ↗</a>
                        @endforeach
                        <a href="{{ route('pricing',['products'=>$keys]) }}#estimate">Match a plan →</a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    <section id="coverage">
        <small>Coverage and limits</small>
        <h2>What comes back?</h2>
        @foreach(config('public_examples') as $key=>$demo)
            <details class="scope"><summary>{{ $products[$key]['name'] }}</summary>
                <p>{{ $demo['fields'] }}</p>
                <p>{{ $demo['faq'][1] }}</p>
                <a href="{{ route('docs') }}#{{ $products[$key]['docs'] }}">View fields and parameters ↗</a>
            </details>
        @endforeach
        <p>Indian postal and IFSC records depend on available source coverage. Market history varies by instrument. Check the timestamp or NAV date before displaying a value. No fixed update interval is assumed.</p>
    </section>
    <section id="playground">
        <small>Developer walkthrough</small>
        <h2>Make your first request.</h2>
        <div class="business-grid">
            <ol>
                <li><a href="{{ route('register') }}">Create an account ↗</a></li>
                <li><a href="{{ auth()->check()?route('api-keys.index'):route('login') }}">Get an API key ↗</a> Keep it on your server.</li>
                <li>Choose an endpoint and record.</li>
                <li>Run a sample or copy the request in your language.</li>
                <li>Inspect the JSON fields in the response.</li>
                <li>Map the fields into your application. Real access depends on your plan.</li>
            </ol>
            @include('website.partials.playground',['examples'=>$examples])
        </div>
    </section>
</div>
@include('website.partials.sales')
@endsection
