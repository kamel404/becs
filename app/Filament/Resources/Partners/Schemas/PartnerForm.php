<?php

namespace App\Filament\Resources\Partners\Schemas;

use App\Models\Partner;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Details')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->required()
                                ->maxLength(255),
                            Select::make('type')
                                ->options(Partner::TYPES)
                                ->default(request()->query('type', 'client'))
                                ->required()
                                ->native(false),
                        ]),
                        TextInput::make('website')
                            ->label('Website (optional)')
                            ->placeholder('www.example.com')
                            ->maxLength(255)
                            ->helperText('If filled, the logo links to this site.'),
                        Toggle::make('is_published')
                            ->label('Visible on website')
                            ->default(true),
                    ]),

                Section::make('Logo')
                    ->description('Optional. Without a logo, the name\'s initials are shown. A transparent PNG or SVG looks best.')
                    ->schema([
                        FileUpload::make('logo')
                            ->hiddenLabel()
                            ->image()
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'])
                            ->disk('public')
                            ->directory('references')
                            ->maxSize(4096),
                    ]),
            ]);
    }
}
