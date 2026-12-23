<?php

namespace App\Filament\Resources\Qualifications\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class QualificationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->weight('bold')
                    ->searchable()
                    ->description(fn ($record) => $record->issuer),
                TextColumn::make('description')
                    ->label('Details')
                    ->limit(60)
                    ->placeholder('—'),
                IconColumn::make('document')
                    ->label('Scan')
                    ->boolean(fn ($state) => filled($state))
                    ->state(fn ($record) => filled($record->document)),
                ToggleColumn::make('is_published')
                    ->label('Visible'),
            ])
            ->reorderable('order')
            ->defaultSort('order')
            ->paginated(false)
            ->emptyStateHeading('No qualifications yet')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
