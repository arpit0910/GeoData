@extends('layouts.public')
@section('title', 'About SetuGeo | Data APIs for developers')
@section('meta_description', 'Learn how SetuGeo brings address, banking, currency and Indian financial market data to product teams.')
@section('content')
<section class="product-head overflow-x-hidden"><div class="sg-wrap split">
    <div><div class="eyebrow">About SetuGeo</div><h1>Data for the apps <em>India uses.</em></h1>
        <p>SetuGeo brings postal, banking and financial market data into a common REST API. Our aim is to let teams build useful features without maintaining separate reference databases.</p>
        <div class="sg-actions"><a class="sg-btn" href="{{ route('contact') }}">Talk to sales →</a><a class="sg-btn sg-outline" href="{{ route('docs') }}">Read the docs</a></div>
    </div>
    <div class="product-photo sm:hover:rotate-0">@include('website.partials.photo',['photo'=>'pincode-address','loading'=>'eager','sizes'=>'50vw'])</div>
</div></section>
<section class="sg-wrap section-pad">
    <h2>What we cover</h2>
    @foreach(config('solutions') as $key=>$entry)
        <a class="coverage-link" href="{{ route('solutions.show',$key) }}">
            <h3>{{ $entry['name'] }}</h3>
            <span>{{ $entry['summary'] }}</span>
            <span>{{ !empty($entry['upcoming']) ? 'Coming soon' : 'Explore' }} ↗</span>
        </a>
    @endforeach
</section>
@include('website.partials.developer')
@include('website.partials.use-cases')
@include('website.partials.sales')
@endsection
