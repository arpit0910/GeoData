<noscript><style>.explorer,.desk,.receipt .tabs{display:none}</style><p class="wrap">Interactive samples need JavaScript. <a href="{{ route('docs') }}">Read the API examples</a>.</p></noscript><script type="application/json" id="samples">@json($items)</script>
<section class="explorer" data-mode="{{ $mode }}" data-base="{{ url('/api/v1') }}" aria-label="Sample API explorer">
@if($page==='index' || $mode===2)
<div class="tabs">@foreach($items as $name=>$item)@if(!$mode || $loop->index>=2)<button data-tab="{{ $loop->index }}" aria-pressed="{{ $loop->index===$mode?'true':'false' }}">{{ $name }}</button>@endif @endforeach</div>
@else
<h2>{{ $mode ? 'Check an IFSC' : 'Try a PIN code' }}</h2>
@endif
<div class="stage">
<canvas aria-hidden="true"></canvas>
<div class="marker"><b></b><small></small></div>
<div class="stamp"></div>
</div>
<div class="terminal">
@if($page==='location')<div class="address"><small>Delivery address preview</small><h3 data-address></h3><span data-region></span></div>@endif
@php($sampleRecords = array_values($items)[$mode][1] ?? [])
<div class="endpoint"><strong>GET</strong><code>/api/v1/<span data-path></span></code><select aria-label="Request parameter">
    @foreach($sampleRecords as $value => $entry)<option value="{{ $value }}" data-key="{{ $value }}" @selected($loop->first)>{{ $value }}</option>@endforeach
</select><button data-copy>Copy</button></div>
<div class="result"><div><button data-output="json" aria-pressed="true">Response</button><button data-output="curl" aria-pressed="false">cURL</button><small>Sample</small></div>
<pre aria-live="polite"></pre></div>
</div>
<div class="description"></div>
</section>
