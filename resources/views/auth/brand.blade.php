    <div class="hidden lg:flex lg:w-1/2 relative flex-col justify-center px-12 xl:px-24 overflow-hidden">
        <a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo.png') }}" alt="SetuGeo" class="h-16 mb-8"></a>
        <h1 class="text-5xl font-bold tracking-tight">Your SetuGeo <span class="text-amber-400">account</span></h1>
        <p class="text-lg text-gray-300 mt-5 max-w-lg">Manage API keys, check credit usage and choose access for your application.</p>
        <div class="auth-request">
            <span>Example request</span>
            <code>GET /api/v1/pincode/302001</code>
            <pre>{{ json_encode(config('public_examples.pincode-address.samples.302001'), JSON_PRETTY_PRINT) }}</pre>
        </div>
        <a href="{{ route('pricing') }}" class="text-amber-400">Compare plans →</a>
    </div>
