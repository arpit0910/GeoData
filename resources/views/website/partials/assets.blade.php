@php($marketing = request()->routeIs('home','landing.*','pricing','solutions.show','about','faq','contact','status'))
<link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('assets/inter.woff2') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/'.($marketing ? 'marketing' : 'utilities').'.css') }}">
@if($marketing)
<link rel="stylesheet" href="{{ asset('assets/vendor/icons.css') }}">
@else
<link rel="stylesheet" href="{{ asset('assets/vendor/css/all.min.css') }}" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="{{ asset('assets/vendor/css/all.min.css') }}"></noscript>
@endif
<link rel="stylesheet" href="{{ asset('assets/site.css') }}?v=4">
<link rel="stylesheet" href="{{ asset('assets/nextgen.css') }}?v=2">
<script defer src="{{ asset('assets/vendor/alpine.js') }}"></script>
<script defer src="{{ asset('assets/site.js') }}?v=4"></script>
<script defer src="{{ asset('assets/nextgen.js') }}?v=2"></script>
