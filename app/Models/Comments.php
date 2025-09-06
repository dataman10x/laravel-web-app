<?php

namespace App\Models;

use App\Traits\Reactable;
use App\Traits\Replyable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Comments extends Model
{
    use HasFactory, Notifiable, SoftDeletes, Replyable, Reactable;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'comments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'comment'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    // protected function casts(): array
    // {
    //     return [
    //         'is_default' => 'boolean'
    //     ];
    // }

    public function commentable()
    {
        return $this->morphTo();
    }

    public function commenter()
    {
        return $this->morphTo();
    }
}
