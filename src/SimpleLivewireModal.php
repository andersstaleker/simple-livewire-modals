<?php

namespace Andersstaleker\SimpleLivewireModals;

use Livewire\Component;

/**
 * Base for Livewire components rendered with <x-simple-livewire-modals::dialog> as the root.
 */
abstract class SimpleLivewireModal extends Component
{
    protected function openModal(): void
    {
        $this->dispatch('simple-livewire-modal-open');
    }

    protected function closeModal(): void
    {
        $this->dispatch('simple-livewire-modal-close');
    }
}
