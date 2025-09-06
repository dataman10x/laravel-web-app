<?php

namespace App\Filament\Models\Testimonials\Resources\TestimonialsResource\Pages;

use App\Filament\Models\Testimonials\Resources\TestimonialsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTestimonials extends CreateRecord
{
    protected static string $resource = TestimonialsResource::class;
}
