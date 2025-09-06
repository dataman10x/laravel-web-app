<?php

namespace App\View\Components\Partials;

use App\Models\Testimonials;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TestimonialList extends Component
{
    protected $data;

    public function __construct()
    {
        $this->data = null;
        $this->getData();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partials.testimonial-list', ['testimonials' => $this->data]);
    }

    protected function getData()
    {
        $this->data = Testimonials::whereNotNull('approved_by')->where('is_approved', true)->orderBy('updated_at', 'DESC')->paginate(config('constants.page_paginator_max'));
    }
}
