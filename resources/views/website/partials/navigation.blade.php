<header id="top" class="next sg-top">
    <div class="wrap bar">
        <a class="brand" href="{{ route('home') }}" aria-label="SetuGeo home">
            <img src="{{ asset('assets/img/logo.png') }}" srcset="{{ asset('assets/img/logo-525.png') }} 525w" sizes="138px" width="138" height="56" alt="SetuGeo">
        </a>
        <details class="mobile">
            <summary aria-label="Open main navigation" aria-controls="primary">
                <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M4 7h16M4 12h16M4 17h16"></path>
                    <path d="m6 6 12 12M18 6 6 18"></path>
                </svg>
            </summary>
        </details>
        <nav id="primary" aria-label="Main navigation">
            <a href="{{ route('apis') }}" @if(request()->routeIs('apis','solutions.show')) aria-current="page" @endif>APIs</a>
            <a href="{{ route('pricing') }}" @if(request()->routeIs('pricing')) aria-current="page" @endif>Pricing</a>
            <a href="{{ route('docs') }}" @if(request()->routeIs('docs')) aria-current="page" @endif>Docs</a>
            <a class="sales-link" href="{{ route('contact', ['subject' => 'API sales enquiry']) }}">Talk to sales <span aria-hidden="true">↗</span></a>
            @guest
                <a class="login" href="{{ route('login') }}">Log in</a>
            @else
                <a class="login" href="{{ route('dashboard') }}">Dashboard</a>
            @endguest
        </nav>
    </div>
</header>
