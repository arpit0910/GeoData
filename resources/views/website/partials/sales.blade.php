<section class="sg-wrap sg-sales">
    <div>
        <h2>Build smarter apps<br>with <em>SetuGeo.</em></h2>
        <p>Get reliable, scalable and developer-friendly data APIs for your product.</p>
    </div>
    <div class="sg-actions">
        <a class="sg-btn" href="{{ route('contact', ['subject' => ($solution['name'] ?? 'API').' sales enquiry']) }}">Talk to sales →</a>
        <a class="sg-btn sg-outline" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ auth()->check() ? 'Dashboard' : 'Get started' }} →</a>
    </div>
</section>
