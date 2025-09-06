<?php

namespace App\Models;

use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Logs extends Model implements Viewable
{
    use InteractsWithViews;
    
    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'logs';
    protected $removeViewsOnDelete = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'label',
        'summary',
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
            'order_number' => 'integer'
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::deleting(function ($data) {
            // cleanup all relations
            $logsDisk = config('constants.disks.logs');

            $logs = $data->logs;
            if(count($logs??[]) > 0) {
                foreach ($logs as $key => $log) {
                    Storage::disk('public')->deleteDirectory("$logsDisk/$log->slug");
                }
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(LogRecords::class, 'log_id', 'id');
    }
}
