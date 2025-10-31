<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\Select;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Support\Facades\App;

class Login extends BaseLogin
{
    protected function getFormSchema(): array
    {
        return [
            Select::make('language')
                ->label('Idioma / Language')
                ->options([
                    'pt' => 'Português',
                    'en' => 'English',
                    'es' => 'Español',
                ])
                ->default(app()->getLocale())
                ->reactive()
                ->afterStateUpdated(function ($state) {
                    session(['locale' => $state]);
                    App::setLocale($state);
                }),

            ...parent::getFormSchema(),
        ];
    }
}
