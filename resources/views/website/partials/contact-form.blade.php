    <div>
        @if(session('success'))<div class="sg-notice" role="status">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="sg-notice" role="alert">{{ session('error') }}</div>@endif
        @if($errors->any())
            <ul class="sg-notice" role="alert">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif
        <form data-enquiry action="{{ route('contact.post') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @csrf
                <input name="company_fax" autocomplete="off" hidden tabindex="-1">
                @unless(isset($defaultSubject))
                    <label class="md:col-span-2">Enquiry type
                        <select name="topic" class="w-full p-3 mt-2 rounded-xl" data-topic>
                            @foreach(['General enquiry','Technical support','Enterprise sales','Product interest'] as $topic)
                                <option @selected(old('topic', str_contains(strtolower((string) request('subject')), 'sales') ? 'Enterprise sales' : (isset($defaultSubject) ? 'Product interest' : 'General enquiry')) === $topic)>{{ $topic }}</option>
                            @endforeach
                        </select>
                    </label>
                @endunless
                <div>
                    <label for="first-name" class="block text-sm font-bold text-white/80">First name</label>
                    <div class="mt-2">
                        <input type="text" maxlength="100" name="first-name" id="first-name" value="{{ old('first-name') }}" autocomplete="given-name" placeholder="John" class="block w-full rounded-xl border-gray-200 px-5 py-3 text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500 border bg-gray-50 focus:bg-white transition-colors outline-none font-medium" required>
                    </div>
                </div>
                <div>
                    <label for="last-name" class="block text-sm font-bold text-white/80">Last name</label>
                    <div class="mt-2">
                        <input type="text" maxlength="100" name="last-name" id="last-name" value="{{ old('last-name') }}" autocomplete="family-name" placeholder="Doe" class="block w-full rounded-xl border-gray-200 px-5 py-3 text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500 border bg-gray-50 focus:bg-white transition-colors outline-none font-medium" required>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label for="email" class="block text-sm font-bold text-white/80">Email address</label>
                    <div class="mt-2">
                        <input maxlength="255" id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" placeholder="john.doe@company.com" class="block w-full rounded-xl border-gray-200 px-5 py-3 text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500 border bg-gray-50 focus:bg-white transition-colors outline-none font-medium" required>
                    </div>
                </div>
                <label>Company (optional)
                    <input class="w-full p-3 mt-2 rounded-xl" name="company" autocomplete="organization" maxlength="100" value="{{ old('company') }}">
                </label>
                <label>Monthly API calls (optional)
                    <input class="w-full p-3 mt-2 rounded-xl" name="monthly_calls" type="number" min="0" max="999999999999" value="{{ old('monthly_calls', is_numeric(request('volume')) ? request('volume') : '') }}">
                </label>
                <div class="md:col-span-2">
                    <label for="subject" class="block text-sm font-bold text-white/80">Subject</label>
                    <div class="mt-2">
                        <input maxlength="255" id="subject" name="subject" type="text" value="{{ old('subject', $defaultSubject ?? request('subject')) }}" placeholder="How can we help?" class="block w-full rounded-xl border-gray-200 px-5 py-3 text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500 border bg-gray-50 focus:bg-white transition-colors outline-none font-medium" required>
                    </div>
                </div>
                @unless(isset($defaultSubject))
                    <fieldset class="md:col-span-2 enterprise-fields" data-enterprise>
                        <legend>Products of interest (optional)</legend>
                        @foreach(config('solutions') as $code=>$product)
                            <label><input type="checkbox" name="products[]" value="{{ $code }}" @checked(in_array($code,(array)old('products',request('products',[])),true))> {{ $product['name'] }}{{ empty($product['upcoming'])?'':' (planned)' }}</label>
                        @endforeach
                        <label>What are you building? (optional)<input name="use_case" maxlength="240" value="{{ old('use_case') }}" placeholder="For example, supplier onboarding"></label>
                    </fieldset>
                @endunless
                <div class="md:col-span-2">
                    <label for="message" class="block text-sm font-bold text-white/80">How can we help you?</label>
                    <div class="mt-2">
                        <textarea id="message" name="message" maxlength="10000" rows="4" placeholder="Which APIs do you need? Describe the workflow, integration requirements and expected launch date." class="block w-full rounded-xl border-gray-200 px-5 py-3 text-gray-900 shadow-sm focus:border-amber-500 focus:ring-amber-500 border bg-gray-50 focus:bg-white transition-colors outline-none font-medium" required>{{ old('message', request('message')) }}</textarea>
                    </div>
                </div>
                <div class="md:col-span-2 pt-2">
                    <button type="submit" class="w-full rounded-xl bg-amber-500 px-8 py-4 text-center text-sm font-bold text-black shadow-md hover:bg-amber-400 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-600 transition-all transform hover:-translate-y-0.5">{{ isset($defaultSubject) ? 'Register interest' : 'Send message' }}</button>
                </div>
            </form>
    </div>
