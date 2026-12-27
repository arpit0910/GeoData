<section class="story sg-wrap">
    <div class="story-text">
        @foreach(config('solutions') as $key => $product)
            <article data-step="{{ $key }}">
                <div class="eyebrow">Product {{ $loop->iteration }} / 4</div>
                <h2>{{ config('public_examples.'.$key.'.title','Vehicle verification preview') }}</h2>
                <p>{{ $product['intro'] }}</p>
                @if($sample = config('public_examples.'.$key))
                    <code class="mobile-example">GET /api/v1/{{ $sample['path'].array_key_first($sample['samples']) }}</code>
                @endif
                <a href="{{ route('solutions.show',$key) }}">{{ empty($product['upcoming']) ? 'Explore '.$product['name'] : 'Register interest' }} →</a>
            </article>
        @endforeach
    </div>
    <div class="story-display">
        @foreach(config('solutions') as $key => $product)
            @php($example = config('public_examples.'.$key))
            <div data-scene="{{ $key }}" @unless($loop->first) hidden @endunless>
                @include('website.partials.photo',['photo'=>$key,'sizes'=>'50vw'])
                @if($example)
                    <strong>Example · GET /api/v1/{{ $example['path'].array_key_first($example['samples']) }}</strong>
                    <pre><code>{{ json_encode(['success'=>true,'data'=>reset($example['samples'])],JSON_PRETTY_PRINT) }}</code></pre>
                @else
                    <strong>Coming soon</strong>
                    <p>Registration checks and challan lookups are in planning. No API is available yet.</p>
                @endif
            </div>
        @endforeach
    </div>
</section>
