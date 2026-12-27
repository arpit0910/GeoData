@extends('layouts.public')
@section('title', 'SetuGeo Geographic Data API | Banking, Stocks & Mutual Funds')
@section('meta_description', 'Explore SetuGeo APIs for PIN codes, address details, bank branches, currency conversion, stocks and mutual funds. Compare plans or talk to sales.')
@section('meta_keywords', 'pincode API, address lookup, IFSC API, currency conversion, Indian stock market API, mutual fund API')

@if(request()->routeIs('landing.*'))
    @section('robots', 'noindex, follow')
    @section('canonical_url', route('home'))
@endif
@section('structured_data')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "@id": "{{ route('home') }}#website",
  "url": "{{ route('home') }}",
  "name": "SetuGeo",
  "alternateName": "Setu Geo",
  "description": "Geographic, banking, currency, and Indian market data APIs for developers.",
  "publisher": {
    "@id": "{{ route('home') }}#organization"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "@id": "{{ route('home') }}#organization",
  "name": "SetuGeo",
  "url": "{{ route('home') }}",
  "logo": "{{ asset('assets/img/logo.png') }}",
  "sameAs": [
    "https://twitter.com/setugeo",
    "https://github.com/setugeo",
    "https://linkedin.com/company/setugeo"
  ]
}
</script>
@endsection

@section('content')
<div class="next">
<section class="wrap hero">
<div class="copy">
<h1>Build with <br>India’s <em>data</em></h1>
<p>Connect your app to Indian PIN codes, bank branches, stock indices and mutual funds with SetuGeo APIs.</p>
<div class="actions"><a class="button" href="{{ route('register') }}">Start building <span>↗</span></a><a href="{{ route('docs') }}">Read the docs <span>→</span></a></div>
<div class="aside">Planning a larger integration? <a href="{{ route('contact',['subject'=>'API sales enquiry']) }}">Talk to sales ↗</a></div>
</div>
@include('website.partials.explorer',['page'=>'index','mode'=>0])
</section>
@include('website.partials.journey')
</div>
@include('subscriptions.catalog')
@include('website.partials.questions')
@include('website.partials.sales')
@endsection
