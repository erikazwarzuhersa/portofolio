<!doctype html>
@php
    $english = app()->isLocale('en');
    $routePrefix = $english ? 'en.' : '';
    $currentRoute = request()->route()->getName();
    $baseRoute = str_starts_with($currentRoute, 'en.') ? substr($currentRoute, 3) : $currentRoute;
    $switchRoute = ($english ? '' : 'en.').$baseRoute;
@endphp
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand-mark.svg') }}">
    <meta name="description" content="{{ __('portfolio.meta') }}">
    <title>@yield('title', 'Erik Azwar Zuhersa — Multimedia & IT Support')</title>
    <script>
        document.documentElement.dataset.theme = localStorage.getItem('portfolio-theme') || 'light';
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="{{ route($routePrefix.'home') }}" aria-label="Erik Azwar Zuhersa">
                <img class="brand-mark" src="{{ asset('images/brand-mark.svg') }}" alt="" width="42" height="42">
                <span class="brand-name">Erik Azwar Zuhersa <small>Portfolio</small></span>
            </a>
            <nav class="main-nav" id="main-nav" aria-label="{{ __('portfolio.nav.main') }}">
                <a href="{{ route($routePrefix.'home') }}#tentang">{{ __('portfolio.nav.about') }}</a>
                <a href="{{ route($routePrefix.'home') }}#layanan">{{ __('portfolio.nav.services') }}</a>
                <a href="{{ route($routePrefix.'home') }}#karya">{{ __('portfolio.nav.work') }}</a>
                <a href="{{ route($routePrefix.'home') }}#faq">{{ __('portfolio.nav.faq') }}</a>
                <a href="{{ route($routePrefix.'blog') }}">{{ __('portfolio.nav.blog') }}</a>
            </nav>
            <div class="header-actions">
                <a class="language-toggle" href="{{ route($switchRoute, request()->route()->parameters()) }}" hreflang="{{ $english ? 'id' : 'en' }}" aria-label="{{ $english ? 'Bahasa Indonesia' : 'English' }}">{{ $english ? 'ID' : 'EN' }}</a>
                <button class="icon-button" type="button" data-theme-toggle aria-label="{{ __('portfolio.nav.theme') }}" title="{{ __('portfolio.nav.theme') }}">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20.5 14A8.5 8.5 0 0 1 10 3.5 8.5 8.5 0 1 0 20.5 14Z"/></svg>
                </button>
                <a class="button button-small header-contact" href="{{ route($routePrefix.'home') }}#kontak">{{ __('portfolio.nav.contact') }}</a>
                <button class="icon-button menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="main-nav" aria-label="{{ __('portfolio.nav.menu') }}">☰</button>
            </div>
        </div>
    </header>
    <main>@yield('content')</main>
    <footer class="site-footer">
        <div class="shell footer-inner">
            <span>© {{ now()->year }} Erik Azwar Zuhersa</span>
            <a href="{{ route($routePrefix.'home') }}">{{ __('portfolio.nav.back') }} ↑</a>
        </div>
    </footer>
</body>
</html>
