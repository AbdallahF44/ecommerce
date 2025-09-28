<?php

namespace App\Filament\Resources\Orders\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use App\Filament\Resources\Orders\OrderResource;
use Illuminate\Contracts\Database\Eloquent\Builder;
use App\Filament\Resources\Orders\Widgets\OrderStats;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
    protected function getHeaderWidgets(): array
    {
        return [
            OrderStats::class
        ];
    }
    public function getTabs(): array
    {
        return [
            'All' => Tab::make('All'),
            'new' => Tab::make('New')->query(fn(Builder $query) => $query->where('status', 'new')),
            'processing' => Tab::make('Processing')->query(fn(Builder $query) => $query->where('status', 'processing')),
            'shipped' => Tab::make('Shipped')->query(fn(Builder $query) => $query->where('status', 'shipped')),
            'delivered' => Tab::make('Delivered')->query(fn(Builder $query) => $query->where('status', 'delivered')),
            'cancelled' => Tab::make('Cancelled')->query(fn(Builder $query) => $query->where('status', 'cancelled')),
        ];
    }
}
