@extends('layouts.app')

@section('content')
<section class="phead">
    <div class="wrap">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / About</div>
        <h1>About Meghbyte</h1>
        @if(!empty($about['mission']))<p class="lead">{{ $about['mission'] }}</p>@endif
    </div>
</section>

<section class="sec" style="padding-top:60px">
    <div class="wrap split">
        <div class="prose">
            @foreach((array) ($about['story'] ?? []) as $para)
                <p>{{ $para }}</p>
            @endforeach
        </div>
        <aside>
            <div class="aside-card sticky">
                <img src="{{ asset('icon.svg') }}?v=4" alt="" width="56" height="56">
                <h2 style="margin-top:16px;font-size:26px">Based in Chattogram, Bangladesh</h2>
                <p>Led by Nazmul Hossain. We work with clients in Bangladesh and abroad, in English or Bangla.</p><p style="margin-top:16px"><a class="textlink" href="{{ route('contact') }}">Get a quote</a></p>
            </div>
        </aside>
    </div>
</section>

@if(!empty($about['values']))
<section class="sec" style="padding-top:20px">
    <div class="wrap">
        <h2 class="title">How we work with clients</h2>
        <div class="cards3">
            @foreach($about['values'] as $value)
                <div class="card"><h3>{{ $value['title'] }}</h3><p>{{ $value['text'] }}</p></div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="sec" style="padding-top:20px">
    <div class="wrap">
        <h2 class="title">Tools we use</h2>
        <div class="chips" style="margin-top:22px">
            @foreach(['Laravel', 'PHP', 'Flutter', 'Dart', 'PostgreSQL', 'MySQL', 'Livewire', 'Tailwind CSS', 'Firebase', 'Docker', 'GitHub', 'Figma'] as $t)<span>{{ $t }}</span>@endforeach
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
