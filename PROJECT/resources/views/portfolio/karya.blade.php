@extends('layouts.portfolio')

@section('title', $karya->localized('judul').' — Erik Azwar')

@section('content')
<div class="shell detail-page">
    <a class="back-link" href="{{ route((app()->isLocale('en') ? 'en.' : '').'home') }}#karya">← {{ __('portfolio.work.back') }}</a>
    <div class="section-heading">
        <span class="eyebrow section-kicker">{{ $karya->layanan->localized('nama') }}</span>
        <h1>{{ $karya->localized('judul') }}</h1>
        <p>{{ $karya->localized('peran') }} · {{ $karya->tahun }}</p>
    </div>
    @if (count($karya->imageUrls()))
        @include('portfolio.gallery', ['work' => $karya])
    @else
        @include('portfolio.work-image', ['work' => $karya])
    @endif
    @if ($karya->localized('deskripsi'))
        <section class="project-description">
            <h2>{{ __('portfolio.work.description') }}</h2>
            <p class="article-body">{{ $karya->localized('deskripsi') }}</p>
        </section>
    @endif
    <div class="detail-links">
        @if ($karya->video)
            @if (\Illuminate\Support\Str::startsWith($karya->video, ['https://', 'http://']))
                <a class="button" href="{{ $karya->video }}">{{ __('portfolio.work.video') }} ↗</a>
            @else
                <video class="work-video" controls preload="metadata" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($karya->video) }}"></video>
            @endif
        @endif
        @if ($karya->tautan)<a class="button" href="{{ $karya->tautan }}">{{ __('portfolio.work.link') }} ↗</a>@endif
    </div>
</div>
@endsection
