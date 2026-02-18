<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EleveResource\Pages;
use App\Filament\Resources\EleveResource\RelationManagers;
use App\Models\Eleve;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EleveResource extends Resource
{
    protected static ?string $model = Eleve::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('matricule')->required()->unique(),
            TextInput::make('nom')->required(),
            TextInput::make('prenom')->required(),
            DatePicker::make('date_naissance')->required(),
            Select::make('sexe')
                ->options([
                    'M' => 'Masculin',
                    'F' => 'Féminin',
                ])
                ->required(),
            Select::make('parent_id')
                ->relationship('parent', 'nom')
                ->searchable()
                ->required(),
            FileUpload::make('photo')->image(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('matricule')->searchable(),
            TextColumn::make('nom')->searchable(),
            TextColumn::make('prenom')->searchable(),
            TextColumn::make('sexe'),
            TextColumn::make('parent.nom')->label('Parent'),
        ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEleves::route('/'),
            'create' => Pages\CreateEleve::route('/create'),
            'edit' => Pages\EditEleve::route('/{record}/edit'),
        ];
    }
}

