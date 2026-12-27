<section class="dev-band" id="playground">
    <div class="sg-wrap split">
        <div>
            <div class="eyebrow">For developers</div>
            <h2>Integrate in minutes.</h2>
            <p>Try an example, copy a request and use your own token on your server.</p>
            <ul class="ticks">
                <li>Interactive sample playground</li><li>Five code examples</li>
                <li>API keys and usage tracking</li>
            </ul>
            <div class="sg-actions">
                <a class="sg-btn" href="{{ auth()->check() ? route('api-keys.index') : route('register') }}">Get API keys →</a>
                <a class="sg-btn sg-outline" href="{{ route('docs') }}#getting-started">View docs</a>
            </div>
        </div>
        @include('website.partials.playground', ['initial'=>$slug ?? null])
    </div>
</section>
