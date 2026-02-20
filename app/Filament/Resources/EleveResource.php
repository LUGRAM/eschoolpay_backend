<?php

namespace App\Filament\Resources;

use App\Models\Eleve;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

use App\Filament\Resources\EleveResource\Pages;

class EleveResource extends Resource
{
    protected static ?string $model = Eleve::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Élèves';
    protected static ?string $pluralModelLabel = 'Élèves';
    protected static ?string $modelLabel = 'Élève';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('matricule')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(50),

            TextInput::make('nom')
                ->required()
                ->maxLength(100),

            TextInput::make('prenom')
                ->required()
                ->maxLength(100),

            DatePicker::make('date_naissance')
                ->required(),

            Select::make('sexe')
                ->options([
                    'M' => 'Masculin',
                    'F' => 'Féminin',
                ])
                ->required(),

            Select::make('parent_id')
                ->relationship('parent', 'nom')
                ->searchable()
                ->preload()
                ->required(),

            FileUpload::make('photo')
                ->image()
                ->directory('eleves')
                ->visibility('public'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('nom')
            ->columns([
                TextColumn::make('matricule')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nom')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('prenom')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('sexe'),

                TextColumn::make('parent.nom')
                    ->label('Parent')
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
            'index' => Pages\ListEleves::route('/'),
            'create' => Pages\CreateEleve::route('/create'),
            'edit' => Pages\EditEleve::route('/{record}/edit'),
        ];
    }
}
