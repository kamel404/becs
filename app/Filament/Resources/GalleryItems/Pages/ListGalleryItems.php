<?php

namespace App\Filament\Resources\GalleryItems\Pages;

use App\Filament\Resources\GalleryItems\GalleryItemResource;
use App\Models\GalleryItem;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListGalleryItems extends ListRecords
{
    protected static string $resource = GalleryItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('upload')
                ->label('Upload images')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->modalHeading('Upload gallery images')
                ->modalDescription('New images are added at the end of the gallery. Drag rows in the list to reorder.')
                ->modalSubmitActionLabel('Add to gallery')
                ->schema([
                    FileUpload::make('images')
                        ->label('Images')
                        ->helperText('You can select several images at once. Max 10 MB each.')
                        ->image()
                        ->multiple()
                        ->reorderable()
                        ->disk('public')
                        ->directory('gallery')
                        ->maxSize(10240)
                        ->required(),
                ])
                ->action(function (array $data): void {
                    foreach ($data['images'] as $path) {
                        GalleryItem::create(['image' => $path]);
                    }

                    Notification::make()
                        ->title(count($data['images']) . ' image(s) added to the gallery')
                        ->success()
                        ->send();
                }),

            CreateAction::make()
                ->label('Add single image')
                ->color('gray'),
        ];
    }
}
