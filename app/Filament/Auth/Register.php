<?php

namespace App\Filament\Auth;

use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Auth\Register as BaseRegister;
use Illuminate\Contracts\Support\Htmlable;

class Register extends BaseRegister
{
    // protected static string $view = 'components.register';

    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        $this->getFirstNameFormComponent(),
                        $this->getLastNameFormComponent(),
                        $this->getUsernameFormComponent(),
                        $this->getEmailFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                        // $this->getRoleFormComponent(),
                    ])
                    ->statePath('data'),
            ),
        ];
    }

    protected function getFirstNameFormComponent(): Component
    {
        return TextInput::make('firstname')
            ->label('First Name')
            ->required()
            ->maxLength(255)
            ->autofocus();
    }
    
    protected function getLastNameFormComponent(): Component
    {
        return TextInput::make('lastname')
            ->label('Last Name')
            ->required()
            ->maxLength(255)
            ->autofocus();
    }

    protected function getUsernameFormComponent(): Component
    {
        return TextInput::make('username')
            ->label('User Name')
            ->required()
            ->maxLength(255)
            ->autofocus();
    }
    
    public function getHeading(): string
    {
        return __("Register: " . env('APP_NAME'));
    }

    public function getTitle(): string | Htmlable
    {
        return __("Register: " . env('APP_NAME'));
    }
}