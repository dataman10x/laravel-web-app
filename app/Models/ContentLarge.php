<?php

namespace App\Models;

use App\Traits\ImageOptimizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class ContentLarge extends Model
{
    use HasFactory, Notifiable, ImageOptimizer;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'content_large';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'body',
        'status',
        'author_id'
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
    // protected function casts(): array
    // {
    //     return [
    //         'is_default' => 'boolean'
    //     ];
    // }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($data) {
            $newAbout = $data->removeOnlyHrefFromEditorImages($data->body);
            $newAbout = $data->formatEditorData($newAbout);
            $data->body = $newAbout;
        });

        static::updating(function ($data) {
            $newAbout = $data->removeOnlyHrefFromEditorImages($data->body);
            $newAbout = $data->formatEditorData($newAbout);
            $data->body = $newAbout;
        });
        
        static::deleting(function ($content) {
            $disk = config('constants.disks.content');
            Storage::disk('public')->deleteDirectory("$disk/$content->id");
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
