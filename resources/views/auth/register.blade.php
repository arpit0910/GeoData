<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - SetuGeo API</title>
    <meta name="robots" content="noindex, nofollow, noarchive">
    @include('website.partials.assets')
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #000000; color: #ffffff; }
        .orange-gradient-line {
            height: 1px;
            background: linear-gradient(to right, transparent, #f59e0b, transparent);
            border: none;
        }
        input { 
            background-color: rgba(255,255,255,0.03) !important; 
            color: white !important; 
            border: 1px solid rgba(255,255,255,0.1) !important; 
            transition: all 0.3s ease;
        }
        input:focus { 
            border-color: #f59e0b !important; 
            box-shadow: 0 0 15px rgba(245, 158, 11, 0.1) !important;
            background-color: rgba(255,255,255,0.05) !important;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(20px);
            border-left: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="auth-site bg-[#000000] min-h-screen flex">
    
    @include('auth.brand')
    <!-- Right Side: Register Form -->
    <div class="w-full lg:w-1/2 flex justify-center p-6 sm:p-12 relative glass-panel min-h-screen">
        <div class="max-w-md w-full my-auto lg:py-10">
            <!-- Mobile Logo -->
            <div class="lg:hidden text-center mb-10">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="SetuGeo Logo" class="h-16 w-auto mx-auto mb-4">
                </a>
                <h2 class="text-2xl font-bold text-white">Create your account</h2>
            </div>

            <div class="mb-6 hidden lg:block">
                <h2 class="text-4xl font-extrabold text-white mb-2 leading-snug">Create Account</h2>
                <p class="text-gray-400 text-sm">Get started with your free developer account.</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500/20 p-4 mb-8 rounded-2xl">
                    <ul class="list-disc list-inside text-sm text-red-400">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
                @csrf
                @if($chosen)
                    <input type="hidden" name="plan" value="{{ $chosen->id }}">
                    <p class="sg-notice">Continue to <b>{{ $chosen->name }}</b> · {{ ucfirst($chosen->billing_cycle) }}. Review the plan before activation.</p>
                @endif
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-400 mb-2">Full Name</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}" placeholder="John Doe"
                        class="block w-full px-5 py-4 rounded-2xl focus:outline-none sm:text-sm">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-400 mb-2">Email Address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" placeholder="name@company.com"
                        class="block w-full px-5 py-4 rounded-2xl focus:outline-none sm:text-sm">
                </div>

                <div x-data="{ show: false }">
                    <label for="password" class="block text-sm font-semibold text-gray-400 mb-2">Password</label>
                    <div class="relative">
                        <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="new-password"
                            placeholder="••••••••"
                            class="block w-full px-5 py-4 rounded-2xl focus:outline-none sm:text-sm pr-12">
                        <button type="button" :aria-label="show ? 'Hide password' : 'Show password'" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-amber-500 transition-colors">
                            <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <div x-data="{ show: false }">
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-400 mb-2">Confirm Password</label>
                    <div class="relative">
                        <input id="password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" required autocomplete="new-password"
                            placeholder="••••••••"
                            class="block w-full px-5 py-4 rounded-2xl focus:outline-none sm:text-sm pr-12">
                        <button type="button" :aria-label="show ? 'Hide password' : 'Show password'" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-amber-500 transition-colors">
                            <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="group relative w-full flex items-center justify-center py-4 px-6 border border-transparent rounded-2xl text-lg font-bold text-black bg-amber-500 hover:bg-amber-400 focus:outline-none focus:ring-4 focus:ring-amber-500/30 transition-all duration-300 shadow-[0_10px_30px_rgba(245,158,11,0.2)]">
                        Create Free Account
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </button>
                </div>
            </form>

            <div class="mt-8">
                <div class="orange-gradient-line mb-6"></div>
                <p class="text-center text-sm text-gray-400">
                    Already have an account? 
                    <a href="{{ route('login', ['plan' => $chosen?->id]) }}" class="font-bold text-amber-500 hover:text-amber-400 ml-1 transition-colors">Sign In</a>
                </p>
            </div>

            <div class="mt-8 text-center">
                <a href="{{ url('/') }}" class="text-xs font-bold text-gray-400 hover:text-gray-400 inline-flex items-center transition-colors uppercase tracking-widest">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Website
                </a>
            </div>
        </div>
    </div>
</body>
</html>
