<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Support\Markdown;
use League\CommonMark\Input\MarkdownInput;
use PHPUnit\Framework\SeparateProcessTestRunner;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Basic Info')
                ->schema([
                    ImageEntry::make('images')
                        ->disk('public'),
                    Grid::make(2)->schema([
                        TextEntry::make('name'),
                        TextEntry::make('slug'),
                        TextEntry::make('description'),
                        TextEntry::make('category.name')->label('Category'),
                        TextEntry::make('brand.name')->label('Brand'),
                        TextEntry::make('price')->money(),
                    ]),
                ])->columnSpan(2),

            Section::make('Status')
                ->schema([
                    Grid::make(2)->schema([
                        IconEntry::make('is_active')->boolean(),
                        IconEntry::make('is_featured')->boolean(),
                        IconEntry::make('in_stock')->boolean(),
                        IconEntry::make('on_sale')->boolean(),
                    ]),
                    Section::make('Timestamps')
                        ->schema([
                            Grid::make(2)->schema([
                                TextEntry::make('created_at')->dateTime(),
                                TextEntry::make('updated_at')->dateTime(),
                            ]),
                        ]),
                ]),


        ])->columns(3);
    }
}
