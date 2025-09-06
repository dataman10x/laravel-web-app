<?php

namespace App\View\Components\Partials;

use App\Models\Posts;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BlogList extends Component
{
    public $category;
    protected $data;
    protected $featured;
    protected $enums;

    public function __construct($category = null)
    {
        $this->category = $category;
        $this->data = null;
        $this->featured = null;
        $this->enums = config('constants.post_enum_type_1');

        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.blog-list', ['content' => $this->data, 'focus' => $this->featured]);
    }

    protected function getData()
    {
        if($this->category == 'categories') {
            $this->getCategories();
        }
        elseif($this->category == 'featured') {
            $this->getFeatured();
        }
        else {
            $this->getAll();
        }
    }

    protected function getCategories()
    {
        $ids = Posts::where('status', $this->enums[0])->where('featured', false)->orderBy('created_at', 'DESC')->pluck('category_id', 'id')->toArray();
        $arrKeys = array_keys($ids);
        $arrValues = array_values($ids);
        $arr = [];
        $newIds = [];
        foreach ($arrValues as $key => $val) {
            if(!in_array($val, $arr)) {
                $id = $arrKeys[$key];
                array_push($arr, $val);
                array_push($newIds, $id);
            }
        }
        $this->data = Posts::whereIn('id', $newIds)->orderBy('created_at', 'DESC')->paginate(config('constants.page_paginator_max'));
    }

    protected function getFeatured()
    {
        $this->data = Posts::where('status', $this->enums[0])->where('featured', true)->orderBy('created_at', 'desc')->paginate(config('constants.page_paginator_max'));
    }

    protected function getAll()
    {
        $this->featured = Posts::where('status', $this->enums[0])->where('featured', true)->orderBy('created_at', 'desc')->limit(config('constants.max_featured_items'))->get();
        $this->data = Posts::where('status', $this->enums[0])->where('featured', false)->orderBy('created_at', 'desc')->paginate(config('constants.page_paginator_max'));
    }
}
