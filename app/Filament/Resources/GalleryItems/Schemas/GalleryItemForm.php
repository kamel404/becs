<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Image')
                    ->schema([
                        FileUpload::make('image')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('gallery')
                            ->maxSize(10240)
                            ->helperText('Max 10 MB. Any shape works: the gallery keeps each photo\'s proportions.')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Details')
                    ->description('Optional. Shown when a visitor opens the photo.')
                    ->schema([
                        TextInput::make('title')
                            ->maxLength(255),
                        Textarea::make('caption')
                            ->rows(2)
                            ->maxLength(500),
                        Toggle::make('is_published')
                            ->label('Visible on website')
                            ->default(true),
                    ]),
            ]);
    }
}
