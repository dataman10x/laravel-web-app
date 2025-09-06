<?php

namespace App\View\Components\Includes;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class HeroText extends Component
{
    public $data;
    public $title;
    public $excerpt;
    public $user;
    public $diffTime;

    /**
     * Create a new component instance.
     */
    public function __construct($data)
    {
        $title = $data->title;
        $excerpt = $data->excerpt;
        $user = $data->user;
        $diffTime = $data->created_at->diffForHumans();

        $this->title = $title;
        $this->excerpt = $excerpt;
        $this->user = $user;
        $this->diffTime = $diffTime;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.includes.hero-text');
    }
}
