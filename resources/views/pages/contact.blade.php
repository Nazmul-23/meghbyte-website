@extends('layouts.app')

@section('content')
<section class="phead">
    <div class="wrap">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / Contact</div>
        <h1>Get a quote</h1>
        <p class="lead">Tell us what you want to build. We reply within 24 hours, usually with a few questions and a time for a free call.</p>
    </div>
</section>

<section class="sec" style="padding-top:50px">
    <div class="wrap contact">
        <div class="offer">
            <h2>What happens next</h2>
            <ul>
                <li>We read your message and reply within 24 hours</li>
                <li>A free 30-minute call</li>
                <li>A written proposal with scope, timeline and fixed price</li>
                <li>We sign an NDA if you ask</li>
            </ul>
            <div class="wa">Prefer chat? <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp +{{ $wa }}</a></div>
        </div>
        @include('partials.quote-form', ['services' => $services, 'budgets' => $budgets, 'selected' => $selected])
    </div>
</section>
@endsection
