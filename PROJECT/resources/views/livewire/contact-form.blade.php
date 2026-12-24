<div class="contact-form-wrap">
    @if ($sent)
        <p class="form-success" role="status">{{ __('portfolio.contact.success') }}</p>
    @endif
    @if ($layanan->isEmpty())
        <p class="surface-note">{{ __('portfolio.contact.empty') }}</p>
    @else
        <form class="contact-form" wire:submit="submit">
            <label>{{ __('portfolio.contact.name') }} <input type="text" wire:model="nama" autocomplete="name" required></label>
            @error('nama') <p class="form-error">{{ $message }}</p> @enderror
            <label>{{ __('portfolio.contact.contact') }} <input type="text" wire:model="kontak" placeholder="{{ __('portfolio.contact.placeholder') }}" required></label>
            @error('kontak') <p class="form-error">{{ $message }}</p> @enderror
            <label>{{ __('portfolio.contact.service') }}
                <select wire:model="layanan_id" required>
                    <option value="">{{ __('portfolio.contact.choose') }}</option>
                    @foreach ($layanan as $item)<option value="{{ $item->id }}">{{ $item->localized('nama') }}</option>@endforeach
                </select>
            </label>
            @error('layanan_id') <p class="form-error">{{ $message }}</p> @enderror
            <label>{{ __('portfolio.contact.message') }} <textarea wire:model="isi" rows="5" required></textarea></label>
            @error('isi') <p class="form-error">{{ $message }}</p> @enderror
            <button class="button" type="submit" wire:loading.attr="disabled">{{ __('portfolio.contact.send') }}</button>
        </form>
    @endif
</div>
