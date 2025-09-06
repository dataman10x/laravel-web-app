<?php

namespace App\View\Components\Partials;

use App\Models\Categories;
use App\Models\Posts;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BlogPosts extends Component
{
    public $category;
    protected $data;
    protected $enums;

    public function __construct($category = null)
    {
        $this->category = $category;
        $this->data = null;
        $this->enums = config('constants.post_enum_type_1');

        $this->getPosts();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.blog-posts', ['content' => $this->data]);
    }

    protected function getPosts()
    {
        $cats = Categories::where('slug', $this->category)->first();

        if(!is_null($cats)) {
            $this->data = Posts::where('category_id', $cats->id)->where('status', $this->enums[0])->orderBy('created_at', 'DESC')->paginate(config('constants.page_paginator_max'));
        }
    }
}
