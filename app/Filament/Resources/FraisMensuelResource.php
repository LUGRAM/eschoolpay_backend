<?php

namespace App\Filament\Resources;

use App\Models\FraisMensuel;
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

use App\Filament\Resources\FraisMensuelResource\Pages;

class FraisMensuelResource extends Resource
{
    protected static ?string $model = FraisMensuel::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Frais Mensuels';
    protected static ?string $pluralModelLabel = 'Frais Mensuels';
    protected static ?string $modelLabel = 'Frais Mensuel';

    protected static ?string $navigationGroup = 'Gestion Financière';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Select::make('classe_id')
                ->relationship('classe', 'nom')
                ->searchable()
                ->preload()
                ->required(),

            Select::make('annee_scolaire_id')
                ->relationship('anneeScolaire', 'libelle')
                ->searchable()
                ->preload()
                ->required(),

            TextInput::make('montant_1_mois')
                ->label('Montant 1 Mois')
                ->numeric()
                ->required(),

            TextInput::make('montant_2_mois')
                ->label('Montant 2 Mois')
                ->numeric()
                ->required(),

            TextInput::make('montant_3_mois')
                ->label('Montant 3 Mois')
                ->numeric()
                ->required(),

            TextInput::make('montant_6_mois')
                ->label('Montant 6 Mois')
                ->numeric()
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([

                TextColumn::make('classe.nom')
                    ->label('Classe')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('anneeScolaire.libelle')
                    ->label('Année scolaire')
                    ->sortable(),

                TextColumn::make('montant_1_mois')
                    ->money('XAF')
                    ->label('1 Mois'),

                TextColumn::make('montant_2_mois')
                    ->money('XAF')
                    ->label('2 Mois'),

                TextColumn::make('montant_3_mois')
                    ->money('XAF')
                    ->label('3 Mois'),

                TextColumn::make('montant_6_mois')
                    ->money('XAF')
                    ->label('6 Mois'),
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
            'index' => Pages\ListFraisMensuels::route('/'),
            'create' => Pages\CreateFraisMensuel::route('/create'),
            'edit' => Pages\EditFraisMensuel::route('/{record}/edit'),
        ];
    }
}
