<?php

namespace App\Traits;

use App\Models\Comments;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

trait ModelName
{
    public function getModelName($model = null)
    {
        $getModel = User::class;
        if(!! $model) {
            $getModel = $model;
        }
        return $getModel;
    }

    public function getModelInstance($modelClass = null)
    {
        $modelInstance = resolve($modelClass);

        $model = $modelInstance->newQuery();
        return $model;
    }

    private function userId($rater_id = null, $model = null) {
        if(! $rater_id) {
            return Auth::id();
        }

        if(!! $model) {
            $getModel = $this->getModelInstance($model);
            return $getModel->find($rater_id);
        }

        return (!! User::whereId($rater_id)->count())? $rater_id: Auth::id();
     }
}
