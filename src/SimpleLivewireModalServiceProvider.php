<?php

namespace Andersstaleker\SimpleLivewireModals;

use Andersstaleker\SimpleLivewireModals\View\Components\AwaynLivewireModal;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class SimpleLivewireModalServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'simple-livewire-modals');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'simple-livewire-modals');

        Blade::component('awayn-livewire-modal', AwaynLivewireModal::class);
    }
}
