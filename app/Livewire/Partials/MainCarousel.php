<?php

namespace App\Livewire\Partials;

use App\Models\GalleryImages;
use App\Models\SettingsApp;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class MainCarousel extends Component
{
    protected $defaultGallery;
    public $data;
    public $carouselActive;
    public $carouselIntervalTime;
    public $carouselDisableAutoplay;

    public function mount($sliderActive=true, $sliderIntervalTime=4000, 
        $sliderDisableAutoplay=false)
    {
        $this->defaultGallery = [
            [
                'imgSrc' => 'https://penguinui.s3.amazonaws.com/component-assets/carousel/default-slide-1.webp',
                'imgAlt' => 'Vibrant abstract painting with swirling blue and light pink hues on a canvas.',
            ],
            [
                'imgSrc' => 'https://penguinui.s3.amazonaws.com/component-assets/carousel/default-slide-2.webp',
                'imgAlt' => 'Vibrant abstract painting with swirling red, yellow, and pink hues on a canvas.',
            ],
            [
                'imgSrc' => 'https://penguinui.s3.amazonaws.com/component-assets/carousel/default-slide-3.webp',
                'imgAlt' => 'Vibrant abstract painting with swirling blue and purple hues on a canvas.',
            ]
        ];

        $this->carouselActive = $sliderActive;
        $this->carouselIntervalTime = !is_null($sliderIntervalTime)? $sliderIntervalTime: config('constants.carousel_interval_speeds.normal');
        $this->carouselDisableAutoplay = $sliderDisableAutoplay;

        $this->data = $this->getGallery();
    }
    public function render()
    {
        return view('livewire.partials.main-carousel');
    }

    private function getGallery()
    {
        $arr = [];
        $placements = config('constants.gallery_enum_type_1');

        try {
            $gallery = GalleryImages::where('placement', $placements[1])->orWhere('placement', $placements[2])
                ->orderBy('order_number', 'ASC')->orderBy('created_at', 'DESC')->orderBy('collection_name', 'ASC')->get();

            if(count($gallery??[]) > 0) {
                $counter = 0;
                foreach ($gallery as $item) {
                    $images = $item->image;
                    $getOrig = $item->image_orig;
                    $collection = $item->collection_name;
                    $timeAgo = $item->created_at->diffForHumans();

                    foreach ($images as $img) {
                        $counter++;
                        $imgLabel = "Photo $counter in ($collection created $timeAgo)";
                        $imgPath = "storage/$img";
                        $image = asset($imgPath);
                        try {
                            $newImg = $getOrig[$img];
                            $newImg = preg_replace('/\.\w+$/', '', $newImg);
                            $imgLabel = "$newImg in ($collection created $timeAgo)";
                        } catch (\Throwable $th) {
                            //throw $th;
                        }
                        $newArr = [
                            'imgSrc' => $image,
                            'imgAlt' => $imgLabel,
                        ];
                        array_push($arr, $newArr);
                    }
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        $this->getSettings();

        if(!$this->carouselActive) {
            return null;
        }

        return count($arr) > 0? $arr: $this->defaultGallery;
    }

    private function getSettings()
    {
        $isActive = config('constants.boolean_enum_type_1');

        try {
            $settingsDisplay = SettingsApp::find(config('constants.settings_app_keys.carousel_display'));
            $settingsAutoPlay = SettingsApp::find(config('constants.settings_app_keys.carousel_autoplay'));
            
            if(!is_null($settingsAutoPlay)) {
                $this->carouselDisableAutoplay = $settingsAutoPlay->status == $isActive[0]? false: true;
            }
    
            if(!is_null($settingsDisplay)) {
                $this->carouselActive = $settingsDisplay->status == $isActive[0]? true: false;
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
