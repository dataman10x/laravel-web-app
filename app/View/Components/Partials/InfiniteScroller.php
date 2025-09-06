<?php

namespace App\View\Components\partials;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InfiniteScroller extends Component
{
    public $speed;

    public function __construct($speed = null)
    {
        $this->speed = $speed;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.infinite-scroller');
    }
}
