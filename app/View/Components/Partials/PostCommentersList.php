<?php

namespace App\View\Components\Partials;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\View\Component;

class PostCommentersList extends Component
{
    public $post;
    public $category;
    protected $data;

    /**
     * Create a new component instance.
     */
    public function __construct($post = null, $category = null)
    {
        $this->post = $post;
        $this->category = $category;

        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.post-commenters-list', ['commenters' => $this->data]);
    }

    protected function getData()
    {
        try {
            $this->data = $this->post->commenters();
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
