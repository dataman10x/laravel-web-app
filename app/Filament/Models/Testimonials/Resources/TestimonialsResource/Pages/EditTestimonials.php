<?php

namespace App\Filament\Models\Testimonials\Resources\TestimonialsResource\Pages;

use App\Filament\Models\Testimonials\Resources\TestimonialsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTestimonials extends EditRecord
{
    protected static string $resource = TestimonialsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
