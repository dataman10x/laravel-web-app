<?php

namespace App\Traits;

use Illuminate\Support\Number;

trait NumbersUtility
{
    public function numberForHumans(int $number)
    {
        $getRaters = Number::forHumans($number);
        $stripNumber = str_replace(' thousand', 'K', $getRaters);
        $stripNumber = str_replace(' million', 'M', $stripNumber);
        $stripNumber = str_replace(' billion', 'B', $stripNumber);
        $stripNumber = str_replace(' trillion', 'T', $stripNumber);

        return $stripNumber;
    }
}
