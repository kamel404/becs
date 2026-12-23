<?php

namespace App\Filament\Resources\Partners\Pages;

use App\Filament\Resources\Partners\PartnerResource;
use App\Models\Partner;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListPartners extends ListRecords
{
    protected static string $resource = PartnerResource::class;

    public function getTabs(): array
    {
        return collect(Partner::TYPES)
            ->mapWithKeys(fn (string $label, string $type) => [
                $type => Tab::make(str($label)->plural())
                    ->badge(Partner::where('type', $type)->count())
                    ->modifyQueryUsing(fn (Builder $query) => $query->where('type', $type)),
            ])
            ->all();
    }

    protected function getHeaderActions(): array
    {
        return [
            // Lists like "References / Clients" often run to 100+ names: paste them in one go.
            Action::make('addNames')
                ->label('Add names')
                ->icon(Heroicon::OutlinedQueueList)
                ->modalHeading('Add several at once')
                ->modalDescription('Paste one name per line. Logos can be added afterwards by editing each entry.')
                ->modalSubmitActionLabel('Add')
                ->schema([
                    Select::make('type')
                        ->options(Partner::TYPES)
                        ->default(fn () => $this->activeTab ?: 'client')
                        ->required()
                        ->native(false),
                    Textarea::make('names')
                        ->label('Names')
                        ->rows(10)
                        ->placeholder("Company One SAL\nCompany Two SARL\n…")
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $names = collect(preg_split('/\R/', $data['names']))
                        ->map(fn ($n) => trim($n, " \t-•*"))
                        ->filter()
                        ->unique(fn ($n) => mb_strtolower($n));

                    $existing = Partner::where('type', $data['type'])->pluck('name')->map(fn ($n) => mb_strtolower($n));
                    $new = $names->reject(fn ($n) => $existing->contains(mb_strtolower($n)));

                    $new->each(fn ($name) => Partner::create(['type' => $data['type'], 'name' => $name]));

                    $skipped = $names->count() - $new->count();
                    Notification::make()
                        ->title($new->count() . ' added' . ($skipped ? ", {$skipped} already in the list" : ''))
                        ->success()
                        ->send();
                }),

            CreateAction::make()
                ->label('Add one')
                ->color('gray')
                ->url(fn () => PartnerResource::getUrl('create', ['type' => $this->activeTab ?: 'client'])),
        ];
    }
}
