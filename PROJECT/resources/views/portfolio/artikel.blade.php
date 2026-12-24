@extends('layouts.portfolio')

@section('title', $artikel->localized('judul').' — Erik Azwar')

@section('content')
<article class="shell detail-page">
    <a class="back-link" href="{{ route((app()->isLocale('en') ? 'en.' : '').'blog') }}">← {{ __('portfolio.blog.back') }}</a>
    <div class="section-heading">
        <span class="eyebrow section-kicker">{{ $artikel->tanggal->format('Y-m-d') }}</span>
        <h1>{{ $artikel->localized('judul') }}</h1>
    </div>
    <div class="article-body">{{ $artikel->localized('isi') }}</div>
</article>
@endsection
