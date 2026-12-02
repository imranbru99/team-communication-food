<?php

namespace App\Filament\Books;

use App\Filament\Books\TeamCommunicationFoodRecordResource\Pages;
use App\Models\TeamCommunicationFoodRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TeamCommunicationFoodRecordResource extends Resource
{
    protected static ?string $model = TeamCommunicationFoodRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Team Communication Food';

    protected static ?string $modelLabel = 'Team Communication Food';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('ticket_no')->label('Ticket')->required()->maxLength(180),
                Forms\Components\TextInput::make('table_code')->label('Table')->required()->maxLength(180),
                Forms\Components\TextInput::make('course_name')->label('Course')->required()->maxLength(180),
                Forms\Components\TextInput::make('bill_total')->label('Bill')->numeric(),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_no')->label('Ticket')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('table_code')->label('Table')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('course_name')->label('Course')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('bill_total')->label('Bill')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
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
