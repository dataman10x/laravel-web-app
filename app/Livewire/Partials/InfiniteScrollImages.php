<?php

namespace App\Livewire\Partials;

use App\Models\InfiniteScrollImages as ModelsInfiniteScrollImages;
use Livewire\Component;

class InfiniteScrollImages extends Component
{
    public $speed;
    public $slides;
    public $images;
    
    public function mount()
    {
        $this->speed = config('constants.infinite_scroller_speeds.fast');
        $this->slides = null;
        $this->images = [];

        $this->getSlides();
    }

    public function render()
    {
        return view('livewire.partials.infinite-scroll-images');
    }

    protected function getSlides()
    {
        $this->images = [];

        $slides = ModelsInfiniteScrollImages::orderBy('order_number', 'DESC')->orderBy('created_at', 'DESC')->get();
        if(!is_null($slides)) {
            $this->slides = $slides;
            foreach ($slides as $key => $slide) {
                $getImage = $slide->avatar;
                $imagePath = asset("storage/$getImage");
                array_push($this->images, $imagePath);
            }
        }
    }
}
