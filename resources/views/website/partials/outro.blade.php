<section id="contact" class="outro">
    <p>Tell us what you’re building.</p>
    <div><a href="{{ route('contact',['subject'=>'API sales enquiry']) }}" data-roll>Talk to sales</a><a href="{{ auth()->check()?route('dashboard'):route('register') }}" data-roll>{{ auth()->check()?'Dashboard':'Get started' }} ↗</a></div>
</section>