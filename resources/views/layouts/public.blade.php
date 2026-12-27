<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#d97706">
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
    <meta property="og:type" content="website">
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

    <!-- Preconnect to external CDNs for faster asset loading -->
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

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
          "name": "@yield('title')",
          "item": "{{ $canonicalUrl }}"
        }
        @endif
      ]
    }
    </script>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/site.css') }}">
    <style>
        html, body { max-width: 100%; overflow-x: hidden; }
        body { font-family: 'Inter', sans-serif; background-color: #000000; color: #ffffff; }
        .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .text-gradient { background: linear-gradient(to right, #f59e0b, #fbbf24); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        /* Dark mode overrides for common elements */
        input, select, textarea { background-color: rgba(255,255,255,0.05) !important; color: white !important; border: 1px solid rgba(255,255,255,0.2) !important; }
        label { color: rgba(255,255,255,0.7) !important; }
    </style>
</head>
<body class="bg-[#000000] text-gray-100 antialiased selection:bg-amber-500 selection:text-white flex flex-col min-h-screen overflow-x-hidden">
    @include('website.partials.navigation')

    <!-- Main Content -->
    <main class="flex-grow relative z-10 min-w-0 w-full max-w-full overflow-x-hidden">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#090909] border-t border-gray-800 pt-16 pb-8 mt-auto relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <a href="{{ route('home') }}" class="flex items-center mb-5 group">
                        <img src="{{ asset('assets/img/logo.png') }}?v=1.0.1" alt="SetuGeo Logo" class="h-12 w-auto">
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-sm mb-6 font-medium">
                        Location, banking and market data APIs for developers and businesses.
                    </p>
                    <div class="flex space-x-5">
                        <a href="https://twitter.com/setugeo" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-amber-500 transition-colors" aria-label="Follow SetuGeo on Twitter"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="https://github.com/setugeo" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-amber-500 transition-colors" aria-label="Check SetuGeo on GitHub"><i class="fab fa-github text-xl"></i></a>
                        <a href="https://linkedin.com/company/setugeo" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-amber-500 transition-colors" aria-label="Connect with SetuGeo on LinkedIn"><i class="fab fa-linkedin text-xl"></i></a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-xs font-bold text-gray-300 tracking-widest uppercase mb-5">Solutions</h3>
                    <ul class="space-y-4">
                        @foreach(config('solutions') as $slug => $item)
                            <li><a class="text-sm text-gray-400 hover:text-white" href="{{ route('solutions.show', $slug) }}">{{ $item['name'] }}{{ empty($item['upcoming']) ? '' : ' (coming soon)' }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-gray-300 tracking-widest uppercase mb-5">Product</h3>
                    <ul class="space-y-4">
                        <li><a href="{{ route('pricing') }}" class="text-sm font-medium text-gray-400 hover:text-white transition-colors">Plans & Pricing</a></li>
                        <li><a href="{{ route('docs') }}" class="text-sm font-medium text-gray-400 hover:text-white transition-colors">Documentation</a></li>
                        <li><a href="{{ route('faq') }}" class="text-sm font-medium text-gray-400 hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="{{ route('status') }}" class="text-sm font-medium text-gray-400 hover:text-white transition-colors">API Status</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-bold text-gray-300 tracking-widest uppercase mb-5">Company</h3>
                    <ul class="space-y-4">
                        <li><a href="{{ route('about') }}" class="text-sm font-medium text-gray-400 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="text-sm font-medium text-gray-400 hover:text-white transition-colors">Contact</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-sm font-medium text-gray-400 hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}" class="text-sm font-medium text-gray-400 hover:text-white transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm font-medium text-gray-500">&copy; {{ date('Y') }} SetuGeo API Providers. All rights reserved.</p>
                <div class="mt-4 md:mt-0 flex items-center space-x-2 text-sm font-medium text-gray-500">
                    Made with <i class="fas fa-heart text-red-500 mx-1"></i> for global developers
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
