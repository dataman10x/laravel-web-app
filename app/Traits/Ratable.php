<?php

namespace App\Traits;

use App\Models\Posts;
use App\Models\Ratings;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

trait Ratable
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

        $rating->save();
    }    

    public function rateOnce($value, $rater_id = null, $model = null)
    {
        $rater_id = $this->userId($rater_id);
        $rating = Ratings::query()
            ->where('ratable_type', '=', $this->getMorphClass())
            ->where('ratable_id', '=', $this->id)
            ->where('rater_id', '=', $rater_id)
            ->first()
        ;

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
            $res = $rating->rating;
        }
        
        return $res;
    }

    public function ratings()
    {
        $limit = config('constants.comment_paginator_max');
        $ratings = Ratings::query()
            ->where('ratable_type', '=', $this->getMorphClass())
            ->where('ratable_id', '=', $this->id)
            ->paginate($limit);
        return $ratings;
        // return $this->morphMany(Ratings::class, 'ratable')->orderBy('created_at', 'DESC')->paginate(config('constants.comment_paginator_max'));
    }
    
    public function raters(int $limit = 5)
    {
        // return $this->morphMany(Ratings::class, 'rater');
        return Ratings::where('ratable_id', '=', $this->id)
        ->orderBy('created_at', 'DESC')
        ->limit($limit)
        ->get();
    }
    
    public function ratersAll()
    {
        // return $this->morphMany(Ratings::class, 'rater');
        $limit = config('constants.comment_paginator_max');
        $ids = Ratings::query()
            ->where('ratable_type', '=', $this->getMorphClass())
            ->where('ratable_id', '=', $this->id)->pluck('rater_id');
        $raters = User::query()
            ->whereIn('id', $ids)
            ->orderBy('created_at', 'DESC')
            ->paginate($limit);
        return $raters;
    }

    public function ratersRated()
    {
        return $this->morphMany(Ratings::class, 'ratable')->groupBy('rater_id')->pluck('rater_id')->count();
    }

    public function roundFloat($num, $rounded = 1)
    {
        $getRounded = is_int($rounded)? $rounded: 1;
        return number_format((float)$num, $getRounded, '.', '');
    }
    

    public function averageRating($rounded = 1)
    {
        $avg = $this->morphMany(Ratings::class, 'ratable')->avg('rating');
        return $this->roundFloat($avg, $rounded);
    }

    public function sumRating()
    {
        return $this->morphMany(Ratings::class, 'ratable')->sum('rating');
    }

    public function timesRated()
    {
        return $this->morphMany(Ratings::class, 'ratable')->count();
    }

    public function ratingPercent($max = 5, bool $rounded = false)
    {
        $quantity = $this->morphMany(Ratings::class, 'ratable')->count();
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
}
