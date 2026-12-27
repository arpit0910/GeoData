    <link rel="preload" href="{{ asset('assets/img/logo-525.png') }}" as="image" fetchpriority="high">
    <link rel="preload" href="{{ asset('assets/bebas-neue.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/cinema.css') }}?v=9">
    @if(request()->routeIs('home','landing.*'))
        <script defer fetchpriority="low" src="{{ asset('assets/vendor/gsap.min.js') }}"></script>
        <script defer fetchpriority="low" src="{{ asset('assets/vendor/ScrollTrigger.min.js') }}"></script>
    @endif
    <script defer src="{{ asset('assets/cinema.js') }}?v=9"></script>

<link rel="stylesheet" href="{{ asset('assets/api-motion.css') }}?v=1">
<script defer src="{{ asset('assets/api-motion.js') }}?v=1"></script>
