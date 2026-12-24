@php($imageUrl = $work->imageUrls()[0] ?? null)
@if ($imageUrl)
    <img class="work-image" src="{{ $imageUrl }}" alt="{{ $work->localized('judul') }}" loading="lazy">
@else
    <div class="work-placeholder" aria-hidden="true">EA.</div>
@endif
