<?php

namespace App\Livewire\Partials;

use App\Models\Posts;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class PostRateForm extends Component
{
    public $id;
    public $post;
    public $category;
    public $rating;
    public $error;
    public $success;
    public $user;
    public $loading;
    protected $data;

    public function mount($id = null, $category = null)
    {
        $this->id = $id;
        $this->post = null;
        $this->category = $category;
        $this->user = Auth::user()??null;
        $this->error = null;
        $this->success = null;
        $this->loading = true;
        $this->rating = -1;
        $this->data = null;

        $this->recalculateRating();
        $this->getRatings();
    }
    public function render()
    {
        return view('livewire.partials.post-rate-form', ['ratings' => $this->data]);
    }

    public function addRating()
    {
        $actualRating = $this->rating + 1;
        $this->post = Posts::where('slug', $this->id)->first();

        try {
            $this->post->rateOnce($actualRating, $this->user->id);
            // Log::info($actualRating);
        } catch (\Throwable $th) {
            //throw $th;
        }
        $this->getRatings();
    }

    protected function recalculateRating()
    {
        $this->post = Posts::where('slug', $this->id)->first();
        $myRating = $this->post->myRating();
        if(!is_null($myRating)) {
            $actualRating = $myRating - 1;
            $this->rating = $actualRating;
        }
    }

    protected function getRatings()
    {
        $this->post = Posts::where('slug', $this->id)->first();

        try {
            $ratings = $this->post->ratings();
            $countRaters = count($ratings??[]);
            
            if(count($ratings??[]) > 0) {
                $raters = $this->post->raters();
                $avg = $this->post->averageRating();
                $getRaters = $this->post->numberForHumans($countRaters);
                $this->data = [
                    'raters' => $raters,
                    'ratersCount' => $getRaters,
                    'average' => $avg
                ];
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
