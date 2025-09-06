<?php

namespace App\Filament\Models\Posts\Resources\PostsResource\Pages;

use App\Filament\Models\Posts\Resources\PostsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePosts extends CreateRecord
{
    protected static string $resource = PostsResource::class;
}
