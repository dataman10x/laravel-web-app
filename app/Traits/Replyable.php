<?php

namespace App\Traits;

use App\Models\Comments;
use App\Models\Replies;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

trait Replyable
{
    use ModelName;

     public function reply($value, $replyer_id = null, $model = null)
    {
        $replyer_id = $this->userId($replyer_id);
        $replying = new Replies;
        $replying->reply = $value;
        $replying->replyer_id = $replyer_id;
        $replying->replyer_type = $this->getModelName($model);
        $replying->replyable_type = $this->getMorphClass();
        $replying->replyable_id = $this->id;

        $replying->save();
    } 

    public function replyOnce($value, $replyer_id = null, $model = null)
    {
        $replyer_id = $this->userId($replyer_id);
        $replying = Replies::query()
            ->where('replyable_type', '=', $this->getMorphClass())
            ->where('replyable_id', '=', $this->id)
            ->where('replyer_id', '=', $replyer_id);

        if ($replying) {
            $replying->delete();
        }

        $this->reply($value, $replyer_id, $model);
    }

    public function replyReplaceLast($value, $replyer_id = null, $model = null)
    {
        $replyer_id = $this->userId($replyer_id);
        $replying = Replies::query()
            ->where('replyable_type', '=', $this->getMorphClass())
            ->where('replyable_id', '=', $this->id)
            ->where('replyer_id', '=', $replyer_id)
            ->latest()->first();

        if ($replying) {
            $replying->reply = $value;
            $replying->save();
        } else {
            $this->reply($value, $replyer_id, $model);
        }
    }

    public function replies()
    {
        // return $this->morphMany(Replies::class, 'replyable')->get();
        $replies = Replies::query()
            ->where('replyable_type', '=', $this->getMorphClass())
            ->where('replyable_id', '=', $this->id)->get();
        return $replies;
    }

    public function parentReplies()
    {
        // return $this->morphMany(Reactions::class, 'reactable');
        $limit = config('constants.comment_paginator_max');
        $ids = Comments::query()
            ->where('commentable_type', '=', $this->getMorphClass())
            ->where('commentable_id', '=', $this->id)->pluck('id');
        $reactions = Replies::query()
            ->where('replyable_type', '=', Comments::class)
            ->whereIn('replyable_id', $ids)
            ->paginate($limit);
        return $reactions;
    }

    public function replyers(int $limit = 5)
    {
        $limit = config('constants.comment_paginator_max');
        // return $this->morphMany(Replies::class, 'replyer');
        return Replies::where('replyable_id', '=', $this->id)
            ->limit($limit)
            ->paginate($limit);
    }

}
