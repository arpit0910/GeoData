@extends('layouts.public')

@section('title', 'Plans & Pricing | SetuGeo')
@section('meta_description', 'Choose a SetuGeo monthly or yearly API subscription plan.')
@section('robots', 'index, follow, max-image-preview:large')

@section('content')
@include('subscriptions.catalog')
@include('website.partials.estimator')
@include('website.partials.questions')
@include('website.partials.sales')
@endsection
