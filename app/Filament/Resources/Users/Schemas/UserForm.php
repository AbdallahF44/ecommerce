<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\ViewRecord;
use GuzzleHttp\Promise\Create;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at')
                    ->default(now()),
                TextInput::make('password')
                    ->password()
                    ->dehydrated(fn($state) => filled($state))
                    ->same('password_confirmation')
                    ->required(fn(Page $livewire) => $livewire instanceof CreateRecord)
                    ->visible(fn(Page $livewire) => !($livewire instanceof ViewRecord))
                    ->validationMessages(['same' => 'Password must be same']),
                TextInput::make('password_confirmation')
                    ->label('Confirm Password')
                    ->password()
                    ->required(fn(Page $livewire) => $livewire instanceof CreateRecord)
                    ->hidden(fn(Page $livewire) => $livewire instanceof ViewRecord)
                    ->dehydrated(false), // ما بدنا نخزنها بقاعدة البيانات
            ]);
    }
}
