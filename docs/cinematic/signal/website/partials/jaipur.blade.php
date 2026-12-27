@php($place = $items['Location'][1]['302001'])
<section class="journey" id="about-apis" aria-label="A sample checkout in Jaipur">
    <div class="horizon">
        <div class="sky-art" aria-hidden="true">@include('website.partials.palace')</div>
        <div class="chapters">
            <article><small>01 <i>—</i> CHECKOUT</small><div class="step-title"><h2>Start with<br><em>the postcode.</em></h2><span class="chapter-symbol pin-symbol" aria-hidden="true">⌖</span></div><p>A shopper enters six digits. That gives your app a city to start with.</p><div class="digits" role="img" aria-label="PIN {{ $place['pincode'] }}">@foreach(str_split($place['pincode']) as $digit)<span aria-hidden="true">{{ $digit }}</span>@endforeach</div><small class="caption">A simple place lookup</small></article>
            <article><small>02 <i>—</i> SETUGEO API</small><div class="step-title"><h2>One request.<br><em>City found.</em></h2><span class="chapter-symbol api-symbol" aria-hidden="true">{ }</span></div><p>Look up the PIN code and return its city and state in your response.</p><code><b>GET</b> /api/v1/{{ $items['Location'][0] }}{{ $place['pincode'] }} <span>200 OK</span></code><small class="caption">Sample response <b>Jaipur · Rajasthan</b></small></article>
            <article><small>03 <i>—</i> BACK TO CHECKOUT</small><div class="step-title"><h2>Make room<br>for <em>delivery.</em></h2><span class="chapter-symbol check-symbol" aria-hidden="true">✓</span></div><p>Your app suggests city and state. The shopper confirms them, then enters their street and building.</p><a class="chapter-cta" href="{{ route('solutions.show','pincode-address') }}">Explore PIN code API <span aria-hidden="true">↗</span></a><small class="caption">The customer stays in control</small></article>
        </div>
        <div class="meter" aria-hidden="true"></div>
    </div>
</section>
<div class="paths crossroad" id="workflow"><a href="{{ route('about') }}" data-roll>About SetuGeo →</a><a href="{{ route('apis',['workflow'=>'marketplace']) }}#finder" data-roll>Explore workflows →</a></div>
