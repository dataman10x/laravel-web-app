<?php

namespace App\View\Components\Partials;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PostRatingList extends Component
{
    public $post;
    protected $data;
    
    /**
     * Create a new component instance.
     */
    public function __construct($post = null)
    {
        $this->post = $post;

        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.post-rating-list', ['raters' => $this->data]);
    }

    protected function getData()
    {
        try {
            $this->data = $this->post->ratersAll();
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
