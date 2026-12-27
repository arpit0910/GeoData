@extends('layouts.public')

@section('title', 'Frequently Asked Questions (FAQ) - SetuGeo APIs')
@section('meta_description', 'Find answers to common questions about SetuGeo data APIs, including pricing, technical implementation, data accuracy, and account management.')
@section('meta_keywords', 'setugeo faq, geographic data questions, pincode api faq, location data support, common questions about setugeo')

@if($faqs->isNotEmpty())
@section('structured_data')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    @foreach($faqs as $i => $faq)
    {
      "@type": "Question",
      "name": @json($faq->question),
      "acceptedAnswer": {
        "@type": "Answer",
        "text": @json(strip_tags($faq->answer))
      }
    } @if(!$loop->last) , @endif
    @endforeach
  ]
}
</script>
@endsection
@endif

@section('content')
@include('website.partials.questions')
@include('website.partials.sales')
@endsection
