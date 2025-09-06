<?php

namespace App\Traits;

use App\Models\Comments;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

trait HasComments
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

        $this->comments()->save($commenting);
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
        return $this->morphMany(Comments::class, 'commentable');
    }

    public function commenters()
    {
        return $this->morphMany(Comments::class, 'commenter');
    }

}
