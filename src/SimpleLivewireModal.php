<?php

namespace Andersstaleker\SimpleLivewireModals;

use Livewire\Component;

/**
 * Base for Livewire components mounted inside <x-awayn-livewire-modal>.
 * The events bubble from the component's root element to its own dialog frame.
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
