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
                        <a href="{{ route('apis') }}">Browse API catalogue →</a>
                        <a href="{{ route('apis') }}#finder">Find my APIs →</a>
                    </div>
                </section>
            </details>
            <a href="{{ route('apis') }}" @if(request()->routeIs('apis')) aria-current="page" @endif>API catalogue</a>
            <a href="{{ route('pricing') }}" @if(request()->routeIs('pricing')) aria-current="page" @endif>Pricing</a>
            @foreach([
                'Developers'=>[
                    ['docs','','Documentation','Endpoints and authentication'],
                    ['apis','#playground','API playground','Try sample requests in five languages'],
                    ['status','','API status','Check service availability'],
                ],
                'Resources'=>[
                    ['apis','#finder','Find the right API','Explore business workflows'],
                    ['pricing','#estimate','Plan calculator','Estimate monthly usage'],
                    ['market.index','','Live Market','Stocks, indices and mutual funds'],
                    ['technology-news.index','','Technology News','Read the latest articles'],
                    ['about','','About','Meet SetuGeo'],
                    ['faq','','FAQs','Common questions'],
                    ['contact','','Contact','Sales and technical support'],
                ],
            ] as $group=>$links)
                <details class="products secondary-menu">
                    <summary>{{ $group }} <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m3 6 5 5 5-5"/></svg></summary>
                    <section class="menu" aria-label="{{ $group }}">
                        @foreach($links as [$destination,$fragment,$title,$hint])
                            <a href="{{ route($destination).$fragment }}" @if(!$fragment && request()->routeIs($destination)) aria-current="page" @endif>
                                <span><strong>{{ $title }}</strong><small>{{ $hint }}</small></span>
                            </a>
                        @endforeach
                    </section>
                </details>
            @endforeach
            @auth
                <a class="sales-link" href="{{ route('contact',['subject'=>'API sales enquiry']) }}">Talk to sales ↗</a>
            @else
                <a class="sales-link" href="{{ route('register') }}">Get started ↗</a>
            @endauth
            @auth
                <form class="login" method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form>
            @else
                <a class="login" href="{{ route('login') }}">Log in</a>
            @endauth
        </nav>
        <a href="{{ auth()->check() ? route('dashboard') : route('contact',['subject'=>'API sales enquiry']) }}" class="button account-link">
            {{ auth()->check() ? 'Dashboard' : 'Talk to sales' }}
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10h14m-6-6 6 6-6 6"/></svg>
        </a>
    </div>
</header>
