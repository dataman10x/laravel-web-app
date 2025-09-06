<?php

namespace App\Traits;

use App\Models\Ratings;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

trait Rater
{
    use ModelName;

    public function roundFloat($num, $rounded = 1)
    {
        $getRounded = is_int($rounded)? $rounded: 1;
        return number_format((float)$num, $getRounded, '.', '');
    }    

    public function raterAverageRating($rater_id = null)
    {
        $rater_id = $this->userId($rater_id);
        $avg = $this->ratings()->where('rater_id', $rater_id)->avg('rating');
        return $this->roundFloat($avg);
    }
}
