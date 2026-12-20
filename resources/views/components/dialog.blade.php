@props(['title'])

@php($titleId = 'slm-modal-title-'.$this->getId())

{{-- Preserve the native open state while Livewire updates the dialog contents. --}}
<dialog
    wire:ignore.self
    aria-labelledby="{{ $titleId }}"
    x-data="{
        pointerStartedOutside: false,
        open() {
            if (this.$el.open) return

            this.$el.ownerDocument.querySelector('.slm-modal:modal')?.close()
            this.$el.showModal()
        },
        isOutside(event) {
            const { left, right, top, bottom } = this.$el.getBoundingClientRect()
            return event.target === this.$el
                && (event.clientX < left || event.clientX >= right || event.clientY < top || event.clientY >= bottom)
        },
    }"
    x-on:simple-livewire-modal-open.stop="open()"
    x-on:simple-livewire-modal-close.stop="$el.close()"
    x-on:pointerdown="pointerStartedOutside = isOutside($event)"
    x-on:click="if (pointerStartedOutside && isOutside($event)) $el.close()"
    x-on:close="pointerStartedOutside = false"
    {{-- Handle Escape even if native close requests are unavailable after a Livewire response. --}}
    x-on:keydown.escape.stop="if (! $event.defaultPrevented) { $event.preventDefault(); $el.close() }"
    {{ $attributes->class('slm-modal') }}
>
    <div class="slm-modal-header">
        <h2 id="{{ $titleId }}" class="slm-modal-title">{{ $title }}</h2>
        <form method="dialog">
            <button type="submit" class="slm-modal-close" aria-label="{{ __('simple-livewire-modals::modal.close') }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke-linecap="round"/></svg>
            </button>
        </form>
    </div>

    {{ $slot }}
</dialog>
