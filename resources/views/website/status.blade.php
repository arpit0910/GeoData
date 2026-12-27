@extends('layouts.public')
@section('title', 'API Status - SetuGeo API')

@section('content')
<section class="sg-wrap sg-health">
    <h1>Service status</h1>
    <p>Checked {{ now()->format('d M Y, H:i:s T') }}. These checks cover the website and its database connection. Individual API endpoints and external data providers are not monitored here.</p>
    <ul class="mt-8">
        <li>SetuGeo website <span>Responding</span></li>
        <li>Database connection <span>{{ $connected ? 'Connected' : 'Unavailable' }}</span></li>
    </ul>
    <div class="sg-actions">
        <a class="sg-btn" href="{{ route('contact', ['subject' => 'API issue']) }}">Report an issue →</a>
        <a class="sg-btn sg-outline" href="{{ route('status') }}">Check again</a>
    </div>
</section>
@endsection
