<section class="sg-wrap sg-faq">
    @if(request()->routeIs('faq'))
        <h1>Frequently asked questions</h1>
    @else
        <h2>Frequently asked questions</h2>
    @endif
    @forelse($faqs ?? [] as $item)
        <details><summary>{{ $item->question }}</summary><p>{!! nl2br(e($item->answer)) !!}</p></details>
    @empty
        <details><summary>Which APIs can I try for free?</summary><p>New developer accounts include 1,000 credits for Indian PIN code and IFSC lookups. <a href="{{ route('docs') }}#authentication">See how to authenticate requests.</a></p></details>
        <details><summary>How do I choose a plan?</summary><p>Use the <a href="{{ route('pricing') }}">API coverage table</a> to check which endpoints each plan includes. Compare the monthly credit allowance with your expected request volume.</p></details>
        <details><summary>Does yearly billing change my monthly allowance?</summary><p>The yearly price covers twelve months. Each plan lists its monthly credit allowance separately. Check both billing options before choosing.</p></details>
        <details><summary>Can I use the RC and challan APIs today?</summary><p>These APIs are in planning. <a href="{{ route('solutions.show', 'rc-verification-challan') }}">Register interest</a> to share your requirements.</p></details>
    @endforelse
</section>
