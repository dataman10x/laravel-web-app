<?php

namespace App\Models;

use App\Traits\Commentable;
use App\Traits\ImageOptimizer;
use App\Traits\NumbersUtility;
use App\Traits\Ratable;
use App\Traits\Reactable;
use App\Traits\Replyable;
use App\Traits\SmartViews;
use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Posts extends Model implements Searchable, Viewable
{
    use HasFactory, Notifiable, ImageOptimizer, Commentable, Reactable, Ratable, Replyable, NumbersUtility, InteractsWithViews, SmartViews;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'posts';

    protected $removeViewsOnDelete = true;

    protected $with = ['author', 'category'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'author_id',
        'category_id',
        'title',
        'seo_title',
        'excerpt',
        'body',
        'image',
        'slug',
        'meta_description',
        'meta_keywords',
        'status',
        'allow_comments',
        'featured'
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
            'featured' => 'boolean'
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($data) {
            $newAbout = $data->removeOnlyHrefFromEditorImages($data->body);
            $newAbout = $data->formatEditorData($newAbout);
            $data->body = $newAbout;
        });
        
        static::created(function ($post) {
            $thumbDisk = config('constants.disks.thumbs');
            $media = $post->image;
            $post->createThumbnail($media, "$thumbDisk");
        });

        static::updating(function ($data) {
            $newAbout = $data->removeOnlyHrefFromEditorImages($data->body);
            $newAbout = $data->formatEditorData($newAbout);
            $data->body = $newAbout;
        });
        
        static::updated(function ($post) {
            $thumbDisk = config('constants.disks.thumbs');
            $media = $post->image;
            $post->createThumbnail($media, "$thumbDisk");
        });
        
        static::deleting(function ($post) {
            $disk = config('constants.disks.post');
            $thumbDisk = config('constants.disks.thumbs');
            Storage::disk('public')->deleteDirectory("$disk/$post->slug");
            Storage::disk('public')->deleteDirectory("$thumbDisk/$disk/$post->slug");
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
    
    public function getSearchResult(): SearchResult
    {
       $url = route('blog', $this->slug);
    
        return new \Spatie\Searchable\SearchResult(
           $this,
           $this->title,
           $url
        );
    }
}
