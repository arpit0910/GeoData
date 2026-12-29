<section class="dev-band" id="playground">
    <div class="sg-wrap split">
        <div>
            <div class="eyebrow">For developers</div>
            <h2>Go from sample to integration.</h2>
            <p>Try an example, inspect the response fields and use your API token from your server.</p>
            <ul class="ticks">
                <li>Interactive sample playground</li><li>Five code examples</li>
                <li>API keys and usage tracking</li>
            </ul>
            <div class="sg-actions">
                <a class="sg-btn" href="{{ auth()->check() ? route('api-keys.index') : route('register') }}">Get API keys →</a>
                <a class="sg-btn sg-outline" href="{{ route('docs') }}#getting-started">View docs</a>
            </div>
        </div>
        @include('website.partials.playground', ['initial'=>isset($slug) && array_key_exists($slug, config('public_examples')) ? $slug : null])
    </div>
</section>
