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
    <div>
        @if(session('success'))<div class="sg-notice" role="status">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="sg-notice" role="alert">{{ session('error') }}</div>@endif
        @if($errors->any())
            <ul class="sg-notice" role="alert">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif
        <form action="{{ route('contact.post') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @csrf
                <div>
                    <label for="first-name" class="block text-sm font-bold text-white/80">First name</label>
                    <div class="mt-2">
                        <input type="text" name="first-name" id="first-name" value="{{ old('first-name') }}" autocomplete="given-name" placeholder="John" class="block w-full rounded-xl border-gray-200 px-5 py-3 text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500 border bg-gray-50 focus:bg-white transition-colors outline-none font-medium" required>
                    </div>
                </div>
                <div>
                    <label for="last-name" class="block text-sm font-bold text-white/80">Last name</label>
                    <div class="mt-2">
                        <input type="text" name="last-name" id="last-name" value="{{ old('last-name') }}" autocomplete="family-name" placeholder="Doe" class="block w-full rounded-xl border-gray-200 px-5 py-3 text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500 border bg-gray-50 focus:bg-white transition-colors outline-none font-medium" required>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label for="email" class="block text-sm font-bold text-white/80">Email address</label>
                    <div class="mt-2">
                        <input id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" placeholder="john.doe@company.com" class="block w-full rounded-xl border-gray-200 px-5 py-3 text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500 border bg-gray-50 focus:bg-white transition-colors outline-none font-medium" required>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label for="subject" class="block text-sm font-bold text-white/80">Subject</label>
                    <div class="mt-2">
                        <input id="subject" name="subject" type="text" value="{{ old('subject', request('subject')) }}" placeholder="How can we help?" class="block w-full rounded-xl border-gray-200 px-5 py-3 text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500 border bg-gray-50 focus:bg-white transition-colors outline-none font-medium" required>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label for="message" class="block text-sm font-bold text-white/80">How can we help you?</label>
                    <div class="mt-2">
                        <textarea id="message" name="message" rows="4" placeholder="Tell us about your project, expected API volume, and any enterprise requirements..." class="block w-full rounded-xl border-gray-200 px-5 py-3 text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500 border bg-gray-50 focus:bg-white transition-colors outline-none font-medium" required>{{ old('message', request('message')) }}</textarea>
                    </div>
                </div>
                <div class="md:col-span-2 pt-2">
                    <button type="submit" class="w-full rounded-xl bg-amber-500 px-8 py-4 text-center text-sm font-bold text-black shadow-md hover:bg-amber-400 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-600 transition-all transform hover:-translate-y-0.5">Send Message</button>
                </div>
            </form>
    </div>
</div>
@endsection
