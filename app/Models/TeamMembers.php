<?php

namespace App\Models;

use App\Traits\ImageOptimizer;
use App\Traits\SmartViews;
use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Support\Str;
use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class TeamMembers extends Model
{
    use HasFactory, Notifiable, ImageOptimizer;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'team_members';
    protected $removeViewsOnDelete = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'user_id',
        'fullname',
        'position',
        'avatar'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    // protected $hidden = [
    //     'password',
    // ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    // protected function casts(): array
    // {
    //     return [
    //         'photos' => 'json'
    //     ];
    // }

    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($team) {
            $thumbDisk = config('constants.disks.thumbs');
            $image = $team->avatar;
            if(!is_null($image)) {
                $team->createThumbnail($image, "$thumbDisk");
            }
        });
        
        static::updated(function ($profile) {
            $thumbDisk = config('constants.disks.thumbs');
            $image = $profile->avatar;
            if(!is_null($image)) {
                $profile->createThumbnail($image, "$thumbDisk");
            }
        });

        static::deleting(function ($profile) {
            $diskTeam = config('constants.disks.profile');
            $thumbDisk = config('constants.disks.thumbs');
            $fullname = str_replace(' ', '-', $profile->fullname);
            $fullname = str_replace('.', '', $fullname);
            Storage::disk('public')->deleteDirectory("$diskTeam/$fullname");
            Storage::disk('public')->deleteDirectory("$thumbDisk/$diskTeam/$fullname");
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
