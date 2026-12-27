@extends('layouts.public')
@section('title', 'SetuGeo Geographic Data API | Banking, Stocks & Mutual Funds')
@section('meta_description', 'Explore SetuGeo APIs for PIN codes, address details, bank branches, currency conversion, stocks and mutual funds. Compare plans or talk to sales.')
@section('meta_keywords', 'pincode API, address lookup, IFSC API, currency conversion, Indian stock market API, mutual fund API')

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
<section class="sg-wrap sg-hero">
    <div class="sg-copy">
        <h1>Data APIs for<br><em>modern apps.</em></h1>
        <p>Connect your product to location, banking and financial market data through SetuGeo’s REST APIs.</p>
        <div class="sg-actions">
            <a class="sg-btn" href="{{ route('contact', ['subject' => 'API sales enquiry']) }}">Talk to sales <span>→</span></a>
            <a class="sg-btn sg-outline" href="#solutions">Explore solutions <span>↓</span></a>
        </div>
    </div>
    @include('website.partials.network')
</section>
@include('website.partials.solutions')

@include('subscriptions.catalog')
@include('website.partials.questions')
@include('website.partials.sales')
@endsection
