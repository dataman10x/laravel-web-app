<?php

namespace App\Traits;

use App\Models\Ratings;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

trait HasRatings
{
    use ModelName;

     public function rate($value, $rater_id = null, $model = null)
    {
        $rater_id = $this->userId($rater_id);
        $rating = new Ratings;
        $rating->rating = $value;
        $rating->rater_id = $rater_id;
        $rating->rater_type = $this->getModelName($model);
        $rating->ratable_type = $this->getMorphClass();
        $rating->ratable_id = $this->id;

        $this->ratings()->save($rating);
    }    

    public function rateOnce($value, $rater_id = null, $model = null)
    {
        $rater_id = $this->userId($rater_id);
        $rating = Ratings::query()
            ->where('ratable_type', '=', $this->getMorphClass())
            ->where('ratable_id', '=', $this->id)
            ->where('rater_id', '=', $rater_id)
            ->first();

        if ($rating) {
            $rating->rating = $value;
            $rating->save();
        } else {
            $this->rate($value, $rater_id, $model);
        }
    }  

    public function myRating($rater_id = null)
    {
        $res = null;

        $rater_id = $this->userId($rater_id);
        $rating = Ratings::query()
            ->where('ratable_type', '=', $this->getMorphClass())
            ->where('ratable_id', '=', $this->id)
            ->where('rater_id', '=', $rater_id)
            ->first();

        if ($rating) {
            $res = $rating;
        }
        
        return $res;
    }

    public function ratings()
    {
        return $this->morphMany(Ratings::class, 'ratable');
    }

    public function raters(int $limit)
    {
        // return $this->morphMany(Ratings::class, 'rater');
        return Ratings::where('ratable_id', '=', $this->id)
        ->orderBy('created_at', 'DESC')
        ->limit($limit)
        ->get();
    }

    public function roundFloat($num, $rounded = 1)
    {
        $getRounded = is_int($rounded)? $rounded: 1;
        return number_format((float)$num, $getRounded, '.', '');
    }
    

    public function averageRating()
    {
        $avg = $this->ratings()->avg('rating');
        return $this->roundFloat($avg);
    }

    public function sumRating()
    {
        return $this->ratings()->sum('rating');
    }

    public function timesRated()
    {
        return $this->ratings()->count();
    }
    

    public function ratersRated()
    {
        return $this->ratings()->groupBy('rater_id')->pluck('rater_id')->count();
    }

    public function raterAverageRating($rater_id = null)
    {
        $rater_id = $this->userId($rater_id);
        $avg = $this->ratings()->where('rater_id', $rater_id)->avg('rating');
        return $this->roundFloat($avg);
    }

    public function raterSumRating($rater_id = null)
    {
        $rater_id = $this->userId($rater_id);
        return $this->ratings()->where('rater_id', $rater_id)->sum('rating');
    }

    public function ratingPercent($max = 5, bool $rounded = false)
    {
        $quantity = $this->ratings()->count();
        $total = $this->sumRating();
        // return "$total || $quantity";

        $is_rounded = is_bool($rounded)? $rounded: false;
        if($is_rounded) {
            return ($quantity * $max) > 0 ? ceil(($total / ($quantity * $max)) * 100) : 0;
        } else { 
            return ($quantity * $max) > 0 ? $total / (($quantity * $max) / 100) : 0;
        }
    }

    // Getters

    public function getAverageRatingAttribute()
    {
        return $this->averageRating();
    }

    public function getSumRatingAttribute()
    {
        return $this->sumRating();
    }

    public function getRaterAverageRatingAttribute()
    {
        return $this->raterAverageRating();
    }

    public function getRaterSumRatingAttribute()
    {
        return $this->raterSumRating();
    }
}
