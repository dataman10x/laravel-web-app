<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categories extends Model
{
    use HasFactory, Notifiable;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parent_id',
        'order',
        'name',
        'slug'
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

    public function posts(): HasMany
    {
        return $this->hasMany(Posts::class, 'category_id', 'id');
    }

    // public function parent(): HasMany
    // {
    //     return $this->hasMany(Categories::class, 'category_id', 'id');
    // }

    public function parentCategory()
    { // throws error
        $parentId = $this->getAttributeValue('parent_id');
        $data = self::find($parentId);
        return $data;
    }

    public function childrenCategories()
    { // throws error
        $statusKey = config('constants.boolean_enum_type_1');
        $limit = config('constants.items_paginator_max');
        $id = $this->getAttributeValue('id');
        $cats = self::where('parent_id', $id)->where('is_default', false)->where('status', $statusKey[0])->orderBy('created_at', 'desc')->paginate($limit);
        $arr = $cats->map(function($cat) {
            return [
                'id' => $cat->id,
                'order' => $cat->order,
                'name' => $cat->name,
                'slug' => $cat->slug,
                'date' => $cat->created_at
            ];
        });
        return $cats;
    }


}
