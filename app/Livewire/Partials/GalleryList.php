<?php

namespace App\Livewire\Partials;

use App\Models\GalleryImages;
use Livewire\Component;

class GalleryList extends Component
{
    protected $data;
    protected $category;
    public $slides;
    public $labels;

    public function mount($category = null)
    {
        $this->data = null;
        $this->category = $category;
        $this->slides = [];
        $this->labels = [];
        $this->getData();
    }

    public function render()
    {
        return view('livewire.partials.gallery-list', ['images' => $this->data, 
        'category' => $this->category
        ]);
    }

    public function getData()
    {
        $placements = config('constants.gallery_enum_type_1');

        if(!is_null($this->category) && $this->category !== '') {
            if($this->category == 'all') {
                $ids = GalleryImages::where('placement', $placements[0])->orWhere('placement', $placements[2])
                    ->orderBy('order_number', 'ASC')->orderBy('created_at', 'DESC')->pluck('collection_name', 'id')->toArray();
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
                $this->data = GalleryImages::whereIn('id', $newIds)->orderBy('order_number', 'ASC')->orderBy('created_at', 'DESC')->paginate(config('constants.page_paginator_max'));
            }
            else {
                $this->data = GalleryImages::where('collection_name', $this->category)->orderBy('order_number', 'ASC')->orderBy('created_at', 'DESC')->paginate(config('constants.page_paginator_max'));
            }
        }
        else {
            $this->data = GalleryImages::where('placement', $placements[0])->orWhere('placement', $placements[2])
                ->orderBy('order_number', 'ASC')->orderBy('created_at', 'DESC')->orderBy('collection_name', 'ASC')
                ->paginate(config('constants.page_paginator_max'));
        }
    }

    public function updateSlides($slide, $label)
    {
        array_push($this->slides, $slide);
        array_push($this->labels, $label);
    }
}
