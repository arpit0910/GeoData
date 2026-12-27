@extends('layouts.public')
@section('title', $solution['name'].' APIs'.($upcoming ? ' (Coming soon)' : '').' | SetuGeo')
@section('meta_description', $solution['intro'])
@push('styles')
<link rel="stylesheet" href="/film.css">
@endpush
@section('content')
@php
    $demo = config('public_examples.'.$slug);
    $subject = ($upcoming ? 'Launch interest - ' : 'Sales enquiry - ').$solution['name'].' APIs';
@endphp
<div class="next feature" style="--photo:url('/assets/img/{{ $slug }}-880.webp')"><div class="location">
<section class="wrap hero">
    <div class="copy">
        <a class="mono" href="{{ route('apis') }}">← All APIs</a>
        <h1>
            @switch($slug)
                @case('pincode-address') From PIN to <em>place.</em> @break
                @case('banking-currency') Banks &amp; <em>currency.</em> @break
                @case('stocks-mutual-funds') Stocks &amp; <em>funds.</em> @break
                @default RC &amp; <em>challans.</em>
            @endswitch
        </h1>
        <p>{{ $solution['intro'] }}</p>
        <div class="actions">
            <a class="button" href="{{ $upcoming ? '#interest' : route('contact',['subject'=>$subject]) }}">{{ $upcoming ? 'Register interest' : 'Talk to sales' }} ↗</a>
            @if($upcoming)
                <a href="{{ route('contact',['subject'=>$subject]) }}">Enterprise enquiry</a>
            @else
                <a href="#plans">View pricing →</a>
            @endif
        </div>
    </div>
    @if($upcoming)
        <div class="scene">@include('website.partials.fleet')</div>
    @else
        @include('website.partials.explorer',['page'=>$slug==='pincode-address'?'location':'product','mode'=>array_search($slug,array_keys(config('solutions')))])
    @endif
</section>
</div></div>
<section class="sg-wrap uses section-pad">
    <div class="eyebrow">{{ $upcoming ? 'Planned capabilities' : 'API coverage' }}</div>
    <h2>{{ $upcoming ? 'Potential uses for vehicle data' : 'What you can build' }}</h2>
    <div class="use-grid">
        @foreach($solution['uses'] as $name => $use)
            <article>
                <h3>{{ $name }}</h3>
                <p>{{ $use[0] }}</p>
                @isset($use[1])<code>GET /api/v1/{{ $use[1] }}</code>@endisset
            </article>
        @endforeach
    </div>
    @if($demo)
        <p><b>Response fields</b> · {{ $demo['fields'] }}</p>
        <a href="{{ route('docs') }}#{{ $solution['docs'] }}">Read the API documentation →</a>
    @else
        <p>Access, pricing, coverage and release dates are still to be confirmed.</p>
    @endif
</section>
@if($upcoming)
    <section class="sg-wrap" id="interest">
        <h2>Register interest</h2>
        @include('website.partials.contact-form',['defaultSubject'=>$subject])
    </section>
@else
    @isset($benchmarks) @include('website.partials.quotes') @endisset
    @include('website.partials.developer')
    @include('subscriptions.catalog')
    @include('website.partials.questions')
@endif
<nav class="sg-wrap related" aria-label="Other solutions">
    @foreach(config('solutions') as $key=>$entry)
        @if($key!==$slug)<a href="{{ route('solutions.show',$key) }}">{{ $entry['name'] }} ↗</a>@endif
    @endforeach
</nav>
@include('website.partials.sales')
@endsection
