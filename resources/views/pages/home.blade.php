@extends('layouts.app')

@push('head')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => 'Meghbyte',
    'description' => 'Software studio in Chattogram, Bangladesh, building websites, online stores, mobile apps and custom business software.',
    'url' => url('/'),
    'telephone' => '+'.$wa,
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Chattogram', 'addressCountry' => 'BD'],
    'areaServed' => 'Worldwide',
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
<section class="hero">
    <div class="wrap">
        <div>
            <h1>Websites, apps and business software for growing companies</h1>
            <p class="lead">Meghbyte is a small software studio in Chattogram, Bangladesh, led by Nazmul Hossain. We build in Laravel and Flutter, agree a fixed price in writing before work starts, and send you a working demo link every week.</p>
            <div class="ctas">
                <a class="btn btn-primary" href="{{ route('contact') }}">Get a quote</a>
                <a class="btn btn-ghost" href="{{ route('work.index') }}">See our work</a>
            </div>
            <ul class="facts">
                <li>Reply within 24 hours</li>
                <li>30 days of free fixes after launch</li>
                <li>NDA on request</li>
            </ul>
        </div>
        <div class="sky" aria-hidden="true">
            <svg class="cloud" viewBox="0 0 400 200" fill="currentColor"><circle cx="110" cy="120" r="70"/><circle cx="200" cy="90" r="90"/><circle cx="300" cy="125" r="62"/><rect x="40" y="120" width="320" height="80" rx="40"/></svg>
            <div class="rain"></div>
            <figure class="s1"><img src="{{ asset('images/work/coaching-center-management-system.webp') }}?v=1" alt="" width="1600" height="925"><figcaption>Coaching centre system</figcaption></figure>
            <figure class="s2"><img src="{{ asset('images/work/laravel-ecommerce-store.webp') }}?v=1" alt="" width="1600" height="925"><figcaption>Online store admin</figcaption></figure>
        </div>
    </div>
</section>

<div class="stackline">
    <div class="wrap"><b>What we build with</b> Laravel, PHP, Flutter, PostgreSQL, MySQL, Livewire, Tailwind CSS, Firebase, Stripe, PayPal and bKash</div>
</div>

@if($projects->isNotEmpty())
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <div>
                <h2 class="title">Recent work</h2>
                <p class="lead">Systems we built for our own businesses, and demo projects that show the kind of software we make for clients.</p>
            </div>
            <a class="textlink" href="{{ route('work.index') }}">All projects</a>
        </div>
        <div class="cases">
            @foreach($projects as $project)
                @include('partials.project-card', ['project' => $project])
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="sec" style="padding-top:20px">
    <div class="wrap">
        <div class="sec-head">
            <h2 class="title">What we build</h2>
            <a class="textlink" href="{{ route('services.index') }}">Service details</a>
        </div>
        <div class="svc-grid">
            @foreach($services as $service)
                <a class="svc" href="{{ route('services.show', $service->slug) }}">
                    <h3>{{ $service->title }}</h3>
                    <p>{{ $service->summary }}</p>
                    @if($service->features)
                        <ul>@foreach(array_slice($service->features, 0, 4) as $f)<li>{{ $f }}</li>@endforeach</ul>
                    @endif
                    @if($service->price_note)<div class="price">{{ $service->price_note }}</div>@endif
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="sec" style="padding-top:20px">
    <div class="wrap">
        <h2 class="title">How a project runs</h2>
        <div class="steps">
            <div class="step"><h3>Free call</h3><p>30 minutes to talk through your goals, your users and your deadline.</p></div>
            <div class="step"><h3>Written proposal</h3><p>Scope, timeline and a fixed price, sent within 48 hours of the call.</p></div>
            <div class="step"><h3>Design and build</h3><p>We design the screens first, then build. You get a demo link every week.</p></div>
            <div class="step"><h3>Launch</h3><p>We deploy, hand over the logins, show your team how it works and fix bugs free for 30 days.</p></div>
        </div>
    </div>
</section>

@if($packages->isNotEmpty())
<section class="sec" style="padding-top:20px">
    <div class="wrap">
        <div class="sec-head">
            <div>
                <h2 class="title">Starting prices</h2>
                <p class="lead">In US dollars. After the free call you get a written proposal with the exact price for your project.</p>
            </div>
            <a class="textlink" href="{{ route('pricing') }}">All packages</a>
        </div>
        <div class="price-grid">
            @foreach($packages as $package)
                @include('partials.price-card', ['package' => $package])
            @endforeach
        </div>
    </div>
</section>
@endif

@if($faqs->isNotEmpty())
<section class="sec" style="padding-top:20px">
    <div class="wrap">
        <h2 class="title">Common questions</h2>
        <div class="faq">
            @foreach($faqs as $faq)
                <details @if($loop->first) open @endif><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="sec" id="contact" style="padding-top:20px">
    <div class="wrap contact">
        <div class="offer">
            <h2>Tell us about your project</h2>
            <ul>
                <li>We reply within 24 hours</li>
                <li>A free 30-minute call to understand what you need</li>
                <li>A written proposal with a fixed price</li>
                <li>We sign an NDA if you ask</li>
            </ul>
            <div class="wa">Prefer chat? <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">Message us on WhatsApp</a></div>
        </div>
        @include('partials.quote-form', ['budgets' => $budgets])
    </div>
</section>
@endsection
