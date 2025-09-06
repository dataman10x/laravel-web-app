<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Reactions extends Model
{
    use HasFactory, Notifiable;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'reactions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'reaction'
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

    public function reactable()
    {
        return $this->morphTo();
    }

    public function reacter()
    {
        return $this->morphTo();
    }

    public function reactionUser()
    {
        $userId = $this->reacter_id;
        return User::find($userId);
    }
}
