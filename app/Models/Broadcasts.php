<?php

namespace App\Models;

use App\Traits\NumbersUtility;
use App\Traits\SmartViews;
use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

class Broadcasts extends Model implements Viewable
{
    use HasFactory, Notifiable, NumbersUtility, InteractsWithViews, SmartViews;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'broadcasts';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'type',
        'icon',
        'title',
        'broadcast',
        'whitelist',
        'blacklist',
        'user_id',
        'start_at',
        'end_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    // protected $hidden = [
    //     'id',
    // ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'whitelist' => 'json',
            'blacklist' => 'json'
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function whitelisted($userId = null)
    {
        $getUserId = !is_null($userId)?$userId: Auth::id();
        $result = false;
        $list = $this->getAttributeValue('whitelist');
        if(is_null($list) || in_array($getUserId, $list)) {
            $result = true;
        }
        return $result;
    }

    public function notBlacklisted($userId = null)
    {
        $getUserId = !is_null($userId)?$userId: Auth::id();
        $result = true;
        $list = $this->getAttributeValue('blacklist');
        if(!is_null($list) && in_array($getUserId, $list)) {
            $result = false;
        }
        return $result;
    }

    public function active()
    {
        $now = now();
        $startAt = $this->getAttributeValue('start_at');
        $endAt = $this->getAttributeValue('end_at');
        $isActive = true;

        if(!is_null($startAt)) {
            if($startAt < $now) {
                $isActive = false;
            }
        }

        if(!is_null($endAt)) {
            if($endAt < $now) {
                $isActive = false;
            }
        }

        return $isActive;
    }
}
