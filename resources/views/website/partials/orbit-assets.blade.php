    <link rel="preload" href="{{ asset('assets/bebas-neue.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/cinema.css') }}?v=8">
    @if(request()->routeIs('home','landing.*'))
        <script defer fetchpriority="low" src="{{ asset('assets/vendor/gsap.min.js') }}"></script>
        <script defer fetchpriority="low" src="{{ asset('assets/vendor/ScrollTrigger.min.js') }}"></script>
    @endif
    <script defer src="{{ asset('assets/cinema.js') }}?v=8"></script>
