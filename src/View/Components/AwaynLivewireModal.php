<?php

namespace Andersstaleker\SimpleLivewireModals\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AwaynLivewireModal extends Component
{
    public function __construct(public string $component, public string $title)
    {
    }

    public function render(): View
    {
        return view('simple-livewire-modals::components.awayn-livewire-modal');
    }
}
