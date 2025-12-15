<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Table;
use App\Enums\ProductStatusEnum;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Product Name')
                    ->sortable()
                    ->searchable(),
                    
                TextColumn::make('price')
                    ->label('Price')
                    ->money('usd', true)
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => '$' . number_format($state / 100, 2)),
                    
                TextColumn::make('description')
                    ->label('Description')
                    ->limit(50), // Optional: limit description length
                    
                TextColumn::make('status')// Optional: makes it look nicer
                    ->label('Status'),
                    
                TextColumn::make('category.name') // Access relationship
                    ->label('Category')
                    ->sortable()
                    ->searchable(),
            ])
            ->defaultSort('price', 'asc')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}