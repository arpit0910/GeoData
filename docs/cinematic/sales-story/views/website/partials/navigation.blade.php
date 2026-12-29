<header class="ss-nav" data-ss-nav>
    <div class="ss-nav-inner">
        <a class="ss-brand" href="{{ route('home') }}" aria-label="SetuGeo home">
            <img src="{{ asset('assets/img/logo.png') }}" width="138" height="56" alt="SetuGeo">
        </a>
        <button class="ss-menu-button" type="button" aria-expanded="false" aria-controls="ss-primary-nav" aria-label="Open main navigation">Menu</button>
        <nav id="ss-primary-nav" aria-label="Main navigation">
            <a href="{{ route('home') }}#solutions">Solutions</a>
            <a href="{{ route('apis') }}">API catalogue</a>
            <a href="{{ route('pricing') }}">Pricing</a>
            <a href="{{ route('docs') }}">Documentation</a>
            <a class="ss-mobile-only" href="{{ route('contact', ['subject' => 'API sales enquiry']) }}">Talk to sales</a>
            @guest
                <a class="ss-mobile-only" href="{{ route('login') }}">Log in</a>
            @else
                <a class="ss-mobile-only" href="{{ route('dashboard') }}">Dashboard</a>
            @endguest
        </nav>
        <div class="ss-nav-actions">
            <a class="ss-nav-sales" href="{{ route('contact', ['subject' => 'API sales enquiry']) }}">Talk to sales</a>
            @guest
                <a class="ss-nav-login" href="{{ route('login') }}">Log in</a>
            @else
                <a class="ss-nav-login" href="{{ route('dashboard') }}">Dashboard</a>
            @endguest
        </div>
    </div>
</header>
