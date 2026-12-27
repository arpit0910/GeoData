<header class="sg-header" x-data="{ menu: false, solutions: false }" @keydown.escape="menu = solutions = false" @click.outside="menu = solutions = false">
    <div class="sg-wrap sg-bar">
        <a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.png') }}" alt="SetuGeo" class="sg-logo"></a>
        <button class="sg-menu" aria-controls="sg-links" :aria-expanded="menu" @click="menu = !menu" aria-label="Toggle navigation"><i class="fa-solid" :class="menu ? 'fa-xmark' : 'fa-bars'"></i></button>
        <nav id="sg-links" :class="{ 'is-open': menu }" aria-label="Main">
            <div class="sg-dropdown" @click.outside="solutions = false" @focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget)) solutions = false">
                <button @click="solutions = !solutions" :aria-expanded="solutions" aria-controls="sg-products">Solutions <i class="fa-solid fa-chevron-down"></i></button>
                <div id="sg-products" x-cloak x-show="solutions">
                    @foreach(config('solutions') as $key => $product)
                        <a href="{{ route('solutions.show', $key) }}"><i class="fa-solid fa-{{ $product['icon'] }}"></i>{{ $product['name'] }} @if(!empty($product['upcoming']))<small>Coming soon</small>@endif</a>
                    @endforeach
                </div>
            </div>
            @foreach(['pricing'=>'Pricing','docs'=>'Docs','market.index'=>'Live Market','technology-news.index'=>'Technology News','about'=>'About','contact'=>'Contact'] as $page => $label)
                <a href="{{ route($page) }}" @if(request()->routeIs($page)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            @auth
                <a class="sg-account" href="{{ route('dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="sg-btn sg-outline">Log out</button></form>
            @else
                <a class="sg-account" href="{{ route('login') }}">Log in</a>
                <a class="sg-btn" href="{{ route('register') }}">Get started <span>→</span></a>
            @endauth
        </nav>
    </div>
</header>
