<?php

namespace Andersstaleker\SimpleLivewireModals;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class SimpleLivewireModalServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'simple-livewire-modals');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'simple-livewire-modals');

        Blade::anonymousComponentNamespace('simple-livewire-modals::components', 'simple-livewire-modals');
    }
}
