<section class="section" id="karya">
    <div class="section-heading"><span class="eyebrow section-kicker">{{ __('portfolio.sections.work') }}</span><h2>{{ __('portfolio.sections.work_title') }}</h2></div>
    @if ($karya->isNotEmpty())
        <div class="work-filters" data-work-filters aria-label="{{ __('portfolio.work.filter') }}">
            <button type="button" class="filter-button" data-filter="all" aria-pressed="true">{{ __('portfolio.work.all') }}</button>
            @foreach ($layanan as $service)
                <button type="button" class="filter-button" data-filter="{{ $service->id }}" aria-pressed="false">{{ $service->localized('nama') }}</button>
            @endforeach
        </div>
    @endif
    <div class="work-grid" data-work-grid>
        @forelse ($karya as $item)
            <article class="work-card" data-service="{{ $item->layanan_id }}">
                <a data-work-open href="{{ route((app()->isLocale('en') ? 'en.' : '').'karya.show', $item->slug) }}">
                    @include('portfolio.work-image', ['work' => $item])
                    <div class="work-copy"><span class="eyebrow">{{ $item->layanan->localized('nama') }}</span><h3>{{ $item->localized('judul') }}</h3><p>{{ $item->localized('peran') }} · {{ $item->tahun }}</p></div>
                </a>
                <dialog class="work-dialog" data-work-dialog aria-label="{{ $item->localized('judul') }}">
                    <button class="dialog-close" type="button" data-work-close aria-label="{{ __('portfolio.hero.close') }}">×</button>
                    @include('portfolio.gallery', ['work' => $item])
                    <div class="work-dialog-copy">
                        <h3>{{ $item->localized('judul') }}</h3>
                        @if ($item->localized('deskripsi'))
                            <p class="article-body">{{ $item->localized('deskripsi') }}</p>
                        @endif
                        <a class="back-link" href="{{ route((app()->isLocale('en') ? 'en.' : '').'karya.show', $item->slug) }}">{{ __('portfolio.work.details') }} →</a>
                    </div>
                </dialog>
            </article>
        @empty
            <p class="surface-note">{{ __('portfolio.work.empty') }}</p>
        @endforelse
    </div>
</section>
