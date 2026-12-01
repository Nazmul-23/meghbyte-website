@php
    $pageTitle = isset($seo['title']) && $seo['title'] !== 'Meghbyte'
        ? (str_contains($seo['title'], 'Meghbyte') ? $seo['title'] : \Illuminate\Support\Str::limit($seo['title'], 55, '').' | Meghbyte')
        : 'Meghbyte | Websites, apps and business software';
    $pageDesc = $seo['description'] ?? 'Meghbyte builds websites, online stores, mobile apps and custom business software in Laravel and Flutter. Fixed prices, weekly demos, based in Chattogram, Bangladesh.';
    $nav = ['work.index' => 'Work', 'services.index' => 'Services', 'pricing' => 'Pricing', 'about' => 'About'];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @if(!empty($seo['noindex']))<meta name="robots" content="noindex">@endif
    <meta property="og:site_name" content="Meghbyte">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
    <meta property="og:image" content="{{ asset('og.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#F3F6F9">
    <link rel="icon" href="{{ asset('icon.svg') }}?v=4" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Familjen+Grotesk:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,400;8..60,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=5">
    @stack('head')
</head>
<body>
<a class="skip" href="#main">Skip to content</a>

<header class="topbar">
    <div class="wrap">
        <a href="{{ route('home') }}" class="brand" aria-label="Meghbyte home"><img src="{{ asset('icon.svg') }}?v=4" alt="" width="32" height="32"><b class="wm">megh<span>byte</span></b></a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
        <nav class="menu" id="menu" aria-label="Main">
            @foreach($nav as $route => $label)
                <a href="{{ route($route) }}" @class(['active' => request()->routeIs(str_replace('.index', '', $route).'*')])>{{ $label }}</a>
            @endforeach
            <a class="btn btn-primary" href="{{ route('contact') }}">Get a quote</a>
        </nav>
    </div>
</header>

<main id="main">
    @yield('content')
</main>

<footer class="footer">
    <div class="wrap">
        <div class="fgrid">
            <div>
                <a href="{{ route('home') }}" class="brand"><img src="{{ asset('icon.svg') }}?v=4" alt="" width="32" height="32"><b class="wm">megh<span>byte</span></b></a>
                <p class="tag">Websites, apps and business software, built in Chattogram, Bangladesh, for clients in any time zone. Megh is Bangla for cloud.</p>
            </div>
            <div>
                <h4>Services</h4>
                @foreach(\App\Models\Service::published()->get(['title','slug']) as $s)
                    <a href="{{ route('services.show', $s->slug) }}">{{ $s->title }}</a>
                @endforeach
            </div>
            <div>
                <h4>Company</h4>
                <a href="{{ route('work.index') }}">Work</a>
                <a href="{{ route('pricing') }}">Pricing</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('insights.index') }}">Articles</a>
            </div>
            <div>
                <h4>Contact</h4>
                <a href="{{ route('contact') }}">Request a quote</a>
                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp +{{ $wa }}</a>
            </div>
        </div>
        <div class="bottom">
            <span>© {{ date('Y') }} Meghbyte</span>
            <a href="{{ route('privacy') }}">Privacy policy</a>
        </div>
    </div>
</footer>
<script src="{{ asset('js/app.js') }}?v=3" defer></script>
@stack('scripts')
</body>
</html>
