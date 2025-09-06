<?php
namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
 
enum Platform: string implements HasLabel
{
    case Superadmin = 'superadmin';
    case Admin = 'admin';
    case User = 'user';
 
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Superadmin => 'SuperAdmin CPanel',
            self::Admin => 'Admin CPanel',
            self::User => 'User CPanel'
        };
    }
}