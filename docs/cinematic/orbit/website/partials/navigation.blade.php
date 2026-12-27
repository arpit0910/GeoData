@if(!request()->routeIs('home','solutions.show','landing.*'))
    @include('website.partials.classic-nav')
@else
<header id="top" class="orb-nav">
    <a href="{{ route('home') }}" class="identity"><img alt="SetuGeo" src="{{ asset('assets/img/logo.png') }}" width="135" height="55"></a>
    <details>
        <summary aria-label="Menu"><i></i><i></i></summary>
    </details>
        <nav aria-label="Main navigation">
            <a href="{{ route('home') }}" data-roll>Home</a>
            <a href="{{ route('home') }}#solutions" data-roll>Solutions</a>
            <a href="{{ route('apis') }}#playground" data-roll>Playground</a>
            <a href="{{ route('pricing') }}" data-roll>Pricing</a>
            <a href="{{ route('docs') }}" data-roll>Docs</a>
            <a href="#contact" data-roll>Contact</a>
            <a href="{{ auth()->check()?route('dashboard'):route('login') }}" data-roll>{{ auth()->check()?'Dashboard':'Log in' }}</a>
            @auth
            <form action="{{ route('logout') }}" method="post">@csrf<button>Log out</button></form>
            @endauth
        </nav>
</header>
@endif