<?php

namespace App\Filament\Resources;

use App\Models\Transaction;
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

use App\Filament\Resources\TransactionResource\Pages;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';
    protected static ?string $navigationLabel = 'Transactions';
    protected static ?string $pluralModelLabel = 'Transactions';
    protected static ?string $modelLabel = 'Transaction';

    protected static ?string $navigationGroup = 'Finance';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Select::make('paiement_id')
                ->relationship('paiement', 'id')
                ->searchable()
                ->preload()
                ->required(),

            TextInput::make('numero_transaction')
                ->required()
                ->maxLength(100),

            Select::make('operateur')
                ->options([
                    'AIRTEL' => 'Airtel Money',
                    'MOOV' => 'Moov Money',
                    'CASH' => 'Cash',
                ])
                ->required(),

            Select::make('statut')
                ->options([
                    'EN_ATTENTE' => 'En attente',
                    'SUCCES' => 'Succès',
                    'ECHEC' => 'Échec',
                ])
                ->required(),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([

                TextColumn::make('paiement.eleve.nom')
                    ->label('Élève')
                    ->sortable(),

                TextColumn::make('numero_transaction')
                    ->searchable(),

                TextColumn::make('operateur')
                    ->sortable(),

                TextColumn::make('statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'EN_ATTENTE' => 'warning',
                        'SUCCES' => 'success',
                        'ECHEC' => 'danger',
                        default => 'gray',
                    })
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
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }
}
