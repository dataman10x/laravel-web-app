<?php

namespace App\Livewire\Partials;

use App\Models\GalleryImages;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class GallerySlider extends Component
{
    protected $latestImage;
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
        $this->current = null;
        $this->ids = [];
        $this->getLatestImage();
    }
    
    public function render()
    {
        return view('livewire.partials.gallery-slider', [ 
            'images' => $this->data,           
            'latest' => $this->latestImage
        ]);
    }

    protected function getData()
    {
        $placements = config('constants.gallery_enum_type_1');

        $ids = GalleryImages::where('placement', $placements[0])->orWhere('placement', $placements[2])
        ->orderBy('created_at', 'DESC')->orderBy('order_number', 'ASC')->pluck('collection_name', 'id')->toArray();
        $arrKeys = array_keys($ids);
        $arrValues = array_values($ids);
        $arr = [];
        $this->ids = [];
        foreach ($arrValues as $key => $val) {
            if(!in_array($val, $arr)) {
                $id = $arrKeys[$key];
                array_push($arr, $val);
                array_push($this->ids, $id);
            }
        }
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
            $this->data = GalleryImages::find($id);
    
            if(!is_null($this->data)) {
                $imgs = $this->data->image;
                $countImages = count($imgs);
                $author = $this->data->author;
                $diffHumans = $this->data->created_at->diffForHumans();
                $this->category = $this->data->collection_name;
                $this->latestImage = asset('storage/' . $imgs[0]);
                $suffix = $countImages > 1? ' images': 'image';
                $this->description = "This Category has $countImages $suffix, updated by $author->fullname ($diffHumans)";
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    protected function getLatestImage()
    {
        $placements = config('constants.gallery_enum_type_1');

        $this->getData();

        try {
            $latestImage = GalleryImages::where('placement', $placements[0])->orWhere('placement', $placements[2])
                ->latest('created_at')->first();
            $this->latestImage = asset('storage/' . $latestImage->image[0]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}