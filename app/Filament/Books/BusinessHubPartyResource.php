<?php

namespace App\Filament\Books;

use App\Filament\Books\BusinessHubPartyResource\Pages;
use App\Models\BusinessHubParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BusinessHubPartyResource extends Resource
{
    protected static ?string $model = BusinessHubParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Business Hub';

    protected static ?string $modelLabel = 'Accounts · Business Hub';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('phone_no')->label('Phone')->required()->maxLength(180),
                Forms\Components\TextInput::make('open_balance')->label('Open balance')->numeric(),
                Forms\Components\DatePicker::make('since_on')->label('Customer since'),
                Forms\Components\Select::make('priority_band')->label('Priority')->options(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])->required(),
                Forms\Components\DatePicker::make('renewal_on')->label('Renewal'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone_no')->label('Phone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('open_balance')->label('Open balance')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('since_on')->label('Customer since')->date()->sortable(),
                Tables\Columns\TextColumn::make('priority_band')->label('Priority')->badge()->searchable(),
                Tables\Columns\TextColumn::make('renewal_on')->label('Renewal')->date()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
