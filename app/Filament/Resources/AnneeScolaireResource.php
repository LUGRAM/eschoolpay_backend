<?php

namespace App\Filament\Resources;

use App\Models\AnneeScolaire;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

use App\Filament\Resources\AnneeScolaireResource\Pages;

class AnneeScolaireResource extends Resource
{
    protected static ?string $model = AnneeScolaire::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Années scolaires';
    protected static ?string $pluralModelLabel = 'Années scolaires';
    protected static ?string $modelLabel = 'Année scolaire';

    protected static function booted()
    {
        static::saving(function ($annee) {
            if ($annee->active) {
                self::where('id', '!=', $annee->id)
                    ->update(['active' => false]);
            }
        });
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('libelle')
                ->required()
                ->maxLength(100),

            DatePicker::make('date_debut')
                ->required(),

            DatePicker::make('date_fin')
                ->required(),

            Toggle::make('active')
                ->label('Année active')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date_debut', 'desc')
            ->columns([
                TextColumn::make('libelle')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('date_debut')
                    ->date()
                    ->sortable(),

                TextColumn::make('date_fin')
                    ->date()
                    ->sortable(),

                IconColumn::make('active')
                    ->boolean()
                    ->label('Active'),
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
            'index' => Pages\ListAnneeScolaires::route('/'),
            'create' => Pages\CreateAnneeScolaire::route('/create'),
            'edit' => Pages\EditAnneeScolaire::route('/{record}/edit'),
        ];
    }
}
