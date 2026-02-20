<?php

namespace App\Filament\Resources;

use App\Models\Transport;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

use App\Filament\Resources\TransportResource\Pages;

class TransportResource extends Resource
{
    protected static ?string $model = Transport::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'Transports';
    protected static ?string $pluralModelLabel = 'Transports';
    protected static ?string $modelLabel = 'Transport';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('eleve_id')
                ->relationship('eleve', 'nom')
                ->searchable()
                ->preload()
                ->required(),

            Select::make('annee_scolaire_id')
                ->relationship('anneeScolaire', 'libelle')
                ->searchable()
                ->preload()
                ->required(),

            TextInput::make('trajet')
                ->required()
                ->maxLength(255),

            TextInput::make('montant')
                ->numeric()
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('eleve.nom')
                    ->label('Élève')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('anneeScolaire.libelle')
                    ->label('Année scolaire')
                    ->sortable(),

                TextColumn::make('trajet')
                    ->searchable(),

                TextColumn::make('montant')
                    ->money('XAF')
                    ->sortable(),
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
            'index' => Pages\ListTransports::route('/'),
            'create' => Pages\CreateTransport::route('/create'),
            'edit' => Pages\EditTransport::route('/{record}/edit'),
        ];
    }
}
