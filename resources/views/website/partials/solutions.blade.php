<section id="solutions" class="sg-wrap sg-solutions section-pad">
    <div class="eyebrow">{{ isset($solution) ? 'Related products' : 'Our solutions' }}</div>
    <div class="section-title">
        <h2>{{ isset($solution) ? 'Explore other solutions' : 'A unified data platform for your product.' }}</h2>
        <a href="{{ route('pricing') }}">Compare plans →</a>
    </div>
    <div class="sg-cards">
        @foreach(config('solutions') as $key => $item)
            @continue(($slug ?? null) === $key)
            <a href="{{ route('solutions.show', $key) }}">
                <div class="photo">@include('website.partials.photo',['photo'=>$key])</div>
                <h3>{{ $item['name'] }}</h3>
                <p>{{ $item['summary'] }}</p>
                <div class="card-action">
                    @if(!empty($item['upcoming']))
                        <small>Coming soon</small> Register interest
                    @else
                        @isset($startingPrices[$key])
                            <span>From ₹{{ number_format($startingPrices[$key], $startingPrices[$key] == round($startingPrices[$key]) ? 0 : 2) }}/month</span>
                        @endisset
                        <span @isset($startingPrices[$key]) class="sr-only" @endisset>Explore {{ ['pincode-address'=>'location','banking-currency'=>'banking','stocks-mutual-funds'=>'market'][$key] }} APIs</span>
                    @endif
                    <span aria-hidden="true">→</span>
                </div>
            </a>
        @endforeach
    </div>
</section>
