<?php

namespace App\Traits;

use App\Models\Reactions;

trait HasReactions
{
    use ModelName;

     public function react($value, $reacter_id = null, $model = null)
    {
        $reacter_id = $this->userId($reacter_id);
        $reaction = new Reactions;
        $reaction->reaction = $value;
        $reaction->reacter_id = $reacter_id;
        $reaction->reacter_type = $this->getModelName($model);
        $reaction->reactable_type = $this->getMorphClass();
        $reaction->reactable_id = $this->id;

        $this->reactions()->save($reaction);
    }

    public function reactOnce($value, $reacter_id = null, $model = null)
    {
        $reacter_id = $this->userId($reacter_id);
        $reaction = Reactions::query()
            ->where('reactable_type', '=', $this->getMorphClass())
            ->where('reactable_id', '=', $this->id)
            ->where('reacter_id', '=', $reacter_id);

        if ($reaction) {
            $reaction->delete();
        }

        $this->react($value, $reacter_id, $model);
    }

    public function reactReplaceLast($value, $reacter_id = null, $model = null)
    {
        $reacter_id = $this->userId($reacter_id);
        $reaction = Reactions::query()
            ->where('reactable_type', '=', $this->getMorphClass())
            ->where('reactable_id', '=', $this->id)
            ->where('reacter_id', '=', $reacter_id)
            ->latest()->first();

        if ($reaction) {
            $reaction->reaction = $value;
            $reaction->save();
        } else {
            $this->react($value, $reacter_id, $model);
        }
    }

    public function reactionsByType($type = null)
    {
        $icons = config('constants.reactions_icons');
        $res = null;

        try {
            $getIcon = $icons[$type]['icon'];
            $res = Reactions::query()
                ->where('reactable_type', '=', $this->getMorphClass())
                ->where('reactable_id', '=', $this->id)
                ->where('reaction', '=', $getIcon)
                ->get();
        } catch (\Throwable $th) {
            $res = $this->reactions()->get();
        }
        return $res;
    }

    public function reactions()
    {
        return $this->morphMany(Reactions::class, 'reactable');
    }

    public function reacters()
    {
        return $this->morphMany(Reactions::class, 'reacter');
    }
}
