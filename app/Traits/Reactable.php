<?php

namespace App\Traits;

use App\Models\Comments;
use App\Models\Reactions;
use App\Models\Replies;
use App\Models\User;
use Illuminate\Support\Facades\Log;

trait Reactable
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

        $reaction->save();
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
            $res = Reactions::query()
                ->where('reactable_type', '=', $this->getMorphClass())
                ->where('reactable_id', '=', $this->id)
                ->get();
        }
        return $res;
    }

    public function reactions($id = null)
    {
        // return $this->morphMany(Reactions::class, 'reactable');
        $getId = !is_null($id)? $id: $this->id;
        $limit = config('constants.comment_paginator_max');
        $reactions = Reactions::query()
            ->where('reactable_type', '=', $this->getMorphClass())
            ->where('reactable_id', $getId)
            ->paginate($limit);
        return $reactions;
    }

    public function parentCommentReactions()
    {
        // return $this->morphMany(Reactions::class, 'reactable');
        $limit = config('constants.comment_paginator_max');
        $ids = Comments::query()
            ->where('commentable_type', '=', $this->getMorphClass())
            ->where('commentable_id', '=', $this->id)->pluck('id');
        $reactions = Reactions::query()
            ->where('reactable_type', '=', Comments::class)
            ->whereIn('reactable_id', $ids)
            ->paginate($limit);
        return $reactions;
    }

    public function parentReplyReactions()
    {
        // return $this->morphMany(Reactions::class, 'reactable');
        $limit = config('constants.comment_paginator_max');
        $cids = Comments::query()
            ->where('commentable_type', '=', $this->getMorphClass())
            ->where('commentable_id', '=', $this->id)->pluck('id');
        $ids = Replies::query()
            ->where('replyable_type', '=', Comments::class)
            ->whereIn('replyable_id', $cids)->pluck('id');
        $reactions = Reactions::query()
            ->where('reactable_type', '=', Replies::class)
            ->whereIn('reactable_id', $ids)
            ->paginate($limit);
        return $reactions;
    }

    public function reacters()
    {
        $limit = config('constants.comment_paginator_max');
        // return $this->morphMany(Reactions::class, 'reacter')->paginate($limit);
        $ids = Reactions::query()
            ->where('reactable_type', '=', $this->getMorphClass())
            ->where('reactable_id', '=', $this->id)
            ->pluck( 'reacter_id');
        $reacters = User::query()
            ->whereIn('id', $ids)
            ->orderBy('created_at', 'DESC')
            ->paginate($limit);
        return $reacters;
    }

    public function reactersAll()
    {
        $limit = config('constants.comment_paginator_max');
        // return $this->morphMany(Reactions::class, 'reacter')->paginate($limit);
        $reactions = Reactions::query()
            ->where('reactable_type', '=', $this->getMorphClass())
            ->where('reactable_id', '=', $this->id)
            ->select('id', 'reaction', 'reacter_id', 'updated_at')
            ->orderBy('updated_at', 'DESC')
            ->paginate($limit);
        // $ids = array_keys($reactions->toArray());
        // Log::info($reactions);
        // $reacters = User::query()
        //     ->whereIn('id', $ids)
        //     ->orderBy('created_at', 'DESC')
        //     ->paginate($limit);
        return $reactions;
    }

    public function reacterReactions()
    {
        $reactions = Reactions::query()
            ->where('reacter_type', '=', $this->getMorphClass())
            ->where('reacter_id', '=', $this->id)->pluck('reaction');
        return $reactions;
    }
}
