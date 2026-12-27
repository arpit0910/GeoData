<section class="frequency" id="api-motion" aria-labelledby="motion-title">
    <div class="motion-heading">
        <h2 id="motion-title">Data in <em>motion.</em></h2>
        <button type="button" class="motion-toggle" hidden>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
                <path d="M5 4h5v16H5zm9 0h5v16h-5z"/>
                <path d="M6 3v18l15-9z"/>
            </svg>
            <span>Pause motion</span>
        </button>
    </div>
    @foreach([
        [['PIN codes','pincode-address',0], ['IFSC lookup','banking-currency',1], ['Stock prices','stocks-mutual-funds',2], ['RC verification','rc-verification-challan',3]],
        [['Mutual fund NAV','stocks-mutual-funds',2], ['City search','pincode-address',0], ['Currency conversion','banking-currency',1], ['Traffic challans','rc-verification-challan',3]]
    ] as $row)
        <div class="motion-lane">
            <div class="motion-track">
                <div class="motion-group">
                    @foreach($row as [$label,$solution,$icon])
                        <a href="{{ route('solutions.show',$solution) }}">
                            <span class="motion-icon">@include('website.partials.solution-icon',['i'=>$icon])</span>
                            <span>{{ $label }}@if(!empty($products[$solution]['upcoming']))<small>Coming soon</small>@endif</span>
                            <span class="motion-arrow" aria-hidden="true">↗</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
    <a class="outline" href="{{ route('apis') }}" data-roll>View all APIs →</a>
</section>

