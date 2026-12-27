<section id="solutions" class="sg-wrap sg-solutions">
    <h2>{{ isset($solution) ? 'Other solutions' : 'Our solutions' }}</h2>
    <div class="sg-cards">
        @foreach(config('solutions') as $key => $item)
            @continue(($slug ?? null) === $key)
            <a href="{{ route('solutions.show', $key) }}">
                <span class="sg-card-top">
                    <i aria-hidden="true" class="fa-solid fa-{{ $item['icon'] }}"></i>
                    @if(!empty($item['upcoming']))<small>Coming soon</small>@endif
                    <span aria-hidden="true">↗</span>
                </span>
                <h3>{{ $item['name'] }}</h3>
                <p>{{ $item['summary'] }}</p>
                @isset($startingPrices[$key])
                    <span class="sg-from">From ₹{{ number_format($startingPrices[$key], $startingPrices[$key] == round($startingPrices[$key]) ? 0 : 2) }}/month</span>
                @elseif(!empty($item['upcoming']) && request()->routeIs('home'))
                    <span class="sg-from">Register interest →</span>
                @endisset
            </a>
        @endforeach
    </div>
</section>
