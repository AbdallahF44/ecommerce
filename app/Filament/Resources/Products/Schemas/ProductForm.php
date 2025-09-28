<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use SebastianBergmann\CodeUnit\FileUnit;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Group::make()->schema([
                Section::make('Product Information')->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn(string $operation, $state, Set $set) => $operation
                            === 'create' ? $set('slug', Str::slug($state)) : null),
                    TextInput::make('slug')
                        ->required()
                        ->maxLength(255)
                        ->disabled()
                        ->dehydrated()
                        ->unique(Product::class, ignoreRecord: true),
                    MarkdownEditor::make('description')
                        ->columnSpanFull()
                        ->fileAttachmentsDirectory(directory: 'products'),
                ])->columns(2),

                Section::make('Images')->schema([
                    FileUpload::make('images')
                        ->multiple()
                        ->directory('products')
                        ->maxFiles(5)
                        ->reorderable()
                        ->disk('public'),
                ]),

            ])->columnSpan(2),
            Group::make()->schema([
                Section::make(heading: 'Price')->schema([
                    TextInput::make('price')
                        ->required()
                        ->numeric()
                        ->prefix('$'),
                ]),
                Section::make(heading: 'Associations')->schema([
                    Select::make('category_id')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->relationship('category', 'name'),
                    Select::make('brand_id')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->relationship('brand', 'name'),
                ]),
                Section::make(heading: 'Status')->schema([
                    Toggle::make('in_stock')
                        ->required()
                        ->default(true),
                    Toggle::make('is_active')
                        ->required()
                        ->default(true),
                    Toggle::make('is_featured')
                        ->required(),
                    Toggle::make('on_sale')
                        ->required(),
                ]),
            ])->columnSpan(1)
        ])->columns(3);
    }
}
