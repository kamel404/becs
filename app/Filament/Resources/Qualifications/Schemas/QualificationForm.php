<?php

namespace App\Filament\Resources\Qualifications\Schemas;

use App\Models\Qualification;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class QualificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Qualification')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('title')
                                ->required()
                                ->maxLength(255)
                                ->placeholder('e.g. Contractor Classification'),
                            TextInput::make('issuer')
                                ->label('Issued by')
                                ->maxLength(255)
                                ->placeholder('e.g. Ministry of Public Works'),
                        ]),
                        Textarea::make('description')
                            ->label('Details')
                            ->rows(3)
                            ->helperText('Category, class, registration number, date… Each line is shown on its own line.'),
                        Grid::make(2)->schema([
                            Select::make('icon')
                                ->options(Qualification::ICONS)
                                ->default('fas fa-certificate')
                                ->native(false),
                            Toggle::make('is_published')
                                ->label('Visible on website')
                                ->default(true)
                                ->inline(false),
                        ]),
                    ]),

                Section::make('Certificate scan')
                    ->description('Optional. Visitors can open it from the card.')
                    ->schema([
                        FileUpload::make('document')
                            ->hiddenLabel()
                            ->image()
                            ->disk('public')
                            ->directory('qualifications')
                            ->maxSize(10240),
                    ]),
            ]);
    }
}
