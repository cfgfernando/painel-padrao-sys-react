<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        if (request()->header('HX-Request')) {
            return view('layouts.htmx');
        }
        return view('layouts.app');
    }
}
