@extends('layouts.app', ['seo' => ['title' => 'Page not found', 'description' => 'This page does not exist.', 'noindex' => true]])

@section('content')
<section class="phead" style="padding-bottom:110px">
    <div class="wrap">
        <h1>Page not found</h1>
        <p class="lead">This page does not exist or has moved.</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:30px">
            <a class="btn btn-primary" href="{{ route('home') }}">Go home</a>
            <a class="btn btn-ghost" href="{{ route('services.index') }}">Services</a>
            <a class="btn btn-ghost" href="{{ route('contact') }}">Get a quote</a>
        </div>
    </div>
</section>
@endsection
