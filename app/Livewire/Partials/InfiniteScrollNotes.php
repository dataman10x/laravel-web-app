<?php

namespace App\Livewire\Partials;

use App\Models\InfiniteScrollNotes as ModelsInfiniteScrollNotes;
use Livewire\Component;
use Spatie\Color\Rgba;

class InfiniteScrollNotes extends Component
{
    public $speed;
    public $slides;
    
    public function mount()
    {
        $this->speed = config('constants.infinite_scroller_speeds.norm');
        $this->slides = null;

        $this->getSlides();
    }

    public function render()
    {
        return view('livewire.partials.infinite-scroll-notes');
    }

    protected function getSlides()
    {
        $this->slides = ModelsInfiniteScrollNotes::orderBy('order_number', 'DESC')->orderBy('created_at', 'DESC')->get();
    }

    public function rgbaToHex($rgba)
    {
        $getStr = Rgba::fromString($rgba);
        return $getStr->toHex();
    }
}
