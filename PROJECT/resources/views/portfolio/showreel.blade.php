@php($videoId = config('portfolio.showreel_youtube_id'))
@if (is_string($videoId) && preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId))
    <button class="showreel-trigger" type="button" data-showreel-open="{{ $videoId }}">
        <span aria-hidden="true">▶</span> {{ __('portfolio.hero.showreel') }}
    </button>
    <dialog class="showreel-dialog" data-showreel-dialog aria-label="Showreel">
        <button class="dialog-close" type="button" data-showreel-close aria-label="{{ __('portfolio.hero.close') }}">×</button>
        <div class="video-frame" data-video-frame></div>
    </dialog>
@endif
