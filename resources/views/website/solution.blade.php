@extends('layouts.public')
@section('title', e($solution['name']).' APIs'.($upcoming ? ' (Coming soon)' : '').' | SetuGeo')
@section('meta_description', $solution['intro'])
@section('content')
<div class="sg-wrap sg-detail">
    <div>
        <a href="{{ route('home') }}#solutions" class="sg-back">← All solutions</a>
        @if($upcoming)<strong>Coming soon</strong>@endif
        <h1>{{ $solution['name'] }} <em>APIs</em></h1>
        <p>{{ $solution['intro'] }}</p>
        <div class="sg-actions">
            <a class="sg-btn" href="{{ route('contact', ['subject' => ($upcoming ? 'Launch interest - ' : 'Sales enquiry - ').$solution['name'].' APIs']) }}">
                {{ $upcoming ? 'Register interest' : 'Talk to sales' }} <span>→</span>
            </a>
            @unless($upcoming)
                <a class="sg-btn sg-outline" href="#plans">View pricing</a>
            @endunless
        </div>
    </div>
    <section class="sg-uses">
        <h2>{{ $upcoming ? 'Planned use cases' : 'Use cases and API paths' }}</h2>
        @foreach($solution['uses'] as $name => $use)
            <article>
                <h3>{{ $name }}</h3>
                <p>{{ $use[0] }}</p>
                @isset($use[1])<code>GET /api/v1/{{ $use[1] }}</code>@endisset
            </article>
        @endforeach
        @if($upcoming)
            <p>Access, pricing and release dates are still to be confirmed.</p>
        @else
            <a href="{{ route('docs') }}#{{ $solution['docs'] }}">Read the API documentation →</a>
        @endif
    </section>
</div>
@unless($upcoming)
    @include('subscriptions.catalog')
@else
    <section class="sg-wrap sg-sales">
        <h2>Planning a vehicle integration?</h2>
        <a class="sg-btn" href="{{ route('contact', ['subject' => 'Launch interest - '.$solution['name'].' APIs']) }}">Discuss your requirements →</a>
    </section>
@endunless
@include('website.partials.solutions')
@endsection
