<section class="quotes" aria-label="Market snapshot">
    <div class="sg-wrap">
        <div class="eyebrow">India · NSE & BSE</div>
        <div class="section-title">
            <h2>Market snapshot</h2>
            <a href="{{ route(request()->routeIs('market.index') ? 'market.indices' : 'market.index') }}">Explore live market →</a>
        </div>
        <p>Latest stored values may be delayed. Charts show daily closes. Regular hours are 09:15–15:30 IST on trading days.</p>
        @if($benchmarks->isNotEmpty())
            @php($sessions = $benchmarks->max(fn ($item) => count($item['series'])))
            @if($sessions > 7)
            <div class="ranges" role="group" aria-label="Recent trading sessions">
                @foreach(($sessions > 30 ? [7,30,90] : [7,30]) as $days)<button type="button" data-days="{{ $days }}" aria-pressed="{{ $days===30 ? 'true':'false' }}">{{ $days }} sessions</button>@endforeach
            </div>
            @endif
            <div class="quote-row">
                @foreach($benchmarks as $bench)
                    <article data-series="{{ json_encode($bench['series']) }}">
                        <h3>@if($bench['detail'])<a href="{{ route('market.indices.show',$bench['code']) }}">{{ $bench['name'] }} ↗</a>@else{{ $bench['name'] }}@endif</h3>
                        <b>{{ number_format($bench['price'],2) }}</b>
                        @if($bench['change'] !== null)
                            <span class="{{ $bench['change'] < 0 ? 'loss' : 'gain' }}">{{ sprintf('%+.2f%%',$bench['change']) }}</span>
                        @endif
                        <div class="spark"></div>
                        <small>{{ $bench['asOf'] }}</small>
                    </article>
                @endforeach
            </div>
        @else
            <p class="empty-state">No benchmark prices are available right now. <a href="{{ route('market.indices') }}">Browse the index directory →</a></p>
        @endif
    </div>
</section>
