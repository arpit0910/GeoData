@php($place = $items['Location'][1]['302001'])
<section class="journey" id="about-apis" aria-label="A sample checkout in Jaipur">
    <div class="horizon">
        <div class="sky-art" aria-hidden="true">
            @include('website.partials.palace')
        </div>
        <div class="chapters">
            <article>
                <small>01 / 03 &nbsp; Sample checkout</small>
                <h2>It starts with<br><em>six digits.</em></h2>
                <p>A shopper enters a PIN code at checkout. Can your app save them a little typing?</p>
                <div class="digits" role="img" aria-label="PIN {{ $place['pincode'] }}">@foreach(str_split($place['pincode']) as $digit)<span aria-hidden="true">{{ $digit }}</span>@endforeach</div>
            </article>
            <article>
                <small>02 / 03 &nbsp; PIN code API</small>
                <h2>Find the<br><em>Pink City.</em></h2>
                <p>Send those six digits to SetuGeo. The response includes the city and state.</p>
                <code>GET /api/v1/{{ $items['Location'][0] }}{{ $place['pincode'] }}</code>
            </article>
            <article>
                <small>03 / 03 &nbsp; Delivery address</small>
                <h2>{{ $place['city'] }},<br><em>{{ $place['state'] }}.</em></h2>
                <p>Your app fills in the city and state. The shopper just needs to confirm them and add a street and building.</p>
                <a href="{{ route('solutions.show','pincode-address') }}" data-roll>Explore the PIN code API ↗</a>
            </article>
        </div>
        <div class="meter" aria-hidden="true"></div>
    </div>
</section>
<div class="paths crossroad" id="workflow"><a href="{{ route('about') }}" data-roll>About SetuGeo →</a><a href="{{ route('apis',['workflow'=>'marketplace']) }}#finder" data-roll>Explore workflows →</a></div>
