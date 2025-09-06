<?php

namespace App\View\Components\Partials;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class LoadingDots extends Component
{
    public $h;
    public $w;
    public $light;
    public $dark;

    public function __construct($h = 1, $w = 1, $light = 'bg-slate-900', $dark = 'bg-slate-200')
    {
        $this->h = $h;
        $this->w = $w;
        $this->light = $light;
        $this->dark = $dark;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.loading-dots');
    }
}
