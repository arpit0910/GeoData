<header class="next sg-top">
    <div class="wrap bar">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/img/logo.png') }}" fetchpriority="low" width="138" alt="SetuGeo">
        </a>
        <details class="mobile">
            <summary aria-controls="primary" aria-label="Toggle navigation">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
                    <path d="M3 8h18M3 16h18"/><path d="m5 5 14 14M5 19 19 5"/>
                </svg>
            </summary>
        </details>
        <nav aria-label="Main" id="primary">
            <details class="products">
                <summary @if(request()->routeIs('solutions.show')) aria-current="true" @endif>
                    Solutions
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m3 6 5 5 5-5"/></svg>
                </summary>
                <section class="menu" aria-label="API solutions">
                    @foreach(config('solutions') as $slug=>$entry)
                        <a href="{{ route('solutions.show',$slug) }}" @if(request()->route('slug')===$slug) aria-current="page" @endif>
                            @include('website.partials.solution-icon',['i'=>$loop->index])
                            <span>
                                <strong>{{ $entry['name'] }}</strong>
                                <small>@if(!empty($entry['upcoming']))<em>Coming soon</em> · @endif{{ $entry['summary'] }}</small>
                            </span>
                        </a>
                    @endforeach
                    <div class="menu-guide">
                        <a href="{{ route('docs') }}">API reference →</a>
                        <a href="{{ route('pricing') }}">Compare plans →</a>
                    </div>
                </section>
            </details>
            @foreach(['pricing'=>'Pricing','docs'=>'Docs','market.index'=>'Live Market','technology-news.index'=>'Technology News','about'=>'About','contact'=>'Contact'] as $page => $label)
                <a href="{{ route($page) }}" @if(request()->routeIs(str_replace('.index', '.*', $page))) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            @auth
                <form class="login" method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form>
            @else
                <a class="login" href="{{ route('login') }}">Log in</a>
            @endauth
        </nav>
        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="button account-link">
            {{ auth()->check() ? 'Dashboard' : 'Get started' }}
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10h14m-6-6 6 6-6 6"/></svg>
        </a>
    </div>
</header>
