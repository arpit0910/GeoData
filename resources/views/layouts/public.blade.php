<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#030303">
    <meta name="application-name" content="SetuGeo">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}?v=1.0.1">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicon.png') }}?v=1.0.1">
    
    <title>@yield('title', 'SetuGeo - World-Class Geographic Data API Platform')</title>
    <meta name="description" content="@yield('meta_description', 'SetuGeo provides high-speed, accurate geographic data APIs for countries, states, cities, pincodes, timezones, and currency conversions. Build faster with reliable location data.')">
    <meta name="keywords" content="@yield('meta_keywords', 'geographic api, location data api, pincode api, zip code api, city state country api, currency conversion api, timezone api, setugeo')">
    @php
        $canonicalBase = rtrim(config('app.url'), '/');
        $canonicalPath = request()->path() === '/' ? '' : '/' . request()->path();
        $canonicalUrl = $canonicalBase . $canonicalPath;
    @endphp
    <link rel="canonical" href="@yield('canonical_url', $canonicalUrl)">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large')">
    <meta name="googlebot" content="@yield('robots', 'index, follow, max-image-preview:large')">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="{{ request()->routeIs('technology-news.show','market.news.show') ? 'article' : 'website' }}">
    <meta property="og:url" content="@yield('canonical_url', $canonicalUrl)">
    <meta property="og:site_name" content="SetuGeo">
    <meta property="og:locale" content="en_US">
    <meta property="og:title" content="@yield('title', 'SetuGeo - World-Class Geographic Data API Platform')">
    <meta property="og:description" content="@yield('meta_description', 'SetuGeo provides high-speed, accurate geographic data APIs for countries, states, cities, pincodes, timezones, and currency conversions.')">
    <meta property="og:image" content="@yield('og_image', asset('assets/img/og-image.jpg'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="@yield('canonical_url', $canonicalUrl)">
    <meta property="twitter:title" content="@yield('title', 'SetuGeo - World-Class Geographic Data API Platform')">
    <meta property="twitter:description" content="@yield('meta_description', 'SetuGeo provides high-speed, accurate geographic data APIs for countries, states, cities, pincodes, timezones, and currency conversions.')">
    <meta property="twitter:image" content="@yield('og_image', asset('assets/img/og-image.jpg'))">



    <!-- Structured Data (JSON-LD) -->
    @yield('structured_data')

    {{-- Automatic Breadcrumb Schema --}}
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "{{ route('home') }}"
        }
        @if(!request()->routeIs('home'))
        ,{
          "@type": "ListItem",
          "position": 2,
          "name": {!! json_encode(html_entity_decode(trim($__env->yieldContent('title'))), JSON_HEX_TAG) !!},
          "item": "{{ $canonicalUrl }}"
        }
        @endif
      ]
    }
    </script>
    @include('website.partials.assets')
    @include('website.partials.orbit-assets')
    @stack('styles')
</head>
<body class="{{ request()->routeIs('home','landing.*','apis','solutions.show','about','pricing','contact','faq','status') ? 'paper' : 'midnight' }}">
    <a href="#content" class="skip-link">Skip to content</a>
    @include('website.partials.navigation')
    <main id="content" class="min-w-0">
        @yield('content')
    </main>
    @include('website.partials.footer')
    @stack('scripts')
</body>
</html>
