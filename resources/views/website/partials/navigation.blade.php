<header id="top" class="orb-nav">
    <a href="{{ route('home') }}" class="identity"><img alt="SetuGeo" src="{{ asset('assets/img/logo.png') }}" srcset="{{ asset('assets/img/logo-525.png') }} 525w" sizes="175px" width="135" height="55"></a>
    <details>
        <summary aria-label="Menu" aria-controls="site-menu"><i></i><i></i></summary>
    </details>
    <nav id="site-menu" aria-label="Main navigation">
        <a href="{{ route('home') }}" data-roll>Home</a>
        <a href="{{ route('home') }}#solutions" data-roll>Solutions</a>
        <a href="{{ route('apis') }}#playground" data-roll>Playground</a>
        <a href="{{ route('pricing') }}" data-roll>Pricing</a>
        <a class="docs-nav" href="{{ route('docs') }}" data-roll>Docs</a>
        <a class="sales-nav" href="{{ request()->routeIs('home','landing.*','solutions.show')?'#contact':route('contact',['subject'=>'API sales enquiry']) }}" data-roll>Contact</a>
        @guest
            <a class="account-nav" href="{{ route('login') }}">Log in</a>
            <a class="account-nav account-primary" href="{{ route('register') }}">Register</a>
        @else
            <a class="account-nav" href="{{ route('dashboard') }}">Dashboard</a>
        @endguest
        @auth
            <form action="{{ route('logout') }}" method="post">@csrf<button>Log out</button></form>
        @endauth
    </nav>
</header>
