<footer class="sg-footer">
    <div class="sg-wrap">
        <div class="foot-grid">
            <div>
                <a href="{{ route('home') }}"><img fetchpriority="low" src="{{ asset('assets/img/logo.png') }}" srcset="{{ asset('assets/img/logo-525.png') }} 525w" sizes="175px" width="132" height="52" alt="SetuGeo"></a>
                <div class="socials">
                    @foreach(['twitter'=>'https://twitter.com/setugeo','github'=>'https://github.com/setugeo','linkedin'=>'https://linkedin.com/company/setugeo'] as $network => $href)
                        <a href="{{ $href }}" aria-label="{{ ucfirst($network) }}"><i class="fab fa-{{ $network }}"></i></a>
                    @endforeach
                </div>
            </div>
            <div>
                <h2>Solutions</h2>
                @foreach(config('solutions') as $key => $entry)
                    <a href="{{ route('solutions.show', $key) }}">{{ $entry['name'] }}{{ empty($entry['upcoming']) ? '' : ' (coming soon)' }}</a>
                @endforeach
            </div>
            <div>
                <h2>Developers</h2>
                <a href="{{ route('apis') }}">API catalogue</a>
                <a href="{{ route('apis') }}#finder">Find the right API</a>
                <a href="{{ route('docs') }}">Documentation</a>
                <a href="{{ route('docs') }}#playground">API playground</a>
                <a href="{{ route('docs') }}#getting-started">Getting started</a>
                <a href="{{ route('status') }}">API status</a>
            </div>
            <div>
                <h2>Resources</h2>
                <a href="{{ route('pricing') }}#estimate">Plan calculator</a>
                <a href="{{ route('market.index') }}">Live Market</a>
                <a href="{{ route('technology-news.index') }}">Technology News</a>
                <a href="{{ route('pricing') }}">Plans & pricing</a>
                <a href="{{ route('faq') }}">FAQs</a>
            </div>
            <div>
                <h2>Company</h2>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('contact') }}">Contact</a>
                <a href="{{ route('contact', ['subject'=>'API sales enquiry']) }}">Talk to sales</a>
            </div>
        </div>
        <div class="legal-row"><span>© {{ date('Y') }} SetuGeo</span><a href="{{ route('privacy') }}">Privacy Policy</a><a href="{{ route('terms') }}">Terms of Service</a></div>
    </div>
</footer>
