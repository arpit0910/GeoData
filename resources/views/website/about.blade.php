@extends('layouts.public')
@section('title', 'About SetuGeo | Indian data APIs for product teams')
@section('meta_description', 'See how SetuGeo connects Indian location, banking and financial market data to real product workflows.')
@section('content')
<div class="next story-about">
    <section class="wrap about-lead" aria-labelledby="about-title">
        <div>
            <p class="eyebrow">About SetuGeo</p>
            <h1 id="about-title">Data for the steps people take in your product.</h1>
        </div>
        <div class="about-copy">
            <p>SetuGeo brings Indian postal, banking, currency and financial market data into REST APIs that product teams can connect to their own workflows.</p>
            <p>Use reference data to suggest a locality, identify a bank branch or bring a market record into view. Check each API’s returned fields and dates, then decide how they fit your application.</p>
            <div class="actions">
                <a class="button" href="{{ route('apis') }}">Explore the catalogue <span aria-hidden="true">↗</span></a>
                <a href="{{ route('contact', ['subject' => 'API sales enquiry']) }}">Talk to the team <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>
    <section class="wrap about-products" aria-labelledby="about-products-title">
        <div class="section-title">
            <div><p class="story-label">Product coverage</p><h2 id="about-products-title">Start with the data your workflow needs.</h2></div>
            <a href="{{ route('docs') }}">Read the API docs <span aria-hidden="true">↗</span></a>
        </div>
        @foreach(config('solutions') as $slug => $product)
            <a class="about-product" href="{{ route('solutions.show', $slug) }}">
                <span class="about-product-index">0{{ $loop->iteration }}</span>
                <span class="about-product-main"><strong>{{ $product['name'] }}</strong><small>{{ $product['intro'] }}</small></span>
                <span class="about-product-action">{{ !empty($product['upcoming']) ? 'Register interest' : 'Explore APIs' }} <span aria-hidden="true">↗</span></span>
            </a>
        @endforeach
    </section>
    @include('website.partials.use-cases')
    @include('website.partials.developer')
    @include('website.partials.sales')
</div>
@endsection

@push('styles')
<style>
.story-about .about-lead{display:grid;grid-template-columns:1fr 1fr;gap:9%;align-items:end;padding-block:clamp(56px,8vw,120px)}
.story-about .about-lead h1{max-width:12ch;font-size:clamp(50px,6vw,88px);line-height:.98;letter-spacing:-.055em}
.story-about .about-copy p{max-width:52ch;margin:0 0 20px}
.story-about .about-products{padding-block:var(--space);border-top:1px solid var(--line)}
.story-about .section-title{align-items:end;margin-bottom:30px}
.story-about .section-title h2{max-width:18ch;margin-top:12px}
.story-about .section-title a{color:var(--accent)}
.story-about .about-product{display:grid;grid-template-columns:7% minmax(0,1fr) auto;gap:20px;align-items:center;padding:24px 0;border-top:1px solid var(--line)}
.story-about .about-product-index{font:14px var(--mono);color:var(--muted)}
.story-about .about-product-main strong{display:block;font-size:22px;font-weight:560}
.story-about .about-product-main small{display:block;max-width:75ch;margin-top:6px}
.story-about .about-product-action{color:var(--accent);white-space:nowrap}
@media(max-width:760px){.story-about .about-lead{grid-template-columns:1fr;gap:24px}.story-about .about-lead h1{max-width:13ch;font-size:clamp(44px,11vw,60px)}.story-about .section-title{align-items:start}.story-about .about-product{grid-template-columns:28px minmax(0,1fr);gap:10px}.story-about .about-product-action{grid-column:2}}
</style>
@endpush
