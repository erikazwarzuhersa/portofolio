const filters = document.querySelector('[data-work-filters]');
const cards = document.querySelectorAll('[data-work-grid] [data-service]');

filters?.addEventListener('click', (event) => {
    const button = event.target.closest('[data-filter]');
    if (!button) return;

    filters.querySelectorAll('[data-filter]').forEach((item) => {
        item.setAttribute('aria-pressed', String(item === button));
    });
    cards.forEach((card) => {
        card.hidden = button.dataset.filter !== 'all' && card.dataset.service !== button.dataset.filter;
    });
});

const trigger = document.querySelector('[data-showreel-open]');
const dialog = document.querySelector('[data-showreel-dialog]');
const frame = document.querySelector('[data-video-frame]');

trigger?.addEventListener('click', () => {
    const video = document.createElement('iframe');
    video.src = 'https://www.youtube-nocookie.com/embed/' + trigger.dataset.showreelOpen + '?autoplay=1';
    video.title = 'Showreel';
    video.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
    video.allowFullscreen = true;
    frame.replaceChildren(video);
    dialog.showModal();
});

dialog?.querySelector('[data-showreel-close]')?.addEventListener('click', () => dialog.close());
dialog?.addEventListener('close', () => {
    frame.replaceChildren();
    trigger?.focus();
});

document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const slides = [...gallery.querySelectorAll('[data-gallery-slide]')];
    const count = gallery.querySelector('[data-gallery-count]');
    let current = 0;

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, position) => { slide.hidden = position !== current; });
        if (count) count.textContent = `${current + 1} / ${slides.length}`;
    };

    gallery.querySelector('[data-gallery-prev]')?.addEventListener('click', () => show(current - 1));
    gallery.querySelector('[data-gallery-next]')?.addEventListener('click', () => show(current + 1));
    gallery.closest('dialog')?.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') show(current - 1);
        if (event.key === 'ArrowRight') show(current + 1);
    });
    gallery.closest('dialog')?.addEventListener('close', () => show(0));
});

document.querySelectorAll('[data-work-open]').forEach((link) => {
    const modal = link.parentElement.querySelector('[data-work-dialog]');
    link.addEventListener('click', (event) => {
        if (!modal || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        modal.showModal();
    });
    modal?.querySelector('[data-work-close]')?.addEventListener('click', () => modal.close());
    modal?.addEventListener('close', () => link.focus());
});
