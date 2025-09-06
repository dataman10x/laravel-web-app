<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class NewsletterMessages extends Model
{
    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'newsletter_messages';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'subject',
        'message',
        'files',
        'files_orig',
        'user_id',
        'schedule_at',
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
            'files' => 'json',
            'files_orig' => 'json',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(NewsletterLogs::class, 'message_id', 'id');
    }

    protected static function boot()
    {
        parent::boot();
        
        static::deleting(function ($gallery) {
            $images = $gallery->files;
            if(is_array($images)) {
                foreach ($images as $key => $media) {
                    Storage::disk('public')->delete($media);
                }
            }
        });
    }
}
