<?php

namespace App\View\Components;

use Illuminate\Support\Facades\Route;
use Illuminate\View\Component;
use Closure;

class LanguageTranslatableSwitcher extends Component
{
    public $routeName;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(public $model)
    {
        $this->model = $model;

        $currentRoute = Route::current();

        $this->routeName = $currentRoute->getName();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|Closure|string
     */
    public function render()
    {
        return view('components.language-translatable-switcher');
    }
}
