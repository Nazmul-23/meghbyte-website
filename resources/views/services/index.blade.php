@extends('layouts.app')

@section('content')
<section class="phead">
    <div class="wrap">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / Services</div>
        <h1>Services</h1>
        <p class="lead">Websites, online stores, mobile apps and custom management systems, each with a written fixed price and 30 days of free fixes after launch.</p>
    </div>
</section>

<section class="sec" style="padding-top:60px">
    <div class="wrap">
        <div class="svc-grid" style="margin-top:0;border-top:0">
            @foreach($services as $service)
                <a class="svc" href="{{ route('services.show', $service->slug) }}">
                    <h3>{{ $service->title }}</h3>
                    <p>{{ $service->summary }}</p>
                    @if($service->features)
                        <ul>@foreach(array_slice($service->features, 0, 5) as $f)<li>{{ $f }}</li>@endforeach</ul>
                    @endif
                    @if($service->price_note)<div class="price">{{ $service->price_note }}</div>@endif
                    <span class="more">Details and prices</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
