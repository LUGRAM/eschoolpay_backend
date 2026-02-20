<?php

namespace App\Filament\Resources;

use App\Models\Inscription;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;

use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

use Filament\Tables\Filters\SelectFilter;

use App\Filament\Resources\InscriptionResource\Pages;

class InscriptionResource extends Resource
{
    protected static ?string $model = Inscription::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?string $navigationLabel = 'Inscriptions';
    protected static ?string $pluralModelLabel = 'Inscriptions';
    protected static ?string $modelLabel = 'Inscription';

    protected static ?string $navigationGroup = 'Gestion Académique';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Select::make('eleve_id')
                ->relationship('eleve', 'nom')
                ->searchable()
                ->preload()
                ->required(),

            Select::make('classe_id')
                ->relationship('classe', 'nom')
                ->searchable()
                ->preload()
                ->required(),

            Select::make('annee_scolaire_id')
                ->relationship('anneeScolaire', 'libelle')
                ->searchable()
                ->preload()
                ->required()
                ->rule(function ($get, $record) {
                    return function ($attribute, $value, $fail) use ($get, $record) {
                        $exists = Inscription::where('eleve_id', $get('eleve_id'))
                            ->where('annee_scolaire_id', $value)
                            ->when($record, fn ($q) => $q->where('id', '!=', $record->id))
                            ->exists();

                        if ($exists) {
                            $fail('Cet élève est déjà inscrit pour cette année scolaire.');
                        }
                    };
                }),


            DatePicker::make('date_inscription')
                ->required(),

            TextInput::make('frais_inscription')
                ->numeric()
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date_inscription', 'desc')
            ->columns([

                TextColumn::make('eleve.nom')
                    ->label('Élève')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('classe.nom')
                    ->label('Classe')
                    ->sortable(),

                TextColumn::make('anneeScolaire.libelle')
                    ->label('Année scolaire')
                    ->sortable(),

                TextColumn::make('frais_inscription')
                    ->money('XAF')
                    ->sortable(),

                TextColumn::make('date_inscription')
                    ->date()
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
            ])
            ->filters([
                SelectFilter::make('annee_scolaire_id')
                    ->relationship('anneeScolaire', 'libelle')
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInscriptions::route('/'),
            'create' => Pages\CreateInscription::route('/create'),
            'edit' => Pages\EditInscription::route('/{record}/edit'),
        ];
    }
}
