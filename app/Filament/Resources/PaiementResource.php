<?php

namespace App\Filament\Resources;

use App\Models\Paiement;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

use App\Filament\Resources\PaiementResource\Pages;

class PaiementResource extends Resource
{
    protected static ?string $model = Paiement::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Paiements';
    protected static ?string $pluralModelLabel = 'Paiements';
    protected static ?string $modelLabel = 'Paiement';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('eleve_id')
                ->relationship('eleve', 'nom')
                ->searchable()
                ->preload()
                ->required(),

            TextInput::make('montant')
                ->numeric()
                ->required(),

            DatePicker::make('date_paiement')
                ->required(),

            TextInput::make('mode_paiement')
                ->required(),

            TextInput::make('reference'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date_paiement', 'desc')
            ->columns([
                TextColumn::make('eleve.nom')
                    ->label('Élève')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('montant')
                    ->money('XAF')
                    ->sortable(),

                TextColumn::make('date_paiement')
                    ->date()
                    ->sortable(),

                TextColumn::make('mode_paiement'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaiements::route('/'),
            'create' => Pages\CreatePaiement::route('/create'),
            'edit' => Pages\EditPaiement::route('/{record}/edit'),
        ];
    }
}
