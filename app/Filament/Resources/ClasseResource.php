<?php

namespace App\Filament\Resources;

use App\Models\Classe;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

use App\Filament\Resources\ClasseResource\Pages;

class ClasseResource extends Resource
{
    protected static ?string $model = Classe::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Classes';
    protected static ?string $pluralModelLabel = 'Classes';
    protected static ?string $modelLabel = 'Classe';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nom')
                ->required()
                ->unique(
                    table: 'classes',
                    column: 'nom',
                    ignoreRecord: true,
                    modifyRuleUsing: fn ($rule) => $rule->where('ecole_id', request()->get('ecole_id'))
                ),
                
            Select::make('niveau_id')
                ->relationship('niveau', 'nom')
                ->searchable()
                ->preload()
                ->required(),

            Select::make('ecole_id')
                ->relationship('ecole', 'nom')
                ->searchable()
                ->preload()
                ->required(),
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

                TextColumn::make('niveau.nom')
                    ->label('Niveau')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('ecole.nom')
                    ->label('École')
                    ->sortable()
                    ->searchable(),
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
            'index' => Pages\ListClasses::route('/'),
            'create' => Pages\CreateClasse::route('/create'),
            'edit' => Pages\EditClasse::route('/{record}/edit'),
        ];
    }
}
