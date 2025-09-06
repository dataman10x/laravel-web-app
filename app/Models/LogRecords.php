<?php

namespace App\Models;

use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LogRecords extends Model implements Viewable
{
    use InteractsWithViews;
    
    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'log_records';
    protected $removeViewsOnDelete = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'log_id',
        'label',
        'slug',
        'summary',
        'record',
        'type',
        'icon',
        'author_id',
        'record_at'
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
            'record_at' => 'datetime'
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($record) {
            if(is_null($record->record_at)) {
                $record->record_at = now();
            }
        });
        
        static::deleted(function ($record) {
            $logsDisk = config('constants.disks.logs');

            Storage::disk('public')->deleteDirectory("$logsDisk/$record->slug");
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function log(): BelongsTo
    {
        return $this->belongsTo(Logs::class, 'log_id');
    }
}
