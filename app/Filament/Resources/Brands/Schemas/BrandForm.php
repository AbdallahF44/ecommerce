<?php

namespace App\Filament\Resources\Brands\Schemas;

use App\Models\Brand;
use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Utilities\Set;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn(string $operation, $state, Set $set) => $operation
                        === 'create' ? $set('slug', Str::slug($state)) : null),
                TextInput::make('slug')
                    ->required()
                    ->disabled()
                    ->maxLength(255)
                    ->dehydrated()
                    ->unique(Brand::class, ignoreRecord: true),
                FileUpload::make('image')
                    ->image()
                    ->directory('brands')
                    ->disk('public'),
                Toggle::make('is_active')
                    ->required()
                    ->default(true),
            ]);
    }
}
