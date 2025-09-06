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
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;

class Page extends Model implements Searchable, Viewable
{
    use HasFactory, Notifiable, Ratable, Commentable, Reactable, Replyable, NumbersUtility, InteractsWithViews, SmartViews, ImageOptimizer;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'pages';

    protected $removeViewsOnDelete = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'author_id',
        'title',
        'excerpt',
        'body',
        'image',
        'slug',
        'meta_description',
        'meta_keywords',
        'status',
        'allow_comments',
        'order_number',
        'is_default',
        'parent_id',
        'parent_section_id',
        'child_section_id',
        'lockcode'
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
            'is_default' => 'boolean',
            'order_number' => 'integer'
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function parentSectionLabel(): BelongsTo
    {
        return $this->belongsTo(PageSections::class, 'parent_section_id');
    }

    public function childSectionLabel(): BelongsTo
    {
        return $this->belongsTo(PageSections::class, 'child_section_id');
    }

    public function user(): Attribute
    {
        $userId = $this->getAttributeValue('author_id');
        $user = User::find($userId);
        $fullname = '';
        try {
            $fullname = "$user->firstname $user->lastname";
        } catch (\Throwable $th) {
            //throw $th;
        }
        return new Attribute(fn () => $fullname);
    }

    public function parentPageSample(): Attribute
    { // throws error
        $parentId = $this->getAttributeValue('parent_id');
        $data = self::find($parentId);
        return new Attribute(fn () => $data);
    }

    public function parentPage()
    { // throws error
        $parentId = $this->getAttributeValue('parent_id');
        $data = self::find($parentId);
        return $data;
    }

    public function childrenPages()
    { // throws error
        $statusKey = config('constants.boolean_enum_type_1');
        $limit = config('constants.items_paginator_max');
        $id = $this->getAttributeValue('id');
        $pages = self::where('parent_id', $id)->where('is_default', false)->where('status', $statusKey[0])->orderBy('created_at', 'desc')->paginate($limit);
        $arr = $pages->map(function($page) {
            return [
                'id' => $page->id,
                'slug' => $page->slug,
                'title' => $page->title,
                'user' => $page->user,
                'image' => $page->image,
                'date' => $page->created_at
            ];
        });
        return $pages;
    }

    public function relatedPages()
    { // throws error
        $statusKey = config('constants.boolean_enum_type_1');
        $limit = config('constants.items_paginator_max');
        $parentId = $this->getAttributeValue('parent_id');
        $pages = self::where('parent_id', $parentId)->where('id', '<>', $this->id)->where('is_default', false)->where('status', $statusKey[0])->orderBy('created_at', 'desc')->paginate($limit);
        $arr = $pages->map(function($page) {
            return [
                'id' => $page->id,
                'slug' => $page->slug,
                'title' => $page->title,
                'user' => $page->user,
                'image' => $page->image,
                'date' => $page->created_at
            ];
        });
        return $pages;
    }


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

        static::deleting(function ($page) {
            $disk = config('constants.disks.page');
            Storage::disk('public')->delete($page->image);
            Storage::disk('public')->deleteDirectory("$disk/$page->slug");
        });
    }    
    
    public function getSearchResult(): SearchResult
    {
       $url = route('pages', $this->slug);
    
        return new \Spatie\Searchable\SearchResult(
           $this,
           $this->title,
           $url
        );
    }
}
