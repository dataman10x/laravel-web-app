<?php

namespace App\Livewire\Partials;

use Livewire\Component;

class ProfileGallery extends Component
{
    public $slides;
    public $labels;
    public $profile;
    public $user;

    public function mount($profile = null, $user = null)
    {
        $this->profile = $profile;
        $this->user = $user;
        $this->slides = [];
        $this->labels = [];
    }

    public function render()
    {
        return view('livewire.partials.profile-gallery');
    }

    public function updateSlides($slide, $label)
    {
        array_push($this->slides, $slide);
        array_push($this->labels, $label);
    }
}
