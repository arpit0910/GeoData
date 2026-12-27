@php
    $examples = $examples ?? config('public_examples');
    $firstKey = $initial ?? array_key_first($examples);
    $first = $examples[$firstKey];
    $sample = array_key_first($first['samples']);
    $compact = $compact ?? false;
@endphp
<div class="lab {{ $compact ? 'lab-mini' : '' }}" data-base="{{ url('/api/v1') }}/" data-lab="{{ $firstKey }}">
    @if($compact)
        <div class="lab-rail">
            <img fetchpriority="low" src="{{ asset('assets/img/logo.png') }}" width="100" height="40" alt="SetuGeo">
            @foreach($examples as $code => $demo)
                <button type="button" data-example="{{ $code }}" aria-pressed="{{ $code === $firstKey ? 'true':'false' }}"><i class="fas fa-{{ config('solutions.'.$code.'.icon') }}"></i>{{ config('solutions.'.$code.'.name') }}</button>
            @endforeach
            <a href="{{ route('solutions.show','rc-verification-challan') }}">RC · Coming soon</a>
        </div>
    @endif
    <div class="lab-main">
        <div class="lab-title"><b>API Playground</b><span>Example only</span></div>
        <div class="lab-inputs">
            <label><span>GET</span><select aria-label="Example endpoint" data-endpoint>
                @foreach($examples as $code => $demo)
                    <option value="{{ $code }}" @selected($code === $firstKey)>/{{ $demo['path'] }}</option>
                @endforeach
            </select></label>
            <select aria-label="{{ $first['label'] }}" data-param>
                @foreach($first['samples'] as $value => $entry)<option>{{ $value }}</option>@endforeach
            </select>
            <button type="button" data-run>Send request</button>
        </div>
        <div class="lab-tabs">
            @foreach(['Response','cURL','JavaScript','Node.js','Python','PHP'] as $lang)
                <button type="button" data-lang="{{ $lang }}" aria-pressed="{{ $loop->first ? 'true':'false' }}">{{ $lang }}</button>
            @endforeach
        </div>
        <div class="lab-result">
            <div><span data-status role="status">200 OK · Sample excerpt</span><button type="button" data-copy>Copy</button></div>
            <pre tabindex="0" aria-label="Example response or request"><code>{{ json_encode(['success'=>true,'data'=>$first['samples'][$sample]], JSON_PRETTY_PRINT) }}</code></pre>
        </div>
        @unless($compact)
            <p data-path>GET /api/v1/{{ $first['path'].$sample }}</p>
            <p>Samples run locally without credits. Real requests require a bearer token. <a href="{{ route('docs') }}#authentication">Authentication guide →</a></p>
        @endunless
    </div>
</div>
@once
    @push('scripts')
        <script type="application/json" id="example-contracts">@json($examples)</script>
        <script defer src="{{ asset('assets/examples.js') }}?v=6"></script>
    @endpush
@endonce
