<?php

namespace App\Filament\Resources\PromotionResource\RelationManagers;

use App\Models\Motorcycle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class MotorcyclesRelationManager extends RelationManager
{
    protected static string $relationship = 'motorcycles';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $title = 'Products';

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // Card view (resources/views/filament/promotions/product-card.blade.php).
            ->contentGrid([
                'sm' => 2,
                'md' => 3,
                'xl' => 4,
                '2xl' => 5,
            ])
            ->columns([
                View::make('filament.promotions.product-card')
                    // Not drawn by the card view; they power search and "Sort by".
                    ->schema([
                        TextColumn::make('name')->searchable()->sortable(),
                        TextColumn::make('brand')->searchable()->sortable(),
                        TextColumn::make('original_price')->label('Original price')->sortable(),
                    ]),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label('Add product')
                    ->preloadRecordSelect()
                    // A motorcycle can belong to one promotion only.
                    ->recordSelectOptionsQuery(fn (Builder $query) => $query->whereDoesntHave('promotions'))
                    ->form(fn (AttachAction $action): array => [
                        $action->getRecordSelect()
                            ->label('Motorcycle')
                            ->helperText('Only motorcycles that are not in another promotion are listed. Remove a motorcycle from its current promotion to move it here.'),
                        TextInput::make('sale_price')
                            ->label('Sale price')
                            ->numeric()
                            ->prefix('MVR')
                            ->step(0.01)
                            ->required(),
                        Textarea::make('offer_note')
                            ->label('Offer note')
                            ->rows(2)
                            ->maxLength(100)
                            ->helperText('Shown on this motorcycle\'s detail page. Max 100 characters.'),
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('editSalePrice')
                    ->label('Edit product')
                    ->icon('heroicon-o-pencil')
                    ->form([
                        TextInput::make('sale_price')
                            ->label('Sale price')
                            ->numeric()
                            ->prefix('MVR')
                            ->step(0.01)
                            ->required(),
                        Textarea::make('offer_note')
                            ->label('Offer note')
                            ->rows(2)
                            ->maxLength(100)
                            ->helperText('Shown on this motorcycle\'s detail page. Max 100 characters.'),
                    ])
                    ->mountUsing(function (Tables\Actions\Action $action, ?\Filament\Forms\ComponentContainer $form = null): void {
                        /** @var Motorcycle|null $record */
                        $record = $action->getRecord();

                        $form?->fill([
                            'sale_price' => $record?->pivot?->sale_price,
                            'offer_note' => $record?->pivot?->offer_note,
                        ]);
                    })
                    ->action(function (Motorcycle $record, array $data, RelationManager $livewire): void {
                        $livewire->getOwnerRecord()->motorcycles()->updateExistingPivot($record->id, [
                            'sale_price' => $data['sale_price'],
                            'offer_note' => filled($data['offer_note'] ?? null)
                                ? mb_substr((string) $data['offer_note'], 0, 100)
                                : null,
                        ]);
                    }),
                Tables\Actions\DetachAction::make()
                    ->label('Remove'),
            ])
            ->bulkActions([
                Tables\Actions\DetachBulkAction::make(),
            ]);
    }
}
