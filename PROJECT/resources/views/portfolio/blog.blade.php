@extends('layouts.portfolio')

@section('title', __('portfolio.blog.title').' — Erik Azwar')

@section('content')
<div class="shell detail-page">
    <div class="section-heading">
        <span class="eyebrow section-kicker">Erik Azwar</span>
        <h1>{{ __('portfolio.blog.title') }}</h1>
        <p>{{ __('portfolio.blog.description') }}</p>
    </div>
    <div class="blog-list">
        @forelse ($artikel as $item)
            <article class="service-card">
                <span class="eyebrow section-kicker">{{ $item->tanggal->format('Y-m-d') }}</span>
                <h2><a href="{{ route((app()->isLocale('en') ? 'en.' : '').'artikel.show', $item->slug) }}">{{ $item->localized('judul') }}</a></h2>
            </article>
        @empty
            <p class="surface-note">{{ __('portfolio.blog.empty') }}</p>
        @endforelse
    </div>
    {{ $artikel->links() }}
</div>
@endsection
