<?php

namespace App\Traits;

trait SmartViews
{
    public function getViews($data, $collection = null)
    {
        return views($data)
            ->unique()
            ->collection($collection)
            ->count();
    }

    public function addViews($data, $collection = null)
    {
        if(!is_null($data)) {
            $cooldownMax = config('constants.views_cooldown_hours_max');
            $expiresAt = now()->addHours($cooldownMax);
    
            views($data)
                ->cooldown($expiresAt)
                ->collection($collection)
                ->record();
        }
    }
}
