<?php

namespace App\Models;

use App\Filament\Services\UserService;
use App\Traits\HasComments;
use App\Traits\HasRatings;
use App\Traits\HasReactions;
use App\Traits\ImageOptimizer;
use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Support\Str;
use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class User extends Authenticatable implements HasName, MustVerifyEmail, FilamentUser, HasAvatar, Searchable, Viewable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens, SoftDeletes, HasRatings, HasComments, HasReactions, ImageOptimizer, InteractsWithViews;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'users';
    protected $removeViewsOnDelete = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'username',
        'password',
        'facebook_id',
        'google_id',
        'github_id',
        'avatar',
        'email_verified_at',
        'trial_ends_at',
        'inactivity_note'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'facebook_id',
        'google_id',
        'github_id',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'trial_ends_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public $appends = [ // add fields not on model
        'fullname'
    ];

    public function getFullnameAttribute()
    {
        return $this->firstname . ' ' . $this->lastname; 
    }

    public function getFilamentName(): string
    {
        $firstname = $this->getAttributeValue('firstname');
        $lastname = $this->getAttributeValue('lastname');
        return "$firstname $lastname";
    }

    // public function setPasswordAttribute($password)
    // {
    //     $this->attributes['password'] = bcrypt($password);
    // }

    protected static function boot()
    {
        parent::boot();
        
        // Listen for the creating event of the model
        static::creating(function ($user) {
            $getStr = $user->username;

            // Check if the username attribute is empty
            if (empty($getStr)) {
                // Use the name to generate a slugified username
                $getName = "$user->firstname $user->lastname";
                $username = Str::slug($getName, '');
                $i = 1;
                while (self::where('username', $username)->exists()) {
                    $username = Str::slug($getName, '') . $i;
                    $i++;
                }
                $getStr = $username;
            }
            elseif (str_word_count($getStr) > 1) {
                $getName = $getStr;
                $username = Str::slug($getName, '');
                $i = 1;
                while (self::where('username', $username)->exists()) {
                    $username = Str::slug($getName, '') . $i;
                    $i++;
                }
                $getStr = $username;
            }

            $user->username = preg_replace('/[^\p{L}\p{N}\s]/u', '', $getStr);
        });

        // Listen for the created event of the model
        static::created(function ($user) {
            // Remove all roles
            $user->syncRoles([]);
            $role = config('constants.default_user_role', 'registered');
            $getRoles = config('constants.roles');
            // Log::info(self::count());

            // check if user found
            if(self::count() == 1) { // assign superadmin
                $role = $getRoles['superadmin'];
            }            
            else if(self::count() == 2) { // assign admin
                $role = $getRoles['admin'];
            }
            // Assign the default role
            $user->assignRole( $role );

            // verify email: only either superadmin & first admin, value<3
            if(self::count() < 3 || app()->isLocal()) {
                $getDate = now();
                $data = [
                    'email_verified_at' => $getDate
                ];
                $user->update($data);
            }

        });

        static::updated(function ($user) {            
            // create avatar thumb
            $thumbDisk = config('constants.disks.thumbs');
            $media = $user->avatar;
            $user->createThumbnail($media, "$thumbDisk");
        });

        
        static::deleted(function ($user) {
            $defaultAvatar = config('constants.default_images_paths.avatar');
            $avatarDisk = config('constants.disks.avatar');
            $thumbDisk = config('constants.disks.thumbs');
            $userAvatar = $user->avatar;

            if($userAvatar !== $defaultAvatar) {
                Storage::disk('public')->deleteDirectory("$avatarDisk/$user->username");
                Storage::disk('public')->deleteDirectory("$thumbDisk/$user->username");
            }

            // remove all ascoiated records
            try {
                Replies::where('replyer_id', $user->id)->delete();
                Reactions::where('reacter_id', $user->id)->delete();
                Ratings::where('rater_id', $user->id)->delete();
                Comments::where('commenter_id', $user->id)->delete();
            } catch (\Throwable $th) {
                //throw $th;
            }

            // remove all sessions
            try {
                Session::getHandler()->destroy($user->session_id);
            } catch (\Throwable $th) {
                //throw $th;
            }
        });
    }

    public function canAccessPanel(Panel $panel): bool
    {
        $panelName = $panel->getId();
        $getRoles = config('constants.roles');
        $emailVerifyEnabled = config('constants.enable_email_verification');
        $acceptedRoles = [
            $getRoles['superadmin'],
            $getRoles['admin'],
            $getRoles['manager'],
            $getRoles['editor'],
            $getRoles['registered']
        ];
        // return str_ends_with($this->email, '@yahoo.com') && $this->hasVerifiedEmail();
        $getHasVeirified = $emailVerifyEnabled? $this->hasVerifiedEmail(): true;

        return $this->hasAnyRole($acceptedRoles) && $getHasVeirified;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        $userAvatar = $this->avatar?? config('constants.default_images_paths.avatar');
        return asset('storage/' . $userAvatar);
    }

    public function setting(): HasOne
    {
        return $this->hasOne(SettingsUser::class, 'id');
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profiles::class, 'id');
    }

    public function guest(): HasOne
    {
        return $this->hasOne(Guests::class, 'id');
    }

    public function testimonial(): HasOne
    {
        return $this->hasOne(Testimonials::class, 'id');
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class, 'author_id', 'id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Posts::class, 'author_id', 'id');
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(GalleryImages::class, 'author_id', 'id');
    }

    public function contentSmall(): HasMany
    {
        return $this->hasMany(ContentSmall::class, 'author_id', 'id');
    }

    public function contentLarge(): HasMany
    {
        return $this->hasMany(ContentLarge::class, 'author_id', 'id');
    }

    public function sentMails(): HasMany
    {
        return $this->hasMany(ContactForm::class, 'user_id', 'id');
    }
    
    public function getSearchResult(): SearchResult
    {
       $url = route('profile', $this->username);
    
        return new \Spatie\Searchable\SearchResult(
           $this,
           $this->fullname,
           $url
        );
    }
}
