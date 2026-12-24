@php($images = $work->imageUrls())
@if (count($images))
    <div class="work-gallery" data-gallery>
        @foreach ($images as $image)
            <img class="gallery-image" data-gallery-slide src="{{ $image }}"
                 alt="{{ $work->localized('judul') }} · {{ $loop->iteration }}"
                 loading="lazy" @if (! $loop->first) hidden @endif>
        @endforeach
        @if (count($images) > 1)
            <div class="gallery-controls">
                <button type="button" data-gallery-prev aria-label="{{ __('portfolio.work.previous') }}">←</button>
                <span data-gallery-count aria-live="polite">1 / {{ count($images) }}</span>
                <button type="button" data-gallery-next aria-label="{{ __('portfolio.work.next') }}">→</button>
            </div>
        @endif
    </div>
@endif
