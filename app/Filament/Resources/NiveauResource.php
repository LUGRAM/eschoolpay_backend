<?php

namespace App\Filament\Resources;

use App\Models\Niveau;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

use Filament\Forms\Components\TextInput;

use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

use App\Filament\Resources\NiveauResource\Pages;

class NiveauResource extends Resource
{
    protected static ?string $model = Niveau::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Niveaux';
    protected static ?string $pluralModelLabel = 'Niveaux';
    protected static ?string $modelLabel = 'Niveau';
    protected static ?string $navigationGroup = 'Gestion Académique';

    public static function form(Form $form): Form
    {
        return $form->schema([

            TextInput::make('nom')
                ->required()
                ->maxLength(100),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('nom')
            ->columns([

                TextColumn::make('nom')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('classes_count')
                    ->counts('classes')
                    ->label('Nombre de classes'),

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
            'index' => Pages\ListNiveaux::route('/'),
            'create' => Pages\CreateNiveau::route('/create'),
            'edit' => Pages\EditNiveau::route('/{record}/edit'),
        ];
    }
}
