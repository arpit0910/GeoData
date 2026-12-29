<section class="sg-wrap sg-sales">
    <div>
        <h2>Tell us what you’re building.</h2>
        <p>Share the workflows, API groups and monthly usage you’re planning.</p>
    </div>
    <div class="sg-actions">
        <a class="sg-btn" href="{{ route('contact', ['subject' => ($solution['name'] ?? 'API').' sales enquiry']) }}">Talk to sales →</a>
        <a class="sg-btn sg-outline" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ auth()->check() ? 'Dashboard' : 'Get started' }} →</a>
    </div>
</section>
