@extends('layouts.public')
@section('title', 'Contact Us - Get Technical Support & Enterprise Solutions - SetuGeo')
@section('meta_description', 'Contact the SetuGeo support team for inquiries about API integration, pricing plans, enterprise solutions, or technical support. We are here to help you build faster.')
@section('meta_keywords', 'contact setugeo, api support, enterprise geographic data, setugeo help desk, integration assistance')

@section('content')
<div class="sg-wrap sg-contact">
    <aside>
        <h1>Talk to <em>SetuGeo</em></h1>
        <p>Tell us which APIs you need, your expected monthly request volume and when you plan to launch.</p>
        <p>For technical support, include the endpoint and request ID. Keep API keys and passwords private.</p>
        <a href="{{ route('pricing') }}">Compare plans →</a>
        <a href="{{ route('docs') }}">Read the docs →</a>
    </aside>
    @include('website.partials.contact-form')
</div>
@endsection
