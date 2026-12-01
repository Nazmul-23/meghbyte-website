<section class="sec" style="padding-top:40px">
    <div class="wrap">
        <div class="ctaband">
            <div>
            <h2>{{ $title ?? 'Have a project in mind?' }}</h2>
            <p>{{ $text ?? 'Tell us what you want to build. We reply within 24 hours and set up a free 30-minute call.' }}</p>
            </div>
            <div class="ctas">
                <a class="btn btn-light" href="{{ route('contact') }}">Get a quote</a>
                <a class="btn btn-ghost" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">Chat on WhatsApp</a>
            </div>
        </div>
    </div>
</section>
