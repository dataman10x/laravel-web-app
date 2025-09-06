<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class TimelineAudios extends Model
{
    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'timeline_audios';
    protected $removeViewsOnDelete = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'record_id',
        'label',
        'audio',
        'audio_orig',
        'author_id',
        'order_number'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    // protected $hidden = [
    //     'label',
    // ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'audio' => 'json',
            'audio_orig' => 'json',
            'order_number' => 'integer'
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::deleting(function ($gallery) {
            $media = $gallery->audio;
            if(is_array($media)) {
                foreach ($media as $key => $media) {
                    Storage::disk('public')->delete($media);
                }
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function record(): BelongsTo
    {
        return $this->belongsTo(TimelineRecords::class, 'record_id');
    }
}
