<?php

namespace App\Livewire\Partials;

use App\Models\Testimonials;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class TestimonialSlider extends Component
{
    protected $data;
    public $category;
    public $description;
    public $current;
    public $ids;

    public function mount()
    {
        $this->data = null;
        $this->category = null;
        $this->description = null;
        $this->current = 0;
        $this->ids = [];
        $this->getLatestTestimonial();
    }

    public function render()
    {
        return view('livewire.partials.testimonial-slider', [ 
            'testimonials' => $this->data
        ]);
    }

    protected function getData()
    {
        $this->ids = Testimonials::where('is_approved', true)->WhereNotNull('approved_by')
        ->orderBy('created_at', 'DESC')->pluck('id')->toArray();
    }

    public function previous()
    {
        $this->current = $this->current - 1;

        $this->slider($this->current);
    }

    public function next()
    {
        $this->current = is_null($this->current)? 0: $this->current + 1;

        $this->slider($this->current);
    }

    protected function slider($pos = 0)
    {
        $this->getData();

        try {
            $id = $this->ids[$pos];
            $limit = 2;
            if(count($this->data??[]) == 1 && $pos !== 0) {
                $limit = 1;
            }
            $this->data = Testimonials::where('is_approved', true)->WhereNotNull('approved_by')
            ->where('id', '<=', $id)->orderBy('created_at', 'DESC')->limit($limit)->get();
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    protected function getLatestTestimonial()
    {
        $this->getData();

        $this->data = Testimonials::where('is_approved', true)->WhereNotNull('approved_by')
        ->orderBy('created_at', 'DESC')->limit(2)->get();
    }
}
