<?php

namespace App\Traits;

use App\Models\Comments;
use App\Models\Replies;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

trait Commentable
{
    use ModelName;

     public function comment($value, $commenter_id = null, $model = null)
    {
        $commenter_id = $this->userId($commenter_id);
        $commenting = new Comments;
        $commenting->comment = $value;
        $commenting->commenter_id = $commenter_id;
        $commenting->commenter_type = $this->getModelName($model);
        $commenting->commentable_type = $this->getMorphClass();
        $commenting->commentable_id = $this->id;

        $commenting->save();
    } 

    public function commentOnce($value, $commenter_id = null, $model = null)
    {
        $commenter_id = $this->userId($commenter_id);
        $commenting = Comments::query()
            ->where('commentable_type', '=', $this->getMorphClass())
            ->where('commentable_id', '=', $this->id)
            ->where('commenter_id', '=', $commenter_id);

        if ($commenting) {
            $commenting->delete();
        }

        $this->comment($value, $commenter_id, $model);
    }

    public function commentReplaceLast($value, $commenter_id = null, $model = null)
    {
        $commenter_id = $this->userId($commenter_id);
        $commenting = Comments::query()
            ->where('commentable_type', '=', $this->getMorphClass())
            ->where('commentable_id', '=', $this->id)
            ->where('commenter_id', '=', $commenter_id)
            ->latest()->first();

        if ($commenting) {
            $commenting->comment = $value;
            $commenting->save();
        } else {
            $this->comment($value, $commenter_id, $model);
        }
    }

    public function comments()
    {
        $limit = config('constants.comment_paginator_max');
        $comments = Comments::query()
            ->where('commentable_type', '=', $this->getMorphClass())
            ->where('commentable_id', '=', $this->id)
            ->paginate($limit);
        return $comments;
        // return $this->morphMany(Comments::class, 'commentable')->paginate($limit);
    }

    public function commenters(int $limit = 5)
    {
        // return $this->morphMany(Comments::class, 'commenter');
        $ids = Comments::query()
            ->where('commentable_type', '=', $this->getMorphClass())
            ->where('commentable_id', '=', $this->id)
            ->pluck( 'commenter_id');
        $commenters = User::query()
            ->whereIn('id', $ids)
            ->orderBy('created_at', 'DESC')
            ->paginate($limit);
        return $commenters;
    }

}
