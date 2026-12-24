@extends('layouts.portfolio')

@section('content')
<div class="shell">
    <section class="hero">
        <div class="hero-copy">
            <div class="eyebrow hero-eyebrow"><span class="status-dot"></span> {{ __('portfolio.hero.location') }}</div>
            <h1>Multimedia Creator <span>&amp; IT Support</span></h1>
            <p>{{ __('portfolio.hero.intro') }}</p>
            <div class="hero-actions">
                <a class="button" href="{{ config('portfolio.whatsapp') }}">{{ __('portfolio.hero.chat') }} <span aria-hidden="true">↗</span></a>
                <a class="button button-ghost" href="#karya">{{ __('portfolio.hero.work') }} <span aria-hidden="true">↓</span></a>
            </div>
            @include('portfolio.showreel')
        </div>
        <div class="hero-art" aria-hidden="true">@include('portfolio.art')</div>
    </section>

    <section class="section about-section" id="tentang">
        <div class="section-heading"><span class="eyebrow section-kicker">{{ __('portfolio.about.kicker') }}</span><h2>{{ __('portfolio.about.title') }}</h2></div>
        <div class="about-copy">
            <p>{{ __('portfolio.about.body') }}</p>
            <div class="profile-facts">
                <span><strong>{{ __('portfolio.about.years') }}</strong> {{ __('portfolio.about.experience') }}</span>
                <span><strong>{{ __('portfolio.about.region') }}</strong> {{ __('portfolio.about.area') }}</span>
            </div>
        </div>
    </section>

    <section class="section" id="layanan">
        <div class="section-heading"><span class="eyebrow section-kicker">{{ __('portfolio.sections.services') }}</span><h2>{{ __('portfolio.nav.services') }}</h2><p>{{ __('portfolio.sections.services_desc') }}</p></div>
        <div class="service-grid">
            @forelse ($layanan as $item)
                <article class="service-card"><span class="card-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $item->localized('nama') }}</h3><p>{{ $item->localized('deskripsi') }}</p></article>
            @empty
                @foreach (__('portfolio.defaults.services') as [$nama, $deskripsi])
                    <article class="service-card"><span class="card-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $nama }}</h3><p>{{ $deskripsi }}</p></article>
                @endforeach
            @endforelse
        </div>
    </section>

    @include('portfolio.work')

    <section class="section" id="homelab">
        <div class="section-heading"><span class="eyebrow section-kicker">{{ __('portfolio.sections.lab') }}</span><h2>Homelab</h2></div>
        <div class="surface-note">{{ __('portfolio.lab') }}</div>
    </section>

    @if ($testimoni->isNotEmpty())
        <section class="section" id="testimoni">
            <div class="section-heading"><span class="eyebrow section-kicker">{{ __('portfolio.sections.clients') }}</span><h2>{{ __('portfolio.sections.testimonials') }}</h2></div>
            <div class="service-grid">
                @foreach ($testimoni as $item)
                    <blockquote class="service-card"><p>“{{ $item->localized('isi') }}”</p><strong>{{ $item->nama }}</strong></blockquote>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section" id="faq">
        <div class="section-heading"><span class="eyebrow section-kicker">{{ __('portfolio.sections.faq') }}</span><h2>FAQ</h2></div>
        <div class="faq-list">
            @forelse ($faq as $item)
                <details><summary>{{ $item->localized('pertanyaan') }}</summary><p>{{ $item->localized('jawaban') }}</p></details>
            @empty
                @foreach (__('portfolio.defaults.faq') as [$question, $answer])
                    <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
                @endforeach
            @endforelse
        </div>
    </section>

    <section class="contact-banner" id="kontak">
        <div><span class="eyebrow">{{ __('portfolio.nav.contact') }}</span><h2>{{ __('portfolio.contact.title') }}</h2><p>{{ __('portfolio.contact.body') }}</p></div>
        <a class="button" href="{{ config('portfolio.whatsapp') }}">{{ __('portfolio.hero.chat') }} ↗</a>
    </section>
    <div class="contact-section"><livewire:contact-form /></div>
</div>
@endsection
