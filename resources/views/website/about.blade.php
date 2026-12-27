@extends('layouts.public')
@section('title', 'About SetuGeo | Data APIs for developers')
@section('meta_description', 'Learn how SetuGeo brings address, banking, currency and Indian financial market data to product teams.')
@section('content')
<section class="sg-wrap sg-hero sg-about">
    <div class="sg-copy">
        <h1>About <em>SetuGeo</em></h1>
        <p>SetuGeo gives developers access to location, banking and market data through a common REST API.</p>
        <p>From a PIN code at checkout to a fund comparison in an investing app, our APIs help teams build features without maintaining their own directories.</p>
        <div class="sg-actions">
            <a class="sg-btn" href="{{ route('contact') }}">Talk to sales →</a>
            <a class="sg-btn sg-outline" href="{{ route('docs') }}">Read docs</a>
        </div>
    </div>
    @include('website.partials.network')
</section>
@include('website.partials.solutions')
@endsection
