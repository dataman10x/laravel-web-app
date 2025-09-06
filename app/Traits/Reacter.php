<?php

namespace App\Traits;

use App\Models\Reactions;

trait Reacter
{
    use ModelName;

    public function reacters()
    {
        return $this->morphMany(Reactions::class, 'reacter');
    }
}
