<section class="sg-wrap sg-faq">
    @if(request()->routeIs('faq'))
        <h1>Frequently asked questions</h1>
    @else
        <h2>Frequently asked questions</h2>
    @endif
    @isset($demo)
        <details><summary>{{ $demo['faq'][0] }}</summary><p>{{ $demo['faq'][1] }}</p></details>
    @endisset
    <details><summary>How do I authenticate requests?</summary><p>Exchange your client key and secret on your server at POST /api/v1/auth/token. Use the access token in the Authorization bearer header. <a href="{{ route('docs') }}#authentication">Read the guide.</a></p></details>
    <details><summary>What happens when I hit a rate limit?</summary><p>The standard API limit is 60 requests per minute, or 300 for qualifying paid or elevated access. If you receive HTTP 429, wait for the indicated retry interval. Credits are tracked separately.</p></details>
    <details><summary>How current is market data?</summary><p>Quotes reflect the latest stored update and may be delayed. Check the timestamp for quotes, trading date for closing prices and NAV date for funds.</p></details>
    <details><summary>Where can I get integration help?</summary><p><a href="{{ route('contact',['subject'=>'Technical support']) }}">Contact support</a> with your endpoint and request ID. Never include tokens or secret keys.</p></details>
    @forelse($faqs ?? [] as $item)
        <details><summary>{{ $item->question }}</summary><p>{!! nl2br(e($item->answer)) !!}</p></details>
    @empty
        <details><summary>Which APIs can I try for free?</summary><p>New developer accounts include 1,000 credits for Indian PIN code and IFSC lookups. <a href="{{ route('docs') }}#authentication">See how to authenticate requests.</a></p></details>
        <details><summary>How do I choose a plan?</summary><p>Use the <a href="{{ route('pricing') }}">API coverage table</a> to check which endpoints each plan includes. Compare the monthly credit allowance with your expected request volume.</p></details>
        <details><summary>Does yearly billing change my monthly allowance?</summary><p>The yearly price covers twelve months. Each plan lists its monthly credit allowance separately. Check both billing options before choosing.</p></details>
        <details><summary>Can I use the RC and challan APIs today?</summary><p>These APIs are in planning. <a href="{{ route('solutions.show', 'rc-verification-challan') }}">Register interest</a> to share your requirements.</p></details>
    @endforelse
</section>
