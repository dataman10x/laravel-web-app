<?php

namespace App\View\Components\Partials;

use App\Models\Posts;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BlogView extends Component
{
    public $id;
    public $category;
    public $extras;
    public $cid;
    public $uniqueViews;
    protected $data;
    protected $enums;

    public function __construct($id = null, $category = null, $extras = null, $cid = null)
    {
        $this->id = $id;
        $this->category = $category;
        $this->extras = $extras;
        $this->cid = $cid;
        $this->data = null;
        $this->enums = config('constants.post_enum_type_1');
        $this->uniqueViews = 0;
        $this->getPost();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.blog-view', ['post' => $this->data]);
    }

    protected function getPost()
    {
        $this->data = Posts::where('slug', $this->id)->where('status', $this->enums[0])->first();
        
        $this->data->addViews($this->data, $this->id);
        $this->uniqueViews = $this->data->getViews($this->data, $this->id);
    }
}
